<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show()
    {
        return response()->json(Setting::all_());
    }

    public function update(Request $request)
    {
        $d = $request->validate([
            'shop_name' => 'required|string|max:40',
            'currency' => 'required|string|max:6',
            'whatsapp' => ['nullable', 'regex:/^[1-9][0-9]{9,14}$/'],
            'email' => 'nullable|email|max:120',
            'phone' => 'nullable|string|max:30',
            'instagram' => ['nullable', 'url', 'starts_with:https://', 'max:200'],
            'facebook' => ['nullable', 'url', 'starts_with:https://', 'max:200'],
            'address' => 'nullable|string|max:200',
            'hero_title' => 'required|string|max:120',
            'hero_lead' => 'required|string|max:300',
            'announcement' => 'nullable|string|max:160',
            'perks' => 'array|max:4',
            'perks.*' => 'string|max:60',
            'story' => 'nullable|string|max:600',
            'shipping_fee' => 'required|integer|min:0|max:100000',
            'free_shipping_over' => 'required|integer|min:0|max:10000000',
            'cod_enabled' => 'boolean',
            'delivery_days' => 'nullable|string|max:60',
            'return_policy' => 'nullable|string|max:600',
        ], ['whatsapp.regex' => 'Write the number with country code and no leading 0, e.g. 923001234567.']);
        $d['perks'] = array_values(array_filter(array_map('trim', $d['perks'] ?? [])));
        foreach ($d as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }

        return response()->json(Setting::all_());
    }
}
