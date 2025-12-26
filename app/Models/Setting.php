<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'setting_key',
        'setting_value',
        'last_updated_at',
    ];

    protected $casts = [
        'last_updated_at' => 'datetime',
    ];

    /**
     * Get a setting value by key
     * 
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        $setting = self::where('setting_key', $key)->first();
        return $setting ? $setting->setting_value : $default;
    }

    /**
     * Set a setting value by key
     * 
     * @param string $key
     * @param mixed $value
     * @param bool $updateTimestamp
     * @return Setting
     */
    public static function set(string $key, $value, bool $updateTimestamp = true): Setting
    {
        $data = ['setting_value' => $value];
        
        if ($updateTimestamp) {
            $data['last_updated_at'] = now();
        }
        
        return self::updateOrCreate(
            ['setting_key' => $key],
            $data
        );
    }
}
