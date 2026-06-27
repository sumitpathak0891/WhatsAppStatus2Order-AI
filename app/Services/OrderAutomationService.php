<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderEvent;
use App\Models\Tracking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderAutomationService
{
    public function __construct(
        private readonly WhatsAppAutomationService $whatsapp,
        private readonly SettingService            $settings,
    ) {}

    public function run(Order $order): array
    {
        $order->loadMissing(['customer', 'items.product', 'user', 'dealer']);
        $results = [];

        // 1. Log order created event
        $this->logEvent($order, 'order_created', '🎉 Order Created',
            "Order {$order->order_number} placed via WhatsApp collection.",
            ['order_number' => $order->order_number, 'total' => $order->total]);

        // 2. Broker notification
        try {
            $sent = $this->whatsapp->notifyBroker($order);
            $this->logEvent($order, 'broker_notified',
                $sent ? '✅ Broker Notified' : '⚠️ Broker Notification Skipped',
                $sent ? 'Broker received WhatsApp notification.' : 'Broker WhatsApp not configured.',
                ['simulated' => $this->whatsapp->isSimulationMode($order->user_id)],
                $sent ? 'success' : 'warning'
            );
            $results['broker_notified'] = $sent;
        } catch (\Throwable $e) {
            Log::error('Broker notification failed: ' . $e->getMessage());
            $this->logEvent($order, 'broker_notified', '❌ Broker Notification Failed',
                $e->getMessage(), [], 'error');
            $results['broker_notified'] = false;
        }

        // 3. Vendor notification
        try {
            if ($order->dealer) {
                $sent = $this->whatsapp->notifyVendor($order);
                $this->logEvent($order, 'vendor_notified',
                    $sent ? '✅ Vendor Notified' : '⚠️ Vendor Notification Skipped',
                    $sent ? 'Vendor received delivery details.' : 'Vendor WhatsApp not available.',
                    ['vendor' => $order->dealer->name ?? '—', 'simulated' => $this->whatsapp->isSimulationMode($order->user_id)],
                    $sent ? 'success' : 'warning'
                );
                $results['vendor_notified'] = $sent;
            } else {
                $this->logEvent($order, 'vendor_notified', '⏭️ Vendor Step Skipped',
                    'No vendor/dealer assigned to this order.', [], 'info');
                $results['vendor_notified'] = null;
            }
        } catch (\Throwable $e) {
            Log::error('Vendor notification failed: ' . $e->getMessage());
            $results['vendor_notified'] = false;
        }

        // 4. Generate tracking number
        try {
            $tracking = $this->generateTracking($order);
            $results['tracking_number'] = $tracking;
            $this->logEvent($order, 'tracking_generated', '📦 Tracking Generated',
                "Tracking number: {$tracking}", ['tracking_number' => $tracking]);
        } catch (\Throwable $e) {
            Log::error('Tracking generation failed: ' . $e->getMessage());
            $this->logEvent($order, 'tracking_generated', '⚠️ Tracking Generation Failed',
                $e->getMessage(), [], 'error');
            $results['tracking_number'] = null;
        }

        // 5. Customer confirmation
        try {
            $sent = $this->whatsapp->notifyCustomer($order->fresh());
            $this->logEvent($order, 'customer_notified',
                $sent ? '✅ Customer Notified' : '⚠️ Customer Notification Failed',
                $sent ? 'Customer received order confirmation with tracking.' : 'Could not reach customer.',
                ['simulated' => $this->whatsapp->isSimulationMode($order->user_id)],
                $sent ? 'success' : 'warning'
            );
            $results['customer_notified'] = $sent;
        } catch (\Throwable $e) {
            Log::error('Customer notification failed: ' . $e->getMessage());
            $results['customer_notified'] = false;
        }

        // 6. Google Sheets
        try {
            $sheetsResult = $this->pushToGoogleSheets($order);
            $this->logEvent($order, 'sheets_updated',
                $sheetsResult ? '📊 Google Sheets Updated' : '⏭️ Google Sheets Skipped',
                $sheetsResult ? 'Order data synced to Google Sheet.' : 'Google Sheets not configured.',
                [], $sheetsResult ? 'success' : 'info'
            );
            $results['sheets_updated'] = $sheetsResult;
        } catch (\Throwable $e) {
            Log::error('Google Sheets push failed: ' . $e->getMessage());
            $this->logEvent($order, 'sheets_updated', '❌ Google Sheets Failed',
                $e->getMessage(), [], 'error');
            $results['sheets_updated'] = false;
        }

        // 7. n8n webhook trigger
        try {
            $n8nResult = $this->triggerN8n($order);
            $this->logEvent($order, 'n8n_triggered',
                $n8nResult ? '🔗 n8n Workflow Triggered' : '⏭️ n8n Skipped',
                $n8nResult ? 'n8n automation workflow triggered.' : 'n8n webhook URL not configured.',
                [], $n8nResult ? 'success' : 'info'
            );
            $results['n8n_triggered'] = $n8nResult;
        } catch (\Throwable $e) {
            Log::error('n8n trigger failed: ' . $e->getMessage());
            $results['n8n_triggered'] = false;
        }

        return $results;
    }

    // ── Tracking ──────────────────────────────────────────────────────────────

    private function generateTracking(Order $order): string
    {
        $shiprocketToken = $this->settings->getString('shipping', 'shiprocket_token', '', $order->user_id);

        if ($shiprocketToken && strlen($shiprocketToken) > 20) {
            try {
                $trackingNumber = $this->createShiprocketOrder($order, $shiprocketToken);
                if ($trackingNumber) {
                    $order->update(['tracking_number' => $trackingNumber]);
                    return $trackingNumber;
                }
            } catch (\Throwable $e) {
                Log::warning('Shiprocket failed, falling back to local tracking: ' . $e->getMessage());
            }
        }

        // Local tracking fallback
        $trackingNumber = 'TRK' . date('Y') . str_pad($order->id, 6, '0', STR_PAD_LEFT);
        $order->update(['tracking_number' => $trackingNumber]);

        // Store in tracking table if it exists
        try {
            Tracking::create([
                'order_id'        => $order->id,
                'tracking_number' => $trackingNumber,
                'carrier'         => 'Local',
                'status'          => 'Processing',
                'estimated_date'  => now()->addDays(5)->toDateString(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Could not insert tracking record: ' . $e->getMessage());
        }

        return $trackingNumber;
    }

    private function createShiprocketOrder(Order $order, string $token): ?string
    {
        $customer = $order->customer;
        $payload  = [
            'order_id'           => $order->order_number,
            'order_date'         => $order->created_at->format('Y-m-d H:i'),
            'pickup_location'    => 'Primary',
            'billing_customer_name'  => $order->customer_name ?? $customer?->name ?? 'Customer',
            'billing_phone'      => $order->customer_phone ?? $customer?->phone ?? '',
            'billing_address'    => $order->shipping_address ?? $customer?->address ?? '',
            'billing_city'       => $order->shipping_city    ?? $customer?->city    ?? '',
            'billing_state'      => $order->shipping_state   ?? $customer?->state   ?? '',
            'billing_pincode'    => $order->shipping_pincode ?? $customer?->pincode ?? '',
            'billing_country'    => 'India',
            'billing_email'      => $customer?->email ?? 'customer@whatsapp.order',
            'shipping_is_billing'=> true,
            'order_items'        => $order->items->map(fn ($i) => [
                'name'      => $i->product_name,
                'sku'       => $i->sku ?? ('PROD-' . $i->product_id),
                'units'     => $i->quantity,
                'selling_price' => $i->unit_price,
            ])->toArray(),
            'payment_method'     => strtoupper($order->payment_method) === 'COD' ? 'COD' : 'Prepaid',
            'sub_total'          => $order->total,
            'length'             => 10, 'breadth' => 10, 'height' => 10, 'weight' => 0.5,
        ];

        $response = Http::withToken($token)
            ->timeout(20)
            ->post('https://apiv2.shiprocket.in/v1/external/orders/create/adhoc', $payload);

        if ($response->successful()) {
            return $response->json('shipment_id') ?? $response->json('order_id');
        }

        return null;
    }

    // ── Google Sheets ─────────────────────────────────────────────────────────

    private function pushToGoogleSheets(Order $order): bool
    {
        $webhookUrl = $this->settings->getString('google', 'sheets_webhook_url', '', $order->user_id);
        if (!$webhookUrl) return false;

        $customer = $order->customer;
        $payload  = [
            'order_number'   => $order->order_number,
            'order_date'     => $order->created_at->format('Y-m-d H:i:s'),
            'customer_name'  => $order->customer_name  ?? $customer?->name  ?? '',
            'customer_phone' => $order->customer_phone ?? $customer?->phone ?? '',
            'items'          => $order->items->map(fn ($i) => $i->product_name . ' x' . $i->quantity)->implode(', '),
            'total'          => $order->total,
            'payment_method' => $order->payment_method,
            'status'         => $order->status,
            'tracking_number'=> $order->tracking_number ?? '',
            'shipping_address'=> $order->shipping_address ?? '',
            'shipping_city'  => $order->shipping_city    ?? '',
            'shipping_state' => $order->shipping_state   ?? '',
            'shipping_pincode'=> $order->shipping_pincode ?? '',
            'source'         => 'WhatsApp Status',
        ];

        $response = Http::timeout(10)->post($webhookUrl, $payload);
        return $response->successful();
    }

    // ── n8n ───────────────────────────────────────────────────────────────────

    private function triggerN8n(Order $order): bool
    {
        $webhookUrl = $this->settings->getString('n8n', 'webhook_url', '', $order->user_id);
        if (!$webhookUrl) return false;

        $customer = $order->customer;
        $payload  = [
            'event'          => 'order.created',
            'order_number'   => $order->order_number,
            'order_id'       => $order->id,
            'customer_name'  => $order->customer_name  ?? $customer?->name  ?? '',
            'customer_phone' => $order->customer_phone ?? $customer?->phone ?? '',
            'total'          => $order->total,
            'payment_method' => $order->payment_method,
            'tracking_number'=> $order->tracking_number ?? '',
            'items_count'    => $order->items->count(),
            'source'         => 'whatsapp_status',
            'timestamp'      => now()->toIso8601String(),
        ];

        $response = Http::timeout(10)->post($webhookUrl, $payload);
        return $response->successful();
    }

    // ── Event logging ─────────────────────────────────────────────────────────

    private function logEvent(
        Order $order, string $type, string $title,
        string $description = '', array $metadata = [], string $status = 'success'
    ): void {
        try {
            OrderEvent::create([
                'order_id'    => $order->id,
                'event_type'  => $type,
                'title'       => $title,
                'description' => $description,
                'metadata'    => $metadata ?: null,
                'status'      => $status,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Could not log order event: ' . $e->getMessage());
        }
    }
}
