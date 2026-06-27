<?php

namespace App\Observers;

use App\Models\Setting;
use App\Models\User;

class UserObserver
{
    public function created(User $user): void
    {
        $defaults = [
            // General
            ['group' => 'general', 'key' => 'business_name', 'value' => $user->business_name ?? $user->name, 'type' => 'string'],
            ['group' => 'general', 'key' => 'currency',      'value' => 'INR',                                 'type' => 'string'],
            ['group' => 'general', 'key' => 'timezone',      'value' => 'Asia/Kolkata',                        'type' => 'string'],

            // AI (disabled by default)
            ['group' => 'ai', 'key' => 'enabled',    'value' => '0',    'type' => 'boolean'],
            ['group' => 'ai', 'key' => 'provider',   'value' => 'claude', 'type' => 'string'],
            ['group' => 'ai', 'key' => 'model',      'value' => 'claude-sonnet-4-6', 'type' => 'string'],
            ['group' => 'ai', 'key' => 'max_tokens', 'value' => '2048',  'type' => 'integer'],

            // WhatsApp (disabled by default)
            ['group' => 'whatsapp', 'key' => 'enabled',       'value' => '0', 'type' => 'boolean'],
            ['group' => 'whatsapp', 'key' => 'verify_token',  'value' => 'ws2o_' . bin2hex(random_bytes(8)), 'type' => 'string'],

            // Google (disabled by default)
            ['group' => 'google', 'key' => 'enable_login',  'value' => '0', 'type' => 'boolean'],
            ['group' => 'google', 'key' => 'enable_sheets', 'value' => '0', 'type' => 'boolean'],

            // n8n (disabled by default)
            ['group' => 'n8n', 'key' => 'enabled', 'value' => '0', 'type' => 'boolean'],
            ['group' => 'n8n', 'key' => 'base_url', 'value' => 'http://localhost:5678', 'type' => 'string'],

            // Shipping (mock by default)
            ['group' => 'shipping', 'key' => 'enabled',  'value' => '0',    'type' => 'boolean'],
            ['group' => 'shipping', 'key' => 'provider', 'value' => 'mock', 'type' => 'string'],
        ];

        foreach ($defaults as $default) {
            Setting::firstOrCreate(
                ['user_id' => $user->id, 'group' => $default['group'], 'key' => $default['key']],
                ['value' => $default['value'], 'type' => $default['type'], 'is_encrypted' => false]
            );
        }
    }
}
