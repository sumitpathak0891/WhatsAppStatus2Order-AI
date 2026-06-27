<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private readonly TrackingService      $tracking,
        private readonly WhatsAppService      $whatsapp,
        private readonly GoogleSheetsService  $sheets,
    ) {}

    public function create(array $data, int $userId): Order
    {
        DB::beginTransaction();

        try {
            $customer = $this->findOrCreateCustomer($data, $userId);

            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $subtotal += ($item['unit_price'] ?? 0) * ($item['quantity'] ?? 1);
            }

            $shipping = (float) ($data['shipping_charge'] ?? 0);
            $discount = (float) ($data['discount'] ?? 0);
            $total    = max(0, $subtotal + $shipping - $discount);

            $order = Order::create([
                'order_number'    => $this->generateOrderNumber($userId),
                'user_id'         => $userId,
                'customer_id'     => $customer->id,
                'dealer_id'       => $data['dealer_id'] ?: null,
                'subtotal'        => $subtotal,
                'shipping_charge' => $shipping,
                'discount'        => $discount,
                'total'           => $total,
                'payment_method'  => $data['payment_method']  ?? 'cod',
                'payment_status'  => $data['payment_status']  ?? 'pending',
                'status'          => 'pending',
                'source'          => $data['source']          ?? 'admin',
                'notes'           => $data['notes']           ?? null,
                'shipping_address'  => $data['shipping_address']  ?? $customer->address,
                'shipping_city'     => $data['shipping_city']     ?? $customer->city,
                'shipping_state'    => $data['shipping_state']    ?? $customer->state,
                'shipping_pincode'  => $data['shipping_pincode']  ?? $customer->pincode,
                'shipping_landmark' => $data['shipping_landmark'] ?? $customer->landmark,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::find($item['product_id'] ?? null);
                $qty     = max(1, (int) ($item['quantity'] ?? 1));
                $price   = (float) ($item['unit_price'] ?? ($product?->price ?? 0));

                $order->items()->create([
                    'product_id'   => $product?->id,
                    'product_name' => $product?->name ?? ($item['product_name'] ?? 'Item'),
                    'product_sku'  => $product?->sku,
                    'unit_price'   => $price,
                    'quantity'     => $qty,
                    'total'        => $price * $qty,
                    'color'        => $item['color'] ?? $product?->color,
                    'size'         => $item['size']  ?? $product?->size,
                ]);

                if ($product && $product->stock > 0) {
                    $product->decrement('stock', min($qty, $product->stock));
                }
            }

            $this->tracking->generateForOrder($order);

            if ($order->dealer_id) {
                $dealer = $order->dealer;
                if ($dealer) {
                    $this->whatsapp->sendDealerNotification($order, $dealer, $userId);
                }
            }

            $this->sheets->syncOrder($order, $userId);

            ActivityLog::create([
                'user_id'        => $userId,
                'action'         => 'created',
                'module'         => 'order',
                'loggable_type'  => Order::class,
                'loggable_id'    => $order->id,
                'new_values'     => ['order_number' => $order->order_number, 'total' => $total],
            ]);

            DB::commit();

            return $order->fresh(['customer', 'items', 'dealer', 'tracking']);

        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateStatus(Order $order, string $status, int $userId): Order
    {
        $old = $order->status;

        $timestamps = [];
        if ($status === 'confirmed')  $timestamps['confirmed_at'] = now();
        if ($status === 'shipped')    $timestamps['shipped_at']   = now();
        if ($status === 'delivered')  $timestamps['delivered_at'] = now();

        $order->update(array_merge(['status' => $status], $timestamps));

        // Mirror to tracking
        $trackingStatus = match($status) {
            'confirmed'        => 'picked_up',
            'packed'           => 'picked_up',
            'shipped'          => 'in_transit',
            'out_for_delivery' => 'out_for_delivery',
            'delivered'        => 'delivered',
            'cancelled'        => 'cancelled',
            default            => null,
        };

        if ($trackingStatus && $order->tracking) {
            $history = $order->tracking->tracking_history ?? [];
            $history[] = [
                'status'      => $trackingStatus,
                'description' => 'Order ' . ucwords(str_replace('_', ' ', $status)),
                'location'    => $order->tracking->current_location ?? 'In Transit',
                'timestamp'   => now()->toIso8601String(),
            ];
            $order->tracking->update([
                'status'        => $trackingStatus,
                'tracking_history' => $history,
            ]);
        }

        ActivityLog::create([
            'user_id'        => $userId,
            'action'         => 'status_updated',
            'module'         => 'order',
            'loggable_type'  => Order::class,
            'loggable_id'    => $order->id,
            'old_values'     => ['status' => $old],
            'new_values'     => ['status' => $status],
        ]);

        return $order->fresh(['customer', 'items', 'dealer', 'tracking']);
    }

    private function findOrCreateCustomer(array $data, int $userId): Customer
    {
        if (! empty($data['customer_id'])) {
            return Customer::findOrFail($data['customer_id']);
        }

        $phone = preg_replace('/[^0-9+]/', '', $data['customer_phone'] ?? '');

        return Customer::firstOrCreate(
            ['phone' => $phone],
            [
                'user_id'         => $userId,
                'name'            => $data['customer_name']    ?? 'Customer',
                'whatsapp_number' => $data['customer_phone']   ?? $phone,
                'email'           => $data['customer_email']   ?? null,
                'address'         => $data['shipping_address'] ?? null,
                'city'            => $data['shipping_city']    ?? null,
                'state'           => $data['shipping_state']   ?? null,
                'pincode'         => $data['shipping_pincode'] ?? null,
            ]
        );
    }

    private function generateOrderNumber(int $userId): string
    {
        $count = Order::where('user_id', $userId)->withTrashed()->count() + 1;
        return 'WS-' . date('Ymd') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
