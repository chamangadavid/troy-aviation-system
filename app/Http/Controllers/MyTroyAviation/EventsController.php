<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\MyTroyAviation\Events;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;



class EventsController extends Controller
{
    
//    public function eventIndex(Request $request)
//     {
        
//         return Inertia::render('MyTroy-Aviation/SocialMedia/Events/Index', [


//         ]);
//     }

    /*
|--------------------------------------------------------------------------
| EVENTS INDEX
|--------------------------------------------------------------------------
*/

public function eventIndex(Request $request)
{
    $query = Events::query()
        ->with('author')
        ->latestEvents();

    // Search
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%")
                ->orWhere('venue', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // Category filter
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // Status filter
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $events = $query->paginate(10)->withQueryString();

    return Inertia::render(
        'MyTroy-Aviation/SocialMedia/Events/Index',
        [
            'events' => $events,

            'statistics' => [
                'total' => Events::count(),

                'published' => Events::where(
                    'status',
                    'published'
                )->count(),

                'drafts' => Events::where(
                    'status',
                    'draft'
                )->count(),

                'archived' => Events::where(
                    'status',
                    'archived'
                )->count(),

                'featured' => Events::where(
                    'featured',
                    true
                )->count(),
            ],

            'filters' => [
                'search' => $request->search,
                'category' => $request->category,
                'status' => $request->status,
            ],
        ]
    );
}

/*
|--------------------------------------------------------------------------
| STORE EVENT
|--------------------------------------------------------------------------
*/

public function storeEvent(Request $request)
{
    // Normalize time values to H:i before validation
    $request->merge([
        'start_time' => $request->filled('start_time')
            ? substr($request->input('start_time'), 0, 5)
            : null,

        'end_time' => $request->filled('end_time')
            ? substr($request->input('end_time'), 0, 5)
            : null,
    ]);
    
    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],

        'slug' => [
            'nullable',
            'string',
            'max:255',
            'unique:events,slug',
        ],

        'category' => ['required', 'string', 'max:100'],

        'description' => ['required', 'string', 'max:2000'],

        'content' => ['nullable', 'string'],

        'featured_image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],

        'start_date' => ['required', 'date'],

        'end_date' => [
            'required',
            'date',
            'after_or_equal:start_date',
        ],

        'start_time' => ['nullable', 'date_format:H:i'],

        'end_time' => ['nullable', 'date_format:H:i'],

        'venue' => ['required', 'string', 'max:255'],

        'registration_url' => [
            'nullable',
            'url',
            'max:2048',
        ],

        'action_label' => [
            'nullable',
            'string',
            'max:100',
        ],

        'status' => [
            'required',
            Rule::in(['draft', 'published', 'archived']),
        ],

        'featured' => ['nullable', 'boolean'],

        'sort_order' => ['nullable', 'integer', 'min:0'],
    ]);

    $imagePath = null;
    $originalName = null;

    if ($request->hasFile('featured_image')) {
        $image = $request->file('featured_image');

        $imagePath = $image->store('events', 'public');

        $originalName = $image->getClientOriginalName();
    }

    try {
        $slug = $validated['slug'] ?? Str::slug($validated['title']);

        // Ensure generated slug is unique.
        $baseSlug = $slug;
        $counter = 1;

        while (Events::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $event = Events::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,

            'featured_image' => $imagePath,
            'image_original_name' => $originalName,

            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,

            'venue' => $validated['venue'],
            'registration_url' => $validated['registration_url'] ?? null,
            'action_label' => $validated['action_label'] ?? 'Register Now',

            'status' => $validated['status'],
            'featured' => $validated['featured'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,

            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully.',
            'event' => $event->load('author'),
        ], 201);

    } catch (\Throwable $e) {

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Unable to create event.',
        ], 500);
    }
}


/*
|--------------------------------------------------------------------------
| SHOW EVENT
|--------------------------------------------------------------------------
*/

public function showEvent($id)
{
    $event = Events::with('author')->findOrFail($id);

    return response()->json([
        'success' => true,
        'event' => $event,
    ]);
}


/*
|--------------------------------------------------------------------------
| EDIT EVENT
|--------------------------------------------------------------------------
*/

public function editEvent($id)
{
    $event = Events::findOrFail($id);

    return response()->json([
        'success' => true,
        'event' => $event,
    ]);
}


/*
|--------------------------------------------------------------------------
| UPDATE EVENT
|--------------------------------------------------------------------------
*/

public function updateEvent(Request $request, $id)
{
    $event = Events::findOrFail($id);

      // Normalize time values to H:i before validation
    $request->merge([
        'start_time' => $request->filled('start_time')
            ? substr($request->input('start_time'), 0, 5)
            : null,

        'end_time' => $request->filled('end_time')
            ? substr($request->input('end_time'), 0, 5)
            : null,
    ]);

    $validated = $request->validate([
        'title' => ['required', 'string', 'max:255'],

        'slug' => [
            'nullable',
            'string',
            'max:255',
            Rule::unique('events', 'slug')->ignore($event->id),
        ],

        'category' => ['required', 'string', 'max:100'],

        'description' => ['required', 'string', 'max:2000'],

        'content' => ['nullable', 'string'],

        'featured_image' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],

        'start_date' => ['required', 'date'],

        'end_date' => [
            'required',
            'date',
            'after_or_equal:start_date',
        ],

        'start_time' => ['nullable', 'date_format:H:i'],

        'end_time' => ['nullable', 'date_format:H:i'],

        'venue' => ['required', 'string', 'max:255'],

        'registration_url' => [
            'nullable',
            'url',
            'max:2048',
        ],

        'action_label' => [
            'nullable',
            'string',
            'max:100',
        ],

        'status' => [
            'required',
            Rule::in(['draft', 'published', 'archived']),
        ],

        'featured' => ['nullable', 'boolean'],

        'sort_order' => ['nullable', 'integer', 'min:0'],
    ]);

    $newImagePath = null;

    try {
        $slug = $validated['slug']
            ?? Str::slug($validated['title']);

        // Avoid duplicate generated slugs.
        $baseSlug = $slug;
        $counter = 1;

        while (
            Events::where('slug', $slug)
                ->where('id', '!=', $event->id)
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $data = [
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'content' => $validated['content'] ?? null,

            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,

            'venue' => $validated['venue'],
            'registration_url' => $validated['registration_url'] ?? null,
            'action_label' => $validated['action_label'] ?? 'Register Now',

            'status' => $validated['status'],
            'featured' => $validated['featured'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ];

        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');

            $newImagePath = $image->store('events', 'public');

            $data['featured_image'] = $newImagePath;
            $data['image_original_name'] = $image->getClientOriginalName();
        }

        $oldImagePath = $event->featured_image;

        DB::transaction(function () use ($event, $data) {
            $event->update($data);
        });

        // Delete old image only after the database update succeeds.
        if ($newImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully.',
            'event' => $event->fresh(),
        ]);

    } catch (\Throwable $e) {

        if ($newImagePath) {
            Storage::disk('public')->delete($newImagePath);
        }

        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Unable to update event.',
        ], 500);
    }
}

/*
|--------------------------------------------------------------------------
| DELETE EVENT
|--------------------------------------------------------------------------
*/

public function deleteEvent($id)
{
    $event = Events::findOrFail($id);

    $imagePath = $event->featured_image;

    try {
        $event->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully.',
        ]);

    } catch (\Throwable $e) {

        report($e);

        return response()->json([
            'success' => false,
            'message' => 'Unable to delete event.',
        ], 500);
    }
}


/*
|--------------------------------------------------------------------------
| TOGGLE EVENT STATUS
|--------------------------------------------------------------------------
*/

public function toggleEventStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => [
            'required',
            Rule::in(['draft', 'published', 'archived']),
        ],
    ]);

    $event = Events::findOrFail($id);

    $event->update([
        'status' => $validated['status'],
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Event status updated successfully.',
        'event' => $event->fresh(),
    ]);
}


/*
|--------------------------------------------------------------------------
| PUBLIC EVENTS API
|--------------------------------------------------------------------------
*/

public function publicEventsIndex(Request $request)
{
    $events = Events::published()
        ->with('author')
        ->orderByDesc('featured')
        ->orderBy('sort_order')
        ->orderBy('start_date')
        ->get();

    return response()->json([
        'success' => true,
        'events' => $events,
    ]);
}


/**
 * Display a single published event.
 */
public function publicEventDetails(string $slug)
{
    $event = Events::published()
        ->where('slug', $slug)
        ->firstOrFail();

    return Inertia::render('Site/EventDetails', [
        'event' => $event,
    ]);
}


}
