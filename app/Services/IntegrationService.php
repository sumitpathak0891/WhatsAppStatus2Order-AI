<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IntegrationService
{
    public function __construct(
        private readonly SettingService $settings
    ) {}

    // ── AI / Claude ───────────────────────────────────────────────────────────

    public function testClaudeConnection(?int $userId = null): array
    {
        $apiKey = $this->settings->getString('ai', 'claude_api_key', '', $userId);

        if (empty($apiKey)) {
            return ['success' => false, 'message' => 'Claude API key is not configured.'];
        }

        try {
            $response = Http::withHeaders([
                'x-api-key'         => $apiKey,
                'anthropic-version' => '2023-06-01',
                'Content-Type'      => 'application/json',
            ])->timeout(10)->post('https://api.anthropic.com/v1/messages', [
                'model'      => 'claude-haiku-4-5-20251001',
                'max_tokens' => 10,
                'messages'   => [['role' => 'user', 'content' => 'Say OK']],
            ]);

            if ($response->successful()) {
                return ['success' => true, 'message' => 'Claude API connected successfully.'];
            }

            return [
                'success' => false,
                'message' => 'API returned error: ' . ($response->json('error.message') ?? $response->status()),
            ];
        } catch (ConnectionException $e) {
            return ['success' => false, 'message' => 'Connection failed: ' . $e->getMessage()];
        }
    }

    // ── WhatsApp ──────────────────────────────────────────────────────────────

    public function testWhatsAppConnection(?int $userId = null): array
    {
        $token   = $this->settings->getString('whatsapp', 'access_token', '', $userId);
        $phoneId = $this->settings->getString('whatsapp', 'phone_number_id', '', $userId);

        if (empty($token) || empty($phoneId)) {
            return ['success' => false, 'message' => 'WhatsApp Access Token and Phone Number ID are required.'];
        }

        try {
            $version  = config('services.whatsapp.api_version', 'v19.0');
            $response = Http::withToken($token)
                ->timeout(10)
                ->get("https://graph.facebook.com/{$version}/{$phoneId}");

            if ($response->successful()) {
                $name = $response->json('display_phone_number') ?? 'Unknown';
                return ['success' => true, 'message' => "Connected to WhatsApp number: {$name}"];
            }

            return [
                'success' => false,
                'message' => 'API error: ' . ($response->json('error.message') ?? $response->status()),
            ];
        } catch (ConnectionException $e) {
            return ['success' => false, 'message' => 'Connection failed: ' . $e->getMessage()];
        }
    }

    // ── n8n ───────────────────────────────────────────────────────────────────

    public function testN8nConnection(?int $userId = null): array
    {
        $baseUrl = $this->settings->getString('n8n', 'base_url', '', $userId);

        if (empty($baseUrl)) {
            return ['success' => false, 'message' => 'n8n Base URL is not configured.'];
        }

        try {
            $response = Http::timeout(8)->get(rtrim($baseUrl, '/') . '/healthz');

            if ($response->successful() || $response->status() === 401) {
                return ['success' => true, 'message' => 'n8n instance is reachable.'];
            }

            return ['success' => false, 'message' => "n8n returned HTTP {$response->status()}."];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Could not reach n8n: ' . $e->getMessage()];
        }
    }

    // ── Shiprocket ────────────────────────────────────────────────────────────

    public function testShiprocketConnection(?int $userId = null): array
    {
        $email    = $this->settings->getString('shipping', 'shiprocket_email', '', $userId);
        $password = $this->settings->getString('shipping', 'shiprocket_password', '', $userId);

        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Shiprocket email and password are required.'];
        }

        try {
            $response = Http::timeout(10)
                ->post('https://apiv2.shiprocket.in/v1/external/auth/login', [
                    'email'    => $email,
                    'password' => $password,
                ]);

            if ($response->successful() && $response->json('token')) {
                return ['success' => true, 'message' => 'Shiprocket authenticated successfully.'];
            }

            return [
                'success' => false,
                'message' => 'Auth failed: ' . ($response->json('message') ?? 'Invalid credentials'),
            ];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Connection failed: ' . $e->getMessage()];
        }
    }

    // ── Google ────────────────────────────────────────────────────────────────

    public function testGoogleConnection(?int $userId = null): array
    {
        $clientId = $this->settings->getString('google', 'client_id', '', $userId);

        if (empty($clientId)) {
            return ['success' => false, 'message' => 'Google Client ID is not configured.'];
        }

        // Lightweight validation — actual OAuth test requires a redirect flow
        return [
            'success' => true,
            'message' => 'Google credentials are saved. Full validation happens during OAuth login flow.',
        ];
    }
}
