<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class N8nWorkflowService
{
    private const WORKFLOW_DIR = 'n8n';

    public function all(): array
    {
        return [
            [
                'id'          => 'product_publish',
                'name'        => 'Product Publish',
                'description' => 'Triggered when a product goes live. Sends a WhatsApp notification to the seller and logs the event to Google Sheets.',
                'version'     => '1.0.0',
                'file'        => 'product_publish.json',
                'tags'        => ['product', 'whatsapp', 'google-sheets'],
                'icon'        => 'bi-box-seam-fill',
                'color'       => '#6366f1',
            ],
            [
                'id'          => 'order_creation',
                'name'        => 'Order Creation',
                'description' => 'Triggered on new order creation. Notifies the dealer via WhatsApp and creates an entry in the Orders Google Sheet.',
                'version'     => '1.0.0',
                'file'        => 'order_creation.json',
                'tags'        => ['order', 'dealer', 'whatsapp', 'google-sheets'],
                'icon'        => 'bi-bag-fill',
                'color'       => '#22c55e',
            ],
            [
                'id'          => 'dealer_notification',
                'name'        => 'Dealer Notification',
                'description' => 'Sends a formatted order summary to the dealer via WhatsApp including customer address, items, and payment method.',
                'version'     => '1.0.0',
                'file'        => 'dealer_notification.json',
                'tags'        => ['dealer', 'whatsapp'],
                'icon'        => 'bi-shop-window',
                'color'       => '#f59e0b',
            ],
            [
                'id'          => 'google_sheet_sync',
                'name'        => 'Google Sheet Sync',
                'description' => 'Syncs all new orders, customers, and payments to designated Google Sheets tabs automatically.',
                'version'     => '1.0.0',
                'file'        => 'google_sheet_sync.json',
                'tags'        => ['google-sheets', 'sync'],
                'icon'        => 'bi-table',
                'color'       => '#0ea5e9',
            ],
            [
                'id'          => 'weekly_report',
                'name'        => 'Weekly Sales Report',
                'description' => 'Runs every Monday at 9 AM. Compiles weekly sales data and sends a summary report via WhatsApp to the seller.',
                'version'     => '1.0.0',
                'file'        => 'weekly_report.json',
                'tags'        => ['report', 'whatsapp', 'scheduled'],
                'icon'        => 'bi-bar-chart-fill',
                'color'       => '#a855f7',
            ],
        ];
    }

    public function find(string $id): ?array
    {
        return collect($this->all())->firstWhere('id', $id);
    }

    public function getJsonPath(string $filename): string
    {
        return storage_path('app/' . self::WORKFLOW_DIR . '/' . $filename);
    }

    public function exists(string $filename): bool
    {
        return Storage::exists(self::WORKFLOW_DIR . '/' . $filename);
    }

    public function getJson(string $filename): ?string
    {
        if (! $this->exists($filename)) {
            return null;
        }

        return Storage::get(self::WORKFLOW_DIR . '/' . $filename);
    }

    public function preview(string $filename): ?array
    {
        $json = $this->getJson($filename);

        if (! $json) {
            return null;
        }

        return json_decode($json, true);
    }
}
