<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'salon_name'    => Setting::get('salon_name', 'Shantty Salon'),
            'address'       => Setting::get('address', ''),
            'whatsapp'      => Setting::get('whatsapp', ''),
            'email'         => Setting::get('email', ''),
            'opening_hours' => Setting::get('opening_hours', ''),
            'google_maps'   => Setting::get('google_maps', ''),
        ];
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'salon_name'    => 'required|string|max:255',
            'address'       => 'nullable|string',
            'whatsapp'      => 'required|string|max:20',
            'email'         => 'nullable|email|max:255',
            'opening_hours' => 'nullable|string',
            'google_maps'   => 'nullable|string',
        ]);

        $keys = ['salon_name', 'address', 'whatsapp', 'email', 'opening_hours', 'google_maps'];
        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil disimpan!');
    }
}
