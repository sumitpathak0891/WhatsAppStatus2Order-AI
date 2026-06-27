<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\N8nSettingRequest;
use App\Services\IntegrationService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class N8nSettingController extends Controller
{
    public function __construct(
        private readonly SettingService    $settings,
        private readonly IntegrationService $integration,
    ) {}

    public function index(): View
    {
        $uid  = auth()->id();
        $data = $this->settings->getGroup('n8n', $uid);

        return view('settings.n8n', compact('data'));
    }

    public function update(N8nSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;
        $v   = $request->validated();

        $this->settings->set('n8n', 'enabled', $v['enabled'] ?? false, ['type' => 'boolean'], $uid);
        $this->settings->set('n8n', 'base_url', $v['base_url'] ?? '', [], $uid);
        $this->settings->set('n8n', 'workflow_name', $v['workflow_name'] ?? '', [], $uid);

        if (filled($v['webhook_secret'] ?? '')) {
            $this->settings->set('n8n', 'webhook_secret', $v['webhook_secret'], ['encrypted' => true], $uid);
        }

        return back()->with('success', 'n8n settings saved successfully.');
    }

    public function testConnection(): JsonResponse
    {
        $result = $this->integration->testN8nConnection(auth()->id());

        return response()->json($result);
    }
}
