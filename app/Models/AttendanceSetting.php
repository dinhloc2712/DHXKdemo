<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AttendanceSetting extends Model
{
    protected $fillable = ['key', 'value', 'description'];

    /**
     * Lấy giá trị cài đặt theo key (có cache).
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("attendance_setting_{$key}", 600, function () use ($key, $default) {
            return static::where('key', $key)->value('value') ?? $default;
        });
    }

    /**
     * Lưu giá trị và xóa cache.
     */
    public static function set(string $key, string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("attendance_setting_{$key}");
    }

    /**
     * Lấy tất cả cài đặt dưới dạng key => value.
     */
    public static function allKeyed(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}
