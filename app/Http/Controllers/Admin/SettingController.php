<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show the settings form.
     */
    public function index()
    {
        $setting = Setting::first();

        return view('pages.admin.settings.index', compact('setting'));
    }

    /**
     * Update the settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_title'        => 'nullable|string|max:255',
            'site_description'  => 'nullable|string',
            'site_keywords'     => 'nullable|string',
            'site_logo'         => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'site_favicon'      => 'nullable|image|mimes:png,ico,jpg,jpeg,svg,webp|max:1024',
            'maintenance_mode'  => 'nullable|boolean',
            'contact_email'     => 'nullable|email|max:255',
            'contact_phone'     => 'nullable|string|max:50',
            'contact_address'   => 'nullable|string',
            'facebook_url'      => 'nullable',
            'instagram_url'     => 'nullable',
            'tiktok_url'     => 'nullable',
            'twitter_url'       => 'nullable',
            'youtube_url'       => 'nullable',
            'footer_text'       => 'nullable|string|max:255',
            'profit_type'       => 'nullable|in:fixed,percent',
            'profit_value'       => 'nullable|numeric|min:0',
        ]);

        $setting = Setting::firstOrCreate(['id' => 1]);

        if ($request->hasFile('site_logo')) {
            if ($setting->site_logo && Storage::disk('public')->exists($setting->site_logo)) {
                Storage::disk('public')->delete($setting->site_logo);
            }

            $validated['site_logo'] = $request->file('site_logo')->store('settings', 'public');
        }

        if ($request->hasFile('site_favicon')) {
            if ($setting->site_favicon && Storage::disk('public')->exists($setting->site_favicon)) {
                Storage::disk('public')->delete($setting->site_favicon);
            }

            $validated['site_favicon'] = $request->file('site_favicon')->store('settings', 'public');
        }

        if (!empty($validated['instagram_url'])) {
            $username = ltrim($validated['instagram_url'], '@');
            $validated['instagram_url'] = '@' . $username;
        }
        
        if (!empty($validated['tiktok_url'])) {
            $username = ltrim($validated['tiktok_url'], '@');
            $validated['tiktok_url'] = '@' . $username;
        }

        $validated['maintenance_mode'] = $request->boolean('maintenance_mode');

        $setting->update($validated);

        cache()->forget('settings');

        return redirect()
            ->back()
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}