<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryImage extends Model
{
    //
    protected $fillable = [
        'gallery_collection_id',
        'title',
        'description',
        'image_path',
        'original_name',
        'mime_type',
        'file_size',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
    ];

    public function collection(): BelongsTo
    {
        return $this->belongsTo(
            GalleryCollection::class,
            'gallery_collection_id'
        );
    }
}
