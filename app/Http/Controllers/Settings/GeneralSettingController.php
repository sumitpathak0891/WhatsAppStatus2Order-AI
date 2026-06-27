<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\GeneralSettingRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GeneralSettingController extends Controller
{
    public function __construct(private readonly SettingService $settings) {}

    public function index(): View
    {
        $data = $this->settings->getGroup('general');

        return view('settings.general', compact('data'));
    }

    public function update(GeneralSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store("logos/{$uid}", 'public');
            $this->settings->set('general', 'logo', $path, [], $uid);
        }

        $fields = ['business_name', 'business_phone', 'business_email', 'business_address', 'gst_number', 'currency', 'timezone'];

        foreach ($fields as $field) {
            $this->settings->set('general', $field, $request->input($field, ''), [], $uid);
        }

        return back()->with('success', 'General settings saved successfully.');
    }
}
