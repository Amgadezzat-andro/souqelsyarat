<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key','value','group','type'];

    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever('setting_'.$key, function() use ($key, $default) {
            $record = static::where('key', $key)->first();
            if (!$record) return $default;
            return $record->castValue();
        });
    }

    public static function set(string $key, $value, string $type = 'string', string $group = null): Setting
    {
        Cache::forget('setting_'.$key);
        $record = static::updateOrCreate(['key' => $key], [
            'value' => is_array($value) ? json_encode($value) : (string)$value,
            'type' => $type,
            'group' => $group,
        ]);
        return $record;
    }

    public function castValue()
    {
        return match($this->type) {
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOL),
            'json' => json_decode($this->value, true),
            default => $this->value,
        };
    }
}
