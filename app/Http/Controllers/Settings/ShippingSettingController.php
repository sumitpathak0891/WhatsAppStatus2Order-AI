<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ShippingSettingRequest;
use App\Services\IntegrationService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShippingSettingController extends Controller
{
    public function __construct(
        private readonly SettingService    $settings,
        private readonly IntegrationService $integration,
    ) {}

    public function index(): View
    {
        $uid  = auth()->id();
        $data = $this->settings->getGroup('shipping', $uid);

        return view('settings.shipping', compact('data'));
    }

    public function update(ShippingSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;
        $v   = $request->validated();

        $this->settings->set('shipping', 'enabled', $v['enabled'] ?? false, ['type' => 'boolean'], $uid);
        $this->settings->set('shipping', 'provider', $v['provider'] ?? 'mock', [], $uid);
        $this->settings->set('shipping', 'shiprocket_email', $v['shiprocket_email'] ?? '', [], $uid);

        if (filled($v['shiprocket_password'] ?? '')) {
            $this->settings->set('shipping', 'shiprocket_password', $v['shiprocket_password'], ['encrypted' => true], $uid);
        }
        if (filled($v['shiprocket_token'] ?? '')) {
            $this->settings->set('shipping', 'shiprocket_token', $v['shiprocket_token'], ['encrypted' => true], $uid);
        }

        return back()->with('success', 'Shipping settings saved successfully.');
    }

    public function testConnection(): JsonResponse
    {
        $result = $this->integration->testShiprocketConnection(auth()->id());

        return response()->json($result);
    }
}
