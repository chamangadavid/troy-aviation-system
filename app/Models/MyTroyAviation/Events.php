<?php

namespace App\Models\MyTroyAviation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;

class Events extends Model
{
    //
     use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'content',
        'featured_image',
        'image_original_name',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'venue',
        'registration_url',
        'action_label',
        'status',
        'featured',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'featured' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'image_url',
        'event_status',
        'date_label',
        'time_label',
    ];

    /*
    |--------------------------------------------------------------------------
    | IMAGE URL
    |--------------------------------------------------------------------------
    */

    public function getImageUrlAttribute()
    {
        if (!$this->featured_image) {
            return null;
        }

        return '/storage/' . ltrim($this->featured_image, '/');
    }


    /*
    |--------------------------------------------------------------------------
    | EVENT STATUS
    |--------------------------------------------------------------------------
    | Calculated automatically from the event dates.
    |--------------------------------------------------------------------------
    */

    public function getEventStatusAttribute()
    {
        $today = now()->startOfDay();

        $start = $this->start_date
            ? $this->start_date->copy()->startOfDay()
            : null;

        $end = $this->end_date
            ? $this->end_date->copy()->startOfDay()
            : null;

        if (!$start || !$end) {
            return 'upcoming';
        }

        if ($today->lt($start)) {
            return 'upcoming';
        }

        if ($today->gt($end)) {
            return 'past';
        }

        return 'ongoing';
    }

    /*
    |--------------------------------------------------------------------------
    | DATE LABEL
    |--------------------------------------------------------------------------
    */

    public function getDateLabelAttribute()
    {
        if (!$this->start_date || !$this->end_date) {
            return null;
        }

        $start = $this->start_date;
        $end = $this->end_date;

        if ($start->isSameDay($end)) {
            return $start->format('j F Y');
        }

        if ($start->isSameMonth($end)) {
            return $start->format('j') . ' – ' . $end->format('j F Y');
        }

        if ($start->isSameYear($end)) {
            return $start->format('j F') . ' – ' . $end->format('j F Y');
        }

        return $start->format('j F Y') . ' – ' . $end->format('j F Y');
    }

    /*
    |--------------------------------------------------------------------------
    | TIME LABEL
    |--------------------------------------------------------------------------
    */

    public function getTimeLabelAttribute()
    {
        if (!$this->start_time && !$this->end_time) {
            return null;
        }

        $start = $this->start_time
            ? \Carbon\Carbon::parse($this->start_time)->format('h:i A')
            : null;

        $end = $this->end_time
            ? \Carbon\Carbon::parse($this->end_time)->format('h:i A')
            : null;

        if ($start && $end) {
            return $start . ' – ' . $end;
        }

        return $start ?: $end;
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeLatestEvents($query)
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('start_date');
    }

    /*
    |--------------------------------------------------------------------------
    | SLUG GENERATION
    |--------------------------------------------------------------------------
    */

    public static function generateUniqueSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            static::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }




}
