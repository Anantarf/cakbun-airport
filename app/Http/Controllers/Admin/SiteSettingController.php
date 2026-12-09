<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminImageUploader;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    protected const IMAGE_FIELDS = [
        'logo_header_file' => 'logo_header',
        'logo_blu_file' => 'logo_blu',
        'hero_image_file' => 'hero_image',
        'welcome_photo_file' => 'welcome_photo',
    ];

    public function edit(): View
    {
        $settings = SiteSettings::all();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'airport_name' => ['required', 'string', 'max:120'],
            'airport_official_name' => ['required', 'string', 'max:150'],
            'unit_name' => ['required', 'string', 'max:200'],
            'iata_code' => ['required', 'string', 'max:10'],
            'icao_code' => ['required', 'string', 'max:10'],
            'welcome_name' => ['required', 'string', 'max:150'],
            'welcome_title' => ['required', 'string', 'max:200'],
            'welcome_text' => ['required', 'string', 'max:5000'],
            'address' => ['required', 'string', 'max:300'],
            'address_short' => ['required', 'string', 'max:150'],
            'address_district' => ['required', 'string', 'max:150'],
            'address_region' => ['required', 'string', 'max:100'],
            'phone_primary' => ['required', 'string', 'max:50'],
            'phone_secondary' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'operating_hours' => ['required', 'string', 'max:150'],
            'operating_notes' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
            'ppid_external_url' => ['nullable', 'url', 'max:255'],
            'logo_header_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'logo_blu_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'hero_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'welcome_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $current = SiteSettings::all();
        $defaults = SiteSettings::defaults();

        $payload = [];
        foreach ($validated as $key => $value) {
            if (! array_key_exists($key, self::IMAGE_FIELDS)) {
                $payload[$key] = trim((string) ($value ?? ''));
            }
        }

        foreach (self::IMAGE_FIELDS as $inputName => $settingKey) {
            if ($request->boolean('reset_'.$settingKey)) {
                $old = $current[$settingKey] ?? '';
                if ($old !== '' && ! str_starts_with($old, 'images/')) {
                    AdminImageUploader::delete($old);
                }
                $payload[$settingKey] = $defaults[$settingKey];
            }

            if ($request->hasFile($inputName)) {
                $old = $current[$settingKey] ?? '';
                if ($old !== '' && ! str_starts_with($old, 'images/')) {
                    AdminImageUploader::delete($old);
                }
                $payload[$settingKey] = AdminImageUploader::storeAsWebp($request->file($inputName), 'settings');
            }
        }

        SiteSettings::setMany($payload, 'site');

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
