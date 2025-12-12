<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue($key, $default = null)
    {
        $cacheKey = 'setting_' . $key;

        return Cache::rememberForever($cacheKey, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();

            return $setting ? $setting->value : $default;
        });
    }

    public static function setValue($key, $value)
    {
        $cacheKey = 'setting_' . $key;

        Cache::forget($cacheKey);

        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
