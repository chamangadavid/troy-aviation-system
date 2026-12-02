<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class NewsArticle extends Model
{
    use HasFactory;

    protected $table = 'news_articles';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'label',
        'excerpt',
        'content',
        'featured_image',
        'image_original_name',
        'status',
        'published_at',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected $appends = [
        'image_url',
    ];

    
    public function getImageUrlAttribute()
{
    if (!$this->featured_image) {
        return null;
    }

    return asset('storage/' . ltrim($this->featured_image, '/'));
}

    // public function getImageUrlAttribute()
    // {
    //     return $this->featured_image
    //         ? Storage::disk('public')->url($this->featured_image)
    //         : null;
    // }

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Published Scope
    |--------------------------------------------------------------------------
    */

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    /*
    |--------------------------------------------------------------------------
    | Latest News Scope
    |--------------------------------------------------------------------------
    */

    public function scopeLatestNews($query)
    {
        return $query->orderByDesc('published_at')
            ->orderByDesc('created_at');
    }

    
}
