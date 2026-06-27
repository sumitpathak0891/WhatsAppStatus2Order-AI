<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Tracking;
use Carbon\Carbon;

class TrackingService
{
    private const COURIERS = ['DTDC', 'Blue Dart', 'Delhivery', 'Ekart', 'Xpressbees', 'Shadowfax'];

    public function generateForOrder(Order $order): Tracking
    {
        if ($order->tracking) {
            return $order->tracking;
        }

        $awb      = $this->generateAwb($order->id);
        $courier  = self::COURIERS[array_rand(self::COURIERS)];
        $history  = $this->buildHistory($order->created_at, $order->status);
        $estDate  = Carbon::now()->addDays(rand(2, 5));

        return Tracking::create([
            'order_id'           => $order->id,
            'awb_code'           => $awb,
            'courier_name'       => $courier,
            'status'             => $this->orderStatusToTracking($order->status),
            'status_description' => $this->trackingLabel($order->status),
            'current_location'   => $this->pickCity(),
            'estimated_delivery' => $estDate,
            'tracking_history'   => $history,
        ]);
    }

    public function refreshHistory(Tracking $tracking, string $orderStatus): Tracking
    {
        $history = $this->buildHistory($tracking->created_at, $orderStatus);
        $tracking->update([
            'status'             => $this->orderStatusToTracking($orderStatus),
            'status_description' => $this->trackingLabel($orderStatus),
            'tracking_history'   => $history,
        ]);
        return $tracking->fresh();
    }

    private function generateAwb(int $orderId): string
    {
        return 'TRK' . date('Y') . str_pad($orderId, 6, '0', STR_PAD_LEFT);
    }

    private function orderStatusToTracking(string $orderStatus): string
    {
        return match($orderStatus) {
            'confirmed', 'processing', 'packed' => 'picked_up',
            'shipped'          => 'in_transit',
            'out_for_delivery' => 'out_for_delivery',
            'delivered'        => 'delivered',
            'cancelled'        => 'cancelled',
            default            => 'pending',
        };
    }

    private function trackingLabel(string $orderStatus): string
    {
        return match($orderStatus) {
            'pending'          => 'Order placed, awaiting confirmation',
            'confirmed'        => 'Order confirmed and being prepared',
            'processing'       => 'Order is being processed',
            'packed'           => 'Order packed, ready for pickup',
            'shipped'          => 'Shipment in transit',
            'out_for_delivery' => 'Out for delivery today',
            'delivered'        => 'Successfully delivered',
            'cancelled'        => 'Shipment cancelled',
            default            => 'Status updated',
        };
    }

    private function buildHistory(Carbon $orderDate, string $currentStatus): array
    {
        $stages = [
            'pending'          => ['Order Received',         'Your order has been placed successfully.',           0,  0],
            'confirmed'        => ['Order Confirmed',        'Seller confirmed your order.',                      1,  30],
            'processing'       => ['Processing',             'Your order is being processed at the warehouse.',   2,  0],
            'packed'           => ['Packed',                 'Order packed and ready for courier pickup.',        3,  0],
            'shipped'          => ['In Transit',             'Package picked up and in transit.',                 1,  0],
            'out_for_delivery' => ['Out for Delivery',       'Package is out for delivery today.',                2,  0],
            'delivered'        => ['Delivered',              'Package delivered successfully.',                   3,  0],
        ];

        $flow = ['pending', 'confirmed', 'processing', 'packed', 'shipped', 'out_for_delivery', 'delivered'];
        $currentIdx = array_search($currentStatus, $flow);
        if ($currentIdx === false) $currentIdx = 0;

        $history = [];
        $time    = $orderDate->copy();

        foreach ($flow as $i => $stage) {
            if ($i > $currentIdx) break;
            [$label, $desc, $days, $mins] = $stages[$stage];
            $time = $time->copy()->addDays($days)->addMinutes($mins);

            $history[] = [
                'status'      => $this->orderStatusToTracking($stage),
                'label'       => $label,
                'description' => $desc,
                'location'    => $this->pickCity(),
                'timestamp'   => $time->toIso8601String(),
            ];
        }

        return array_reverse($history); // Latest first
    }

    private function pickCity(): string
    {
        $cities = ['Mumbai Hub', 'Delhi Gateway', 'Bangalore Warehouse', 'Hyderabad Depot',
                   'Chennai Sort Center', 'Pune Hub', 'Ahmedabad Center', 'Kolkata Gateway'];
        return $cities[array_rand($cities)];
    }
}
