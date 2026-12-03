<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
     protected $table = 'settings';

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }


    public function getImageUrlAttribute()
    {
        if (!$this->value || $this->type !== 'image') {
            return null;
        }

        return asset('storage/' . ltrim($this->value, '/'));
    }

    /*
    |--------------------------------------------------------------------------
    | GET SETTING VALUE
    |--------------------------------------------------------------------------
    */

    public static function getValue(string $key, $default = null)
    {
        return static::where('key', $key)
            ->value('value') ?? $default;
    }

    /*
    |--------------------------------------------------------------------------
    | SAVE SETTING VALUE
    |--------------------------------------------------------------------------
    */

    public static function setValue(
        string $key,
        $value,
        string $group = 'general',
        string $type = 'text',
        bool $isPublic = true
    ): self {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'type' => $type,
                'is_public' => $isPublic,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GROUP SETTINGS
    |--------------------------------------------------------------------------
    */

    public static function getGroup(string $group)
    {
        return static::where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | ALL SETTINGS
    |--------------------------------------------------------------------------
    */

    public static function getAllSettings(): array
    {
        return static::all()
            ->groupBy('group')
            ->map(function ($settings) {
                return $settings->pluck('value', 'key')->toArray();
            })
            ->toArray();
    }

}
