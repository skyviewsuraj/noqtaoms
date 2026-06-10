<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('settings.view'), 403);
        $settings = Setting::getAllSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->can('settings.update'), 403);

        $request->validate([
            'website_name'     => 'required|string|max:100',
            'contact_email'    => 'nullable|email',
            'contact_mobile'   => 'nullable|string|max:20',
            'primary_color'    => 'nullable|string|max:20',
            'secondary_color'  => 'nullable|string|max:20',
            'sidebar_color'    => 'nullable|string|max:20',
            'navbar_color'     => 'nullable|string|max:20',
            'website_logo'     => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'favicon'          => 'nullable|image|mimes:png,ico|max:512',
        ]);

        $fields = [
            'website_name', 'contact_email', 'contact_mobile', 'contact_address',
            'primary_color', 'secondary_color', 'sidebar_color', 'navbar_color',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        if ($request->hasFile('website_logo')) {
            $old = Setting::get('website_logo');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('website_logo')->store('settings', 'public');
            Setting::set('website_logo', $path);
        }

        if ($request->hasFile('favicon')) {
            $old = Setting::get('favicon');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('favicon')->store('settings', 'public');
            Setting::set('favicon', $path);
        }

        // Clear all settings cache
        Cache::flush();

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved successfully.');
    }
}
