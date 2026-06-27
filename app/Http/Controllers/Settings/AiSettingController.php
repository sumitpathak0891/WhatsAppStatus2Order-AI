<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\AiSettingRequest;
use App\Services\IntegrationService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AiSettingController extends Controller
{
    public function __construct(
        private readonly SettingService    $settings,
        private readonly IntegrationService $integration,
    ) {}

    public function index(): View
    {
        $uid  = auth()->id();
        $data = $this->settings->getGroup('ai', $uid);
        $masked = $this->getMasked($uid);

        return view('settings.ai', compact('data', 'masked'));
    }

    public function update(AiSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;
        $v   = $request->validated();

        $this->settings->set('ai', 'enabled', $v['enabled'] ?? false, ['type' => 'boolean'], $uid);
        $this->settings->set('ai', 'provider', $v['provider'] ?? 'claude', [], $uid);
        $this->settings->set('ai', 'model', $v['model'] ?? '', [], $uid);
        $this->settings->set('ai', 'max_tokens', $v['max_tokens'] ?? 2048, ['type' => 'integer'], $uid);

        foreach (['claude_api_key', 'openai_api_key', 'gemini_api_key'] as $keyField) {
            if (filled($v[$keyField] ?? '')) {
                $this->settings->set('ai', $keyField, $v[$keyField], ['encrypted' => true], $uid);
            }
        }

        return back()->with('success', 'AI settings saved successfully.');
    }

    public function testConnection(): JsonResponse
    {
        $result = $this->integration->testClaudeConnection(auth()->id());

        return response()->json($result);
    }

    private function getMasked(int $uid): array
    {
        $masked = [];

        foreach (['claude_api_key', 'openai_api_key', 'gemini_api_key'] as $keyField) {
            $raw = $this->settings->getString('ai', $keyField, '', $uid);
            $masked[$keyField] = $raw ? (substr($raw, 0, 6) . str_repeat('*', 20) . substr($raw, -4)) : '';
        }

        return $masked;
    }
}
