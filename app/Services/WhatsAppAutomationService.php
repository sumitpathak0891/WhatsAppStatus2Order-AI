<?php

namespace App\Services;

use App\Models\Order;
use App\Models\WhatsAppLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppAutomationService
{
    public function __construct(private readonly SettingService $settings) {}

    // ── Public send methods ───────────────────────────────────────────────────

    public function notifyBroker(Order $order): bool
    {
        $order->loadMissing(['customer', 'items.product', 'user']);
        $phone   = $this->settings->getString('whatsapp', 'business_number', '', $order->user_id);
        $message = $this->buildBrokerMessage($order);

        return $this->send($order->user_id, $phone ?: 'broker', 'broker', $order->customer->name ?? 'Broker', $message, $order->id);
    }

    public function notifyVendor(Order $order): bool
    {
        $order->loadMissing(['customer', 'items.product', 'dealer']);
        if (!$order->dealer) return false;

        $phone   = $order->dealer->phone ?? '';
        $message = $this->buildVendorMessage($order);

        return $this->send($order->user_id, $phone ?: 'vendor', 'vendor', $order->dealer->name ?? 'Vendor', $message, $order->id);
    }

    public function notifyCustomer(Order $order): bool
    {
        $order->loadMissing(['customer', 'items', 'user']);
        $phone   = $order->customer_phone ?? $order->customer?->phone ?? '';
        $name    = $order->customer_name  ?? $order->customer?->name  ?? 'Customer';
        $message = $this->buildCustomerMessage($order);

        return $this->send($order->user_id, $phone ?: 'customer', 'customer', $name, $message, $order->id);
    }

    // ── Message builders ──────────────────────────────────────────────────────

    public function buildBrokerMessage(Order $order): string
    {
        $customer = $order->customer;
        $items    = $order->items->map(fn ($i) =>
            "• {$i->product_name}" .
            ($i->color ? " ({$i->color})" : '') .
            ($i->size  ? " [{$i->size}]"  : '') .
            " × {$i->quantity} = ₹" . number_format($i->total, 0)
        )->implode("\n");

        $name    = $order->customer_name  ?? $customer?->name    ?? 'Customer';
        $phone   = $order->customer_phone ?? $customer?->phone   ?? '—';
        $address = trim(($order->shipping_address ?? '') . ', ' . ($order->shipping_city ?? '') . ' - ' . ($order->shipping_pincode ?? ''), ', ');

        return "🎉 *New Order Received!*\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "📋 Order: *{$order->order_number}*\n" .
               "👤 Customer: {$name}\n" .
               "📱 Mobile: {$phone}\n" .
               "📍 Address: {$address}\n\n" .
               "🛍️ *Items:*\n{$items}\n\n" .
               "💰 *Total: ₹" . number_format($order->total, 0) . "*\n" .
               "💳 Payment: " . strtoupper($order->payment_method) . "\n\n" .
               "🔗 View: " . route('orders.show', $order) . "\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "_Status2Order AI_";
    }

    public function buildVendorMessage(Order $order): string
    {
        $customer = $order->customer;
        $broker   = $order->user;
        $items    = $order->items->map(fn ($i) =>
            "• *{$i->product_name}*" .
            ($i->color ? " | Color: {$i->color}" : '') .
            ($i->size  ? " | Size: {$i->size}"   : '') .
            "\n  Qty: {$i->quantity} × ₹" . number_format($i->unit_price, 0)
        )->implode("\n");

        $name     = $order->customer_name  ?? $customer?->name     ?? '—';
        $phone    = $order->customer_phone ?? $customer?->phone    ?? '—';
        $address  = $order->shipping_address  ?? $customer?->address   ?? '—';
        $city     = $order->shipping_city     ?? $customer?->city      ?? '—';
        $state    = $order->shipping_state    ?? $customer?->state     ?? '—';
        $pincode  = $order->shipping_pincode  ?? $customer?->pincode   ?? '—';
        $landmark = $order->shipping_landmark ?? $customer?->landmark  ?? '';

        return "📦 *New Delivery Order*\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "From Broker: *" . ($broker?->name ?? 'Broker') . "*\n" .
               "📋 Order: *{$order->order_number}*\n\n" .
               "👤 *Customer Details:*\n" .
               "Name: {$name}\n" .
               "Mobile: {$phone}\n" .
               "Address: {$address}\n" .
               "City: {$city}, {$state} - {$pincode}\n" .
               ($landmark ? "Landmark: {$landmark}\n" : '') .
               "\n🛍️ *Items to Pack:*\n{$items}\n\n" .
               "💰 Total: ₹" . number_format($order->total, 0) . "\n" .
               "💳 Payment: " . strtoupper($order->payment_method) . "\n\n" .
               "Please pack and dispatch at the earliest. 🙏\n" .
               "━━━━━━━━━━━━━━━━━━━━";
    }

    public function buildCustomerMessage(Order $order): string
    {
        $broker   = $order->user;
        $name     = $order->customer_name ?? $order->customer?->name ?? 'Customer';
        $items    = $order->items->map(fn ($i) =>
            "• {$i->product_name}" .
            ($i->color ? " ({$i->color})" : '') .
            " × {$i->quantity}"
        )->implode("\n");

        $tracking  = $order->tracking_number ?? 'Generating…';
        $brokerPhone = $this->settings->getString('whatsapp', 'business_number', '', $order->user_id);

        return "✅ *Order Confirmed!*\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "Hi {$name}! 👋\n\n" .
               "Your order has been placed successfully.\n\n" .
               "📋 Order: *{$order->order_number}*\n" .
               "🔍 Tracking: *{$tracking}*\n\n" .
               "🛍️ *Your Order:*\n{$items}\n\n" .
               "💰 Total: ₹" . number_format($order->total, 0) . "\n" .
               "💳 Payment: " . strtoupper($order->payment_method) . "\n\n" .
               "📦 Estimated Delivery: 3–5 Business Days\n\n" .
               "For support contact:\n" .
               "👤 " . ($broker?->name ?? 'Broker') . "\n" .
               ($brokerPhone ? "📱 +91 {$brokerPhone}\n" : '') .
               "\nThank you for shopping! 🙏\n" .
               "━━━━━━━━━━━━━━━━━━━━\n" .
               "_Powered by Status2Order AI_";
    }

    // ── Core send logic ───────────────────────────────────────────────────────

    private function send(int $userId, string $phone, string $type, string $name, string $message, ?int $orderId = null): bool
    {
        $phoneId     = $this->settings->getString('whatsapp', 'phone_number_id', '', $userId);
        $accessToken = $this->settings->getString('whatsapp', 'access_token', '', $userId);
        $isSimulation = !($phoneId && $accessToken && strlen($accessToken) > 20);

        if ($isSimulation) {
            return $this->simulate($userId, $phone, $type, $name, $message, $orderId);
        }

        return $this->sendMetaApi($userId, $phone, $type, $name, $message, $orderId, $phoneId, $accessToken);
    }

    private function simulate(int $userId, string $phone, string $type, string $name, string $message, ?int $orderId): bool
    {
        WhatsAppLog::create([
            'user_id'        => $userId,
            'order_id'       => $orderId,
            'recipient_phone'=> $phone,
            'recipient_name' => $name,
            'recipient_type' => $type,
            'message_body'   => $message,
            'status'         => 'simulated',
            'provider'       => 'simulation',
            'response'       => ['mode' => 'demo', 'note' => 'Configure WhatsApp API in Settings to send real messages'],
        ]);

        Log::info("WhatsApp SIMULATION [{$type}] → {$phone}: " . mb_substr($message, 0, 80));
        return true;
    }

    private function sendMetaApi(
        int $userId, string $phone, string $type, string $name,
        string $message, ?int $orderId, string $phoneId, string $accessToken
    ): bool {
        // Normalize phone
        $phone = preg_replace('/\D/', '', $phone);
        if (strlen($phone) === 10) $phone = '91' . $phone;

        try {
            $response = Http::withToken($accessToken)
                ->timeout(15)
                ->post("https://graph.facebook.com/v18.0/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $phone,
                    'type'              => 'text',
                    'text'              => ['body' => $message],
                ]);

            $status = $response->successful() ? 'sent' : 'failed';

            WhatsAppLog::create([
                'user_id'        => $userId,
                'order_id'       => $orderId,
                'recipient_phone'=> $phone,
                'recipient_name' => $name,
                'recipient_type' => $type,
                'message_body'   => $message,
                'status'         => $status,
                'provider'       => 'meta',
                'response'       => $response->json(),
            ]);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::error('WhatsApp Meta API error: ' . $e->getMessage());
            return $this->simulate($userId, $phone, $type, $name, $message, $orderId);
        }
    }

    // ── Simulation check ──────────────────────────────────────────────────────

    public function isSimulationMode(int $userId): bool
    {
        $phoneId     = $this->settings->getString('whatsapp', 'phone_number_id', '', $userId);
        $accessToken = $this->settings->getString('whatsapp', 'access_token', '', $userId);
        return !($phoneId && $accessToken && strlen($accessToken) > 20);
    }
}
