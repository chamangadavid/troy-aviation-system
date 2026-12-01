<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class AircraftDocuments extends Model
{
    
    protected $table = 'aircraft_documents';

    protected $fillable = [
        'aircraft_id',
        'title',
        'document_type',
        'document_number',
        'issuing_authority',
        'issue_date',
        'expiry_date',
        'file_path',
        'original_file_name',
        'mime_type',
        'file_size',
        'description',
        'uploaded_by',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'file_size' => 'integer',
    ];

    public function aircraft(): BelongsTo
    {
        return $this->belongsTo(Aircrafts::class, 'aircraft_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Determine whether the document has expired.
     */
    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date
            ? $this->expiry_date->isPast()
            : false;
    }

    /**
     * Determine whether the document is approaching expiry.
     */
    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expiry_date
            && !$this->is_expired
            && $this->expiry_date->lte(now()->addDays(30));
    }
}
