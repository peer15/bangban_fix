<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'label', 'value', 'satuan', 'group'];

    protected $casts = [
        'value' => 'float',
    ];

    /**
     * Get a setting value by key, with optional default.
     */
    public static function getValue(string $key, float $default = 0): float
    {
        return Cache::remember("setting_{$key}", 300, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? (float) $setting->value : $default;
        });
    }

    /**
     * Update a setting value and clear cache.
     */
    public static function setValue(string $key, float $value): void
    {
        static::where('key', $key)->update(['value' => $value]);
        Cache::forget("setting_{$key}");
    }

    /**
     * Get all settings grouped.
     */
    public static function getAllGrouped(): array
    {
        return static::orderBy('group')->orderBy('id')->get()
            ->groupBy('group')
            ->toArray();
    }
}
