<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\GoogleSettingRequest;
use App\Services\IntegrationService;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GoogleSettingController extends Controller
{
    public function __construct(
        private readonly SettingService    $settings,
        private readonly IntegrationService $integration,
    ) {}

    public function index(): View
    {
        $uid  = auth()->id();
        $data = $this->settings->getGroup('google', $uid);
        $hasServiceAccount = file_exists(storage_path("app/google/{$uid}/service-account.json"));

        return view('settings.google', compact('data', 'hasServiceAccount'));
    }

    public function update(GoogleSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;
        $v   = $request->validated();

        $this->settings->set('google', 'enable_login', $v['enable_login'] ?? false, ['type' => 'boolean'], $uid);
        $this->settings->set('google', 'enable_sheets', $v['enable_sheets'] ?? false, ['type' => 'boolean'], $uid);
        $this->settings->set('google', 'sheet_id', $v['sheet_id'] ?? '', [], $uid);

        if (filled($v['client_id'] ?? '')) {
            $this->settings->set('google', 'client_id', $v['client_id'], ['encrypted' => true], $uid);
        }
        if (filled($v['client_secret'] ?? '')) {
            $this->settings->set('google', 'client_secret', $v['client_secret'], ['encrypted' => true], $uid);
        }

        if ($request->hasFile('service_account')) {
            $dir  = storage_path("app/google/{$uid}");
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $request->file('service_account')->move($dir, 'service-account.json');
            $this->settings->set('google', 'has_service_account', true, ['type' => 'boolean'], $uid);
        }

        return back()->with('success', 'Google settings saved successfully.');
    }

    public function testConnection(): JsonResponse
    {
        $result = $this->integration->testGoogleConnection(auth()->id());

        return response()->json($result);
    }
}
