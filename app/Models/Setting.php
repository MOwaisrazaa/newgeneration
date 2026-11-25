<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    /**
     * Get setting value by key.
     */
    public static function get($key, $default = null)
    {
        try {
            $setting = self::where('key', $key)->first();
            if ($setting) {
                // Check if the value is JSON, decode if so
                $decoded = json_decode($setting->value, true);
                $val = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $setting->value;
                return is_string($val) ? \App\Services\StoreSettingsService::normalizeValue($val) : $val;
            }
        } catch (\Throwable $e) {
            // Catch DB/Table exceptions gracefully
        }
        return is_string($default) ? \App\Services\StoreSettingsService::normalizeValue($default) : $default;
    }

    /**
     * Set setting value by key.
     */
    public static function set($key, $value)
    {
        try {
            if (is_string($value)) {
                $value = \App\Services\StoreSettingsService::normalizeValue($value);
            }
            $valStr = is_array($value) || is_object($value) ? json_encode($value) : $value;
            self::updateOrCreate(['key' => $key], ['value' => $valStr]);
        } catch (\Throwable $e) {
            // Catch DB/Table exceptions gracefully
        }
    }
}
