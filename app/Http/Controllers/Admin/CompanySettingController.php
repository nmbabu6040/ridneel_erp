<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanySettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.company', ['settings' => CompanySetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:150'],
            'name_bn'             => ['nullable', 'string', 'max:150'],
            'tagline'             => ['nullable', 'string', 'max:150'],
            'address'             => ['nullable', 'string', 'max:255'],
            'phone'               => ['nullable', 'string', 'max:30'],
            'email'               => ['nullable', 'email', 'max:150'],
            'website'             => ['nullable', 'string', 'max:150'],
            'currency_symbol'     => ['required', 'string', 'max:10'],
            'currency_code'       => ['required', 'string', 'max:10'],
            'invoice_footer_note' => ['nullable', 'string', 'max:500'],
            'logo'                => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:1024'],          // 1MB
            'favicon_image'       => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,ico', 'max:1024'],      // 1MB
        ]);

        $settings = CompanySetting::current();

        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk('public')->delete($settings->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('company', 'public');
        }

        if ($request->hasFile('favicon_image')) {
            if ($settings->favicon_emoji) {
                Storage::disk('public')->delete($settings->favicon_emoji);
            }
            $data['favicon_emoji'] = $request->file('favicon_image')->store('company', 'public');
        }

        // ফাইল অবজেক্ট database-এ যাবে না
        unset($data['logo'], $data['favicon_image']);

        $settings->update($data);
        CompanySetting::forget();

        return back()->with('success', __('app.settings_saved'));
    }
}
