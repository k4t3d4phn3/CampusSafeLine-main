<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Settings;



class AdminSettingController extends Controller
{
    public function index()
    {
        // get all settings as key => value array
        $settings = Settings::pluck('value', 'key')->toArray();

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'contact_email' => 'required|email',
            'emergency_number' => 'nullable|string|max:20',
            'session_timeout' => 'required|integer|min:1',
            'min_password_length' => 'required|integer|min:6',
        ]);

        $settingsData = [
            'app_name' => $request->app_name,
            'contact_email' => $request->contact_email,
            'emergency_number' => $request->emergency_number,
            'session_timeout' => $request->session_timeout,
            'min_password_length' => $request->min_password_length,
            'email_new_report' => $request->has('email_new_report') ? '1' : '0',
            'email_status_update' => $request->has('email_status_update') ? '1' : '0',
        ];

        foreach ($settingsData as $key => $value) {
            Settings::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings')->with('success', 'Settings updated successfully.');
    }
}
