<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    /**
     * Get setting value by key
     */
    public static function get(string $key, $default = null)
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $setting = self::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set setting value by key
     */
    public static function set(string $key, $value): void
    {
        self::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget("setting_{$key}");
    }

    /**
     * Get all attendance time settings
     */
    public static function getAttendanceTimeSettings(): array
    {
        return [
            'check_in_start' => self::get('check_in_start_time', '06:00'),
            'check_in_end' => self::get('check_in_end_time', '09:00'),
            'check_out_start' => self::get('check_out_start_time', '14:00'),
            'check_out_end' => self::get('check_out_end_time', '17:00'),
        ];
    }
}
