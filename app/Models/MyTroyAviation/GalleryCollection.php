<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GalleryCollection extends Model
{
    //
     protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(
            GalleryImage::class,
            'gallery_collection_id'
        )->orderBy('sort_order');
    }
}
