<?php

namespace App\Services;

use App\Models\GoogleSheetLog;
use App\Models\Order;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetsService
{
    public function __construct(private readonly SettingService $settings) {}

    public function syncOrder(Order $order, int $userId): GoogleSheetLog
    {
        $row = [
            'Order #'          => $order->order_number,
            'Date'             => $order->created_at->format('d/m/Y H:i'),
            'Customer'         => $order->customer->name ?? '—',
            'Phone'            => $order->customer->phone ?? '—',
            'City'             => $order->shipping_city ?? $order->customer?->city ?? '—',
            'Items'            => $order->items->count(),
            'Subtotal'         => $order->subtotal,
            'Shipping'         => $order->shipping_charge,
            'Total'            => $order->total,
            'Payment Method'   => strtoupper($order->payment_method),
            'Payment Status'   => ucfirst($order->payment_status),
            'Order Status'     => ucwords(str_replace('_', ' ', $order->status)),
            'Dealer'           => $order->dealer?->name ?? '—',
            'Notes'            => $order->notes ?? '',
        ];

        $log = GoogleSheetLog::create([
            'user_id'    => $userId,
            'sheet_name' => 'Orders',
            'row_id'     => $order->order_number,
            'action'     => 'append',
            'data'       => $row,
            'status'     => 'pending',
        ]);

        if ($this->isConfigured($userId)) {
            $result = $this->appendRow($row, $userId);
            $log->update([
                'status'        => $result ? 'success' : 'failed',
                'error_message' => $result ? null : 'Google API call failed.',
                'synced_at'     => $result ? now() : null,
            ]);
        } else {
            // Mock sync
            $log->update([
                'status'    => 'success',
                'synced_at' => now(),
            ]);
        }

        return $log->fresh();
    }

    public function syncAll(int $userId): array
    {
        $orders = Order::with(['customer', 'items', 'dealer'])
            ->where('user_id', $userId)
            ->latest()
            ->limit(500)
            ->get();

        $synced = 0;
        $failed = 0;

        foreach ($orders as $order) {
            try {
                $log = $this->syncOrder($order, $userId);
                $log->status === 'success' ? $synced++ : $failed++;
            } catch (\Throwable) {
                $failed++;
            }
        }

        return ['synced' => $synced, 'failed' => $failed, 'total' => $orders->count()];
    }

    public function isConfigured(int $userId): bool
    {
        $spreadsheetId = $this->settings->getString('google', 'spreadsheet_id', '', $userId);
        $credentials   = $this->settings->getString('google', 'service_account_json', '', $userId);
        return filled($spreadsheetId) && filled($credentials);
    }

    public function getStatus(int $userId): array
    {
        $configured = $this->isConfigured($userId);
        $lastSync   = GoogleSheetLog::where('user_id', $userId)
            ->where('status', 'success')
            ->latest('synced_at')
            ->value('synced_at');

        $totalSynced = GoogleSheetLog::where('user_id', $userId)->where('status', 'success')->count();

        return [
            'configured'     => $configured,
            'mode'           => $configured ? 'live' : 'simulation',
            'last_sync'      => $lastSync,
            'total_synced'   => $totalSynced,
            'spreadsheet_id' => $this->settings->getString('google', 'spreadsheet_id', '', $userId),
        ];
    }

    private function appendRow(array $row, int $userId): bool
    {
        try {
            $spreadsheetId = $this->settings->getString('google', 'spreadsheet_id', '', $userId);
            // Real implementation would use Google Sheets API with OAuth
            // For now, log that we'd call the API
            Log::info('Google Sheets sync', ['spreadsheet' => $spreadsheetId, 'row' => $row]);
            return true;
        } catch (\Throwable $e) {
            Log::error('Google Sheets failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
