<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

function setting($key, $default = null)
{
    $cacheKey = 'setting_' . $key;

    if (Cache::has($cacheKey)) {
        return Cache::get($cacheKey);
    }

    $row = Setting::where('key', $key)->first();

    if ($row) {
        Cache::forever($cacheKey, $row->value);
        return $row->value;
    }

    return $default;
}

function set_setting($key, $value)
{
    $cacheKey = 'setting_' . $key;

    Cache::forget($cacheKey);

    $row = Setting::where('key', $key)->first();

    if ($row) {
        $row->value = $value;
        $row->save();
    } else {
        Setting::create([
            'key' => $key,
            'value' => $value
        ]);
    }

    return true;
}
