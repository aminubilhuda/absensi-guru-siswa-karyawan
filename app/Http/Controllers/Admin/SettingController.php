<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getAttendanceTimeSettings();
        $defaultRadius = Setting::get('default_location_radius', 60);

        return view('admin.settings', compact('settings', 'defaultRadius'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'check_in_start_time' => 'required|date_format:H:i',
            'check_in_end_time' => 'required|date_format:H:i|after:check_in_start_time',
            'check_out_start_time' => 'required|date_format:H:i',
            'check_out_end_time' => 'required|date_format:H:i|after:check_out_start_time',
            'default_location_radius' => 'required|integer|min:1|max:1000',
        ]);

        Setting::set('check_in_start_time', $request->check_in_start_time);
        Setting::set('check_in_end_time', $request->check_in_end_time);
        Setting::set('check_out_start_time', $request->check_out_start_time);
        Setting::set('check_out_end_time', $request->check_out_end_time);
        Setting::set('default_location_radius', $request->default_location_radius);

        return back()->with('success', 'Pengaturan berhasil diupdate');
    }
}
