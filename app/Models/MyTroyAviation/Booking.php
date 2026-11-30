<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Booking extends Model
{
    //
    protected $table = 'bookings';

    protected $fillable = [
        'booking_reference',
        'service_type',
        'flight_scope',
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
        'user_id',

        // Quotation
        'quotation_amount',
        'quotation_currency',
        'quotation_valid_until',
        'quotation_notes',
        'quoted_at',
        'processed_by',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'cargo_weight_kg' => 'decimal:2',
            'quotation_valid_until' => 'date',
            'quotation_amount' => 'decimal:2',
            'quoted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
