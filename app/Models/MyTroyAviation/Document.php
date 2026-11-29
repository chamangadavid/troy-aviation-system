<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Document extends Model
{
    
    protected $table = 'documents';

    protected $fillable = [
        'document_folder_id',
        'name',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'uploaded_by',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(
            DocumentFolder::class,
            'document_folder_id'
        );
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
