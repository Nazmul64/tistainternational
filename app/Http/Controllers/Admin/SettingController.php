<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SystemSetting::pluck('setting_value', 'setting_key')->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'topbar_slogan' => ['nullable', 'string', 'max:255'],
            'topbar_email' => ['nullable', 'string', 'max:150'],
            'topbar_website' => ['nullable', 'string', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'footer_about' => ['nullable', 'string', 'max:1000'],
            'footer_tagline' => ['nullable', 'string', 'max:255'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],
            'developed_by_name' => ['nullable', 'string', 'max:150'],
            'developed_by_url' => ['nullable', 'string', 'max:255'],
            'social_facebook' => ['nullable', 'string', 'max:255'],
            'social_tiktok' => ['nullable', 'string', 'max:255'],
            'social_whatsapp' => ['nullable', 'string', 'max:255'],
            'social_linkedin' => ['nullable', 'string', 'max:255'],
            'social_youtube' => ['nullable', 'string', 'max:255'],
            'site_logo' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('site_logo')) {
            $dir = public_path('uploads/settings');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('site_logo');
            $filename = 'logo_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['site_logo'] = 'uploads/settings/' . $filename;
        } else {
            unset($data['site_logo']);
        }

        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $key],
                [
                    'setting_value' => $value,
                    'setting_group' => str_starts_with($key, 'social_') ? 'social' : (str_starts_with($key, 'footer_') ? 'footer' : 'general'),
                    'updated_by' => $request->user()->id,
                ]
            );
        }

        return back()->with('success', 'ওয়েবসাইট সেটিংস, লোগো, ফুটার ও সোশ্যাল মিডিয়া লিংক সফলভাবে আপডেট হয়েছে!');
    }
}
