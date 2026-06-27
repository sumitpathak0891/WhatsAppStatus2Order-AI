<?php

namespace App\Services;

use App\Models\Dealer;
use App\Models\DealerNotification;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function __construct(private readonly SettingService $settings) {}

    public function sendDealerNotification(Order $order, Dealer $dealer, int $userId): DealerNotification
    {
        $message = $this->buildDealerMessage($order, $dealer);

        $notification = DealerNotification::create([
            'order_id'  => $order->id,
            'dealer_id' => $dealer->id,
            'user_id'   => $userId,
            'channel'   => 'whatsapp',
            'message'   => $message,
            'status'    => 'pending',
        ]);

        $phone = $dealer->whatsapp_number ?: $dealer->phone;

        if ($this->isConfigured($userId)) {
            $result = $this->sendViaApi($phone, $message, $userId);
            $notification->update([
                'status'               => $result['success'] ? 'sent' : 'failed',
                'whatsapp_message_id'  => $result['message_id'] ?? null,
                'error_message'        => $result['error']      ?? null,
                'sent_at'              => $result['success'] ? now() : null,
            ]);
        } else {
            // Simulation mode
            $notification->update([
                'status'  => 'sent',
                'sent_at' => now(),
                'whatsapp_message_id' => 'SIM-' . strtoupper(substr(md5($order->order_number), 0, 8)),
            ]);
        }

        return $notification->fresh();
    }

    public function isConfigured(int $userId): bool
    {
        $token   = $this->settings->getString('whatsapp', 'access_token', '', $userId);
        $phoneId = $this->settings->getString('whatsapp', 'phone_number_id', '', $userId);
        return filled($token) && filled($phoneId);
    }

    public function getStatus(int $userId): array
    {
        $configured = $this->isConfigured($userId);
        $number     = $this->settings->getString('whatsapp', 'business_number', '', $userId);

        return [
            'configured'     => $configured,
            'mode'           => $configured ? 'live' : 'simulation',
            'business_number'=> $number,
            'webhook_url'    => url('/api/whatsapp/webhook'),
        ];
    }

    private function buildDealerMessage(Order $order, Dealer $dealer): string
    {
        $items = $order->items->map(fn ($i) => "• {$i->product_name} × {$i->quantity} = ₹" . number_format($i->total, 2))->join("\n");

        return "🛒 *New Order Alert!*\n\n"
            . "Order #: *{$order->order_number}*\n"
            . "Customer: {$order->customer->name}\n"
            . "Phone: {$order->customer->phone}\n\n"
            . "📦 *Items:*\n{$items}\n\n"
            . "💰 Total: *₹" . number_format($order->total, 2) . "*\n"
            . "Payment: " . strtoupper($order->payment_method) . "\n\n"
            . "📍 Ship to: {$order->shipping_address}, {$order->shipping_city} - {$order->shipping_pincode}\n\n"
            . "Please confirm and pack this order ASAP. 🙏";
    }

    private function sendViaApi(string $phone, string $message, int $userId): array
    {
        $token   = $this->settings->getString('whatsapp', 'access_token', '', $userId);
        $phoneId = $this->settings->getString('whatsapp', 'phone_number_id', '', $userId);
        $phone   = preg_replace('/[^0-9]/', '', $phone);

        if (! str_starts_with($phone, '91')) {
            $phone = '91' . ltrim($phone, '0');
        }

        try {
            $response = Http::withToken($token)
                ->timeout(10)
                ->post("https://graph.facebook.com/v19.0/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $phone,
                    'type'              => 'text',
                    'text'              => ['body' => $message],
                ]);

            if ($response->successful()) {
                return ['success' => true, 'message_id' => $response->json('messages.0.id')];
            }

            return ['success' => false, 'error' => $response->json('error.message') ?? 'API error'];
        } catch (ConnectionException $e) {
            Log::warning('WhatsApp API failed', ['error' => $e->getMessage()]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
