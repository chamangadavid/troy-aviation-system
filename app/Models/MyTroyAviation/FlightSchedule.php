<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class FlightSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_code',
        'schedule_type',
        'flight_number',
        'aircraft_type',

        'departure_airport',
        'departure_airport_code',
        'destination_airport',
        'destination_airport_code',

        'departure_time',
        'arrival_time',
        'arrival_day_offset',
        'timezone',

        'days_of_week',
        'effective_from',
        'effective_until',
        'flight_date',

        'flight_duration_minutes',
        'total_seats',
        'description',

        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'days_of_week' => 'array',
            'effective_from' => 'date',
            'effective_until' => 'date',
            'flight_date' => 'date',

            'arrival_day_offset' => 'integer',
            'flight_duration_minutes' => 'integer',
            'total_seats' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'updated_by'
        );
    }

}
