<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CharterRequest extends Model
{
    //
    protected $fillable = [
        'request_reference',
        'charter_type',
        'trip_type',
        'departure_location',
        'destination_location',
        'departure_date',
        'return_date',
        'passenger_count',
        'cargo_description',
        'cargo_weight_kg',
        'cargo_dimensions',
        'cargo_package_count',
        'preferred_aircraft',
        'full_name',
        'company',
        'email',
        'phone',
        'notes',
        'status',
        'quotation_amount',
        'quotation_currency',
        'quotation_valid_until',
        'quotation_notes',
        'quoted_at',
        'user_id',
        'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'quotation_valid_until' => 'date',
            'quoted_at' => 'datetime',
            'quotation_amount' => 'decimal:2',
            'cargo_weight_kg' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class
        );
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(
            \App\Models\User::class,
            'processed_by'
        );
    }
}
