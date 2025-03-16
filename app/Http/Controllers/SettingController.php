<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller {
    
    public function getSettings() {
        return response()->json(Auth::user()->settings);
    }

    public function updateSettings(Request $request) {
        $request->validate([
            'notification_preference' => 'in:email,sms,app',
            'solar_panel_orientation' => 'nullable|string|max:255'
        ]);

        $settings = Setting::updateOrCreate(
            ['user_id' => Auth::id()],
            ['notification_preference' => $request->notification_preference, 'solar_panel_orientation' => $request->solar_panel_orientation]
        );

        return response()->json(['message' => 'Settings updated', 'settings' => $settings]);
    }
}
