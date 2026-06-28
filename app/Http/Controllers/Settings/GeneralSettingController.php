<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\GeneralSettingRequest;
use App\Services\SettingService;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GeneralSettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
        private readonly UploadService $upload,
    ) {}

    public function index(): View
    {
        $data = $this->settings->getGroup('general');

        return view('settings.general', compact('data'));
    }

    public function update(GeneralSettingRequest $request): RedirectResponse
    {
        $uid = $request->user()->id;

        if ($request->hasFile('logo')) {
            $path = $this->upload->uploadImage($request->file('logo'), "logos/{$uid}");
            $this->settings->set('general', 'logo', $path, [], $uid);
        }

        $fields = ['business_name', 'business_phone', 'business_email', 'business_address', 'gst_number', 'currency', 'timezone'];

        foreach ($fields as $field) {
            $this->settings->set('general', $field, $request->input($field, ''), [], $uid);
        }

        return back()->with('success', 'General settings saved successfully.');
    }
}
