<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NewsArticle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class NewsArticlesController extends Controller
{

    /*
|--------------------------------------------------------------------------
| NEWS INDEX
|--------------------------------------------------------------------------
*/
public function newsIndex(Request $request)
{
    $validated = $request->validate([
        'search' => ['nullable', 'string', 'max:255'],
        'category' => ['nullable', 'string', 'max:100'],
        'status' => [
            'nullable',
            Rule::in(['published', 'draft', 'archived']),
        ],
        'page' => ['nullable', 'integer', 'min:1'],
    ]);

    $query = NewsArticle::query()->latestNews();

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if (!empty($validated['search'])) {
        $search = trim($validated['search']);

        $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('category', 'LIKE', "%{$search}%")
                ->orWhere('excerpt', 'LIKE', "%{$search}%");
        });
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY FILTER
    |--------------------------------------------------------------------------
    */

    if (!empty($validated['category'])) {
        $query->where('category', $validated['category']);
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS FILTER
    |--------------------------------------------------------------------------
    */

    if (!empty($validated['status'])) {
        $query->where('status', $validated['status']);
    }

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $news = $query->paginate(10)->withQueryString();

    /*
    |--------------------------------------------------------------------------
    | STATISTICS
    |--------------------------------------------------------------------------
    */

    $statistics = [
        'total' => NewsArticle::count(),

        'published' => NewsArticle::where('status', 'published')->count(),

        'drafts' => NewsArticle::where('status', 'draft')->count(),

        'archived' => NewsArticle::where('status', 'archived')->count(),
    ];

    return Inertia::render(
        'MyTroy-Aviation/SocialMedia/News/Index',
        [
            'news' => $news,

            'statistics' => $statistics,

            'filters' => [
                'search' => $validated['search'] ?? '',
                'category' => $validated['category'] ?? '',
                'status' => $validated['status'] ?? '',
            ],
        ]
    );
}

// public function newsIndex(Request $request)
// {
//     $query = NewsArticle::query()
//         ->latestNews();

//     // Search
//     if ($request->filled('search')) {
//         $search = $request->search;

//         $query->where(function ($q) use ($search) {
//             $q->where('title', 'like', "%{$search}%")
//                 ->orWhere('category', 'like', "%{$search}%")
//                 ->orWhere('excerpt', 'like', "%{$search}%");
//         });
//     }

//     // Category filter
//     if ($request->filled('category')) {
//         $query->where('category', $request->category);
//     }

//     // Status filter
//     if ($request->filled('status')) {
//         $query->where('status', $request->status);
//     }

//     $news = $query->paginate(10)
//         ->withQueryString();

//     return Inertia::render('MyTroy-Aviation/SocialMedia/News/Index', [
//         'news' => $news,

//         'statistics' => [
//             'total' => NewsArticle::count(),

//             'published' => NewsArticle::where('status', 'published')
//                 ->count(),

//             'drafts' => NewsArticle::where('status', 'draft')
//                 ->count(),

//             'archived' => NewsArticle::where('status', 'archived')
//                 ->count(),
//         ],

//         'filters' => [
//             'search' => $request->search,
//             'category' => $request->category,
//             'status' => $request->status,
//         ],
//     ]);
// }



    /*
    |--------------------------------------------------------------------------
    | STORE NEWS
    |--------------------------------------------------------------------------
    */

    public function storeNews(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news_articles,slug'],
            'category' => ['required', 'string', 'max:100'],
            'label' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Generate slug
        $slug = $validated['slug'] ?? Str::slug($validated['title']);

        // Ensure slug is unique
        if (!isset($validated['slug'])) {
            $originalSlug = $slug;
            $counter = 1;

            while (NewsArticle::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
        }

        // Upload image
        $imagePath = null;
        $originalImageName = null;

        if ($request->hasFile('featured_image')) {
            $image = $request->file('featured_image');

            $imagePath = $image->store('news', 'public');
            $originalImageName = $image->getClientOriginalName();
        }

        // Published date
        $publishedAt = $validated['published_at'] ?? null;

        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $article = NewsArticle::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'label' => $validated['label'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'] ?? null,
            'featured_image' => $imagePath,
            'image_original_name' => $originalImageName,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
            'sort_order' => $validated['sort_order'] ?? 0,
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'News article created successfully.',
            'article' => $article,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT NEWS
    |--------------------------------------------------------------------------
    */

    public function editNews($id)
    {
        $article = NewsArticle::findOrFail($id);

        return response()->json([
            'success' => true,
            'article' => $article,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE NEWS
    |--------------------------------------------------------------------------
    */

    public function updateNews(Request $request, $id)
    {
        $article = NewsArticle::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('news_articles', 'slug')->ignore($article->id),
            ],
            'category' => ['required', 'string', 'max:100'],
            'label' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['nullable', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Slug
        $slug = $validated['slug'] ?? Str::slug($validated['title']);

        if (!isset($validated['slug'])) {
            $originalSlug = $slug;
            $counter = 1;

            while (
                NewsArticle::where('slug', $slug)
                    ->where('id', '!=', $article->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }
        }

        // Image upload
        if ($request->hasFile('featured_image')) {
            // Delete previous image
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }

            $image = $request->file('featured_image');

            $article->featured_image = $image->store('news', 'public');
            $article->image_original_name = $image->getClientOriginalName();
        }

        $publishedAt = $validated['published_at'] ?? $article->published_at;

        // Set publication date when publishing for the first time
        if (
            $validated['status'] === 'published' &&
            !$publishedAt
        ) {
            $publishedAt = now();
        }

        $article->fill([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'label' => $validated['label'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'] ?? null,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        $article->save();

        return response()->json([
            'success' => true,
            'message' => 'News article updated successfully.',
            'article' => $article->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW NEWS
    |--------------------------------------------------------------------------
    */

 /*
|--------------------------------------------------------------------------
| SHOW NEWS - ADMIN
|--------------------------------------------------------------------------
*/

public function showNews($id)
{
    $article = NewsArticle::with('author')
        ->findOrFail($id);

    return response()->json([
        'success' => true,
        'article' => $article,
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | DELETE NEWS
    |--------------------------------------------------------------------------
    */

    public function deleteNews($id)
    {
        $article = NewsArticle::findOrFail($id);

        // Delete image
        if ($article->featured_image) {
            Storage::disk('public')->delete($article->featured_image);
        }

        $article->delete();

        return response()->json([
            'success' => true,
            'message' => 'News article deleted successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE NEWS STATUS
    |--------------------------------------------------------------------------
    */

    public function toggleNewsStatus(Request $request, $id)
    {
        $article = NewsArticle::findOrFail($id);

        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['draft', 'published', 'archived'])],
        ]);

        // If a status is supplied, use it.
        // Otherwise toggle between published and draft.
        $newStatus = $validated['status'] ?? (
            $article->status === 'published'
                ? 'draft'
                : 'published'
        );

        $article->status = $newStatus;

        // Automatically set published date when published
        if ($newStatus === 'published' && !$article->published_at) {
            $article->published_at = now();
        }

        $article->save();

        return response()->json([
            'success' => true,
            'message' => "News article status changed to {$newStatus}.",
            'article' => $article->fresh(),
        ]);
    }

    public function showNewsBySlug($slug)
{
    // Retrieve the requested published article
    $article = NewsArticle::published()
        ->where('slug', $slug)
        ->firstOrFail();

    // Retrieve up to 3 related published articles
    $relatedNews = NewsArticle::published()
        ->where('id', '!=', $article->id)
        ->when($article->category, function ($query) use ($article) {
            $query->where('category', $article->category);
        })
        ->latestNews()
        ->limit(3)
        ->get([
            'id',
            'title',
            'slug',
            'category',
            'label',
            'excerpt',
            'featured_image',
            'published_at',
            'created_at',
        ]);

    return Inertia::render('Site/NewsShow', [
        'article' => $article,
        'relatedNews' => $relatedNews,
    ]);
}

// public function showNewsBySlug($slug)
// {
//     $article = NewsArticle::published()
//         ->where('slug', $slug)
//         ->firstOrFail();

//     return Inertia::render(
//         'MyTroy-Aviation/SocialMedia/News/Show',
//         [
//             'article' => $article,
//         ]
//     );
// }

/*
|--------------------------------------------------------------------------
| PUBLIC NEWS API
|--------------------------------------------------------------------------
*/

public function publicNewsIndex(Request $request)
{
    $news = NewsArticle::query()
        ->published()
        ->latestNews()
        ->select([
            'id',
            'title',
            'slug',
            'category',
            'label',
            'excerpt',
            'featured_image',
            'published_at',
            'created_at',
        ])
        ->limit(12)
        ->get();

    return response()->json([
        'success' => true,
        'message' => 'Published news retrieved successfully.',
        'data' => $news,
    ]);
}

    


}
