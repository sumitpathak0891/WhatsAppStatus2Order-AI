<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\WhatsAppSettingRequest;
use App\Services\IntegrationService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WhatsAppSettingController extends Controller
{
    public function __construct(
        private readonly SettingService    $settings,
        private readonly IntegrationService $integration,
    ) {}

    public function index(): View
    {
        $uid        = auth()->id();
        $data       = $this->settings->getGroup('whatsapp', $uid);
        $webhookUrl = url('/api/whatsapp/webhook');

        return view('settings.whatsapp', compact('data', 'webhookUrl'));
    }

    public function update(WhatsAppSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;
        $v   = $request->validated();

        $this->settings->set('whatsapp', 'enabled', $v['enabled'] ?? false, ['type' => 'boolean'], $uid);
        $this->settings->set('whatsapp', 'business_number', $v['business_number'] ?? '', [], $uid);
        $this->settings->set('whatsapp', 'phone_number_id', $v['phone_number_id'] ?? '', [], $uid);
        $this->settings->set('whatsapp', 'verify_token', $v['verify_token'] ?? '', [], $uid);

        if (filled($v['access_token'] ?? '')) {
            $this->settings->set('whatsapp', 'access_token', $v['access_token'], ['encrypted' => true], $uid);
        }
        if (filled($v['webhook_secret'] ?? '')) {
            $this->settings->set('whatsapp', 'webhook_secret', $v['webhook_secret'], ['encrypted' => true], $uid);
        }

        return back()->with('success', 'WhatsApp settings saved successfully.');
    }

    public function testConnection(): JsonResponse
    {
        $result = $this->integration->testWhatsAppConnection(auth()->id());

        return response()->json($result);
    }
}
