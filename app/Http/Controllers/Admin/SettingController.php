<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'groups' => config('admin.setting_groups'),
            'values' => Setting::pluck('value', 'key')->all(),
        ]);
    }

    public function update(Request $request)
    {
        foreach (config('admin.setting_groups') as $group => $meta) {
            foreach ($meta['fields'] as $key => $field) {
                if ($request->has($key)) {
                    Setting::put($key, $request->input($key), $group);
                }
            }
        }

        Setting::forgetCache();

        return back()->with('status', 'تنظیمات ذخیره شد.');
    }
}
