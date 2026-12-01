<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use App\Models\MyTroyAviation\AircraftDocuments;

class Aircrafts extends Model
{

use HasFactory;

    protected $table = 'aircrafts';

    protected $fillable = [
        'registration',
        'aircraft_name',
        'manufacturer',
        'model',
        'serial_number',
        'aircraft_category',
        'aircraft_type',
        'year_manufactured',

        'passenger_capacity',
        'cargo_payload_kg',
        'maximum_takeoff_weight_kg',
        'maximum_range_km',
        'cruising_speed_kmh',
        'engine_count',
        'engine_type',
        'fuel_type',

        'ownership_type',
        'acquisition_date',
        'home_base',

        'status',

        'image_path',
        'remarks',
    ];

    protected $appends = [
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'year_manufactured' => 'integer',
            'passenger_capacity' => 'integer',
            'cargo_payload_kg' => 'decimal:2',
            'maximum_takeoff_weight_kg' => 'decimal:2',
            'maximum_range_km' => 'integer',
            'cruising_speed_kmh' => 'integer',
            'engine_count' => 'integer',
            'acquisition_date' => 'date',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE URL
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image_path) {
            return null;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('aircraft_category', $category);
    }

  public function documents(): HasMany
{
    return $this->hasMany(AircraftDocuments::class, 'aircraft_id');
}

}
