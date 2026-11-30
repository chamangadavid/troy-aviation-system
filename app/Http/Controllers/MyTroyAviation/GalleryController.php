<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\MyTroyAviation\GalleryCollection;
use App\Models\MyTroyAviation\GalleryImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;


class GalleryController extends Controller
{

    public function galleryIndex(Request $request)
    {
        $query = GalleryCollection::query()
            ->withCount('images')
            ->with([
                'images' => function ($query) {
                    $query->orderBy('sort_order');
                },
            ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $collections = $query
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12)
            ->withQueryString();

            $collections->getCollection()->transform(function ($collection) {
            $collection->cover_url = $this->galleryImageUrl(
                $collection->cover_image
            );

            $collection->images->transform(function ($image) {

                $image->image_url = $this->galleryImageUrl(
                    $image->image_path
                );

                return $image;
            });

            return $collection;
        });

        return Inertia::render('MyTroy-Aviation/Gallery/Index', [
            'collections' => $collections,

            'statistics' => [
                'total' => GalleryCollection::count(),

                'is_published' => GalleryCollection::where(
                    'is_published',
                    true
                )->count(),

                'draft' => GalleryCollection::where(
                    'is_published',
                    false
                )->count(),

                'photographs' => GalleryImage::count(),
            ],

            'filters' => [
                'search' => $request->search ?? '',
            ],
        ]);
    }

    public function storeCollection(Request $request)
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'is_published' => [
                'required',
                'boolean',
            ],

            'images' => [
                'required',
                'array',
                'min:1',
                'max:30',
            ],

            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        $storedFiles = [];

        try {
            DB::transaction(function () use (
                $validated,
                &$storedFiles
            ) {
                // Generate a unique slug.
                $baseSlug = Str::slug($validated['title']);
                $baseSlug = $baseSlug ?: 'gallery';

                $slug = $baseSlug;
                $counter = 1;

                while (GalleryCollection::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                // Create the gallery collection.
                $collection = GalleryCollection::create([
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                    'is_published' => $validated['is_published'],
                    'sort_order' => (GalleryCollection::max('sort_order') ?? 0) + 1,
                ]);

                // Store uploaded photographs.
                foreach ($validated['images'] as $index => $file) {

                    $path = $file->store(
                        'gallery/' . $collection->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Unable to store gallery photograph.'
                        );
                    }

                    $storedFiles[] = $path;

                    $collection->images()->create([
                        'title' => pathinfo(
                            $file->getClientOriginalName(),
                            PATHINFO_FILENAME
                        ),

                        'description' => null,
                        'image_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'sort_order' => $index,
                        'is_published' => true,
                    ]);

                    // Use the first uploaded photograph as the cover.
                    if ($index === 0) {
                        $collection->update([
                            'cover_image' => $path,
                        ]);
                    }
                }
            });

            // Return an Inertia-compatible redirect.
            return redirect()
                ->back()
                ->with(
                    'success',
                    'Gallery collection and photographs saved successfully.'
                );

        } catch (Throwable $e) {

            // Remove uploaded files if the database operation fails.
            if (!empty($storedFiles)) {
                Storage::disk('public')->delete($storedFiles);
            }

            report($e);

            return redirect()
                ->back()
                ->withErrors([
                    'images' => 'Unable to save the gallery collection and photographs. Please try again.',
                ]);
        }
    }

    public function uploadImages(Request $request, $id): JsonResponse
    {
        $collection = GalleryCollection::findOrFail($id);

        $validated = $request->validate([
            'images' => [
                'required',
                'array',
                'min:1',
                'max:30',
            ],

            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'titles' => [
                'nullable',
                'array',
            ],

            'titles.*' => [
                'nullable',
                'string',
                'max:255',
            ],

            'descriptions' => [
                'nullable',
                'array',
            ],

            'descriptions.*' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $storedFiles = [];

        try {
            $images = DB::transaction(function () use (
                $collection,
                $validated,
                &$storedFiles
            ) {
                $createdImages = [];

                $currentCount = $collection->images()->count();

                foreach ($validated['images'] as $index => $file) {

                    $path = $file->store(
                        'gallery/' . $collection->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Unable to store uploaded image.'
                        );
                    }

                    $storedFiles[] = $path;

                    $image = $collection->images()->create([
                        'title' => !empty($validated['titles'][$index])
                            ? $validated['titles'][$index]
                            : pathinfo(
                                $file->getClientOriginalName(),
                                PATHINFO_FILENAME
                            ),

                        'description' =>
                            $validated['descriptions'][$index] ?? null,

                        'image_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'sort_order' => $currentCount + $index,
                        'is_published' => true,
                    ]);

                    $createdImages[] = $image;
                }

                // Set a cover if the collection does not already have one.
                if (
                    !$collection->cover_image &&
                    count($createdImages) > 0
                ) {
                    $collection->update([
                        'cover_image' => $createdImages[0]->image_path,
                    ]);
                }

                return $createdImages;
            });

            return response()->json([
                'success' => true,
                'message' => count($images) .
                    ' image(s) uploaded successfully.',
                'images' => $images,
            ], 201);

        } catch (Throwable $e) {

            if (!empty($storedFiles)) {
                Storage::disk('public')->delete($storedFiles);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to upload gallery images.',
            ], 500);
        }
    }

    public function deleteImage($id): JsonResponse
    {
        $image = GalleryImage::with('collection')->findOrFail($id);

        try {
            $collection = $image->collection;

            if (!$collection) {
                return response()->json([
                    'success' => false,
                    'message' => 'The gallery collection for this image was not found.',
                ], 404);
            }

            $imagePath = $image->image_path;

            DB::transaction(function () use ($image, $collection) {

                $wasCover = $collection->cover_image === $image->image_path;

                $image->delete();

                if ($wasCover) {

                    $nextImage = $collection->images()
                        ->where('is_published', true)
                        ->orderBy('sort_order')
                        ->first();

                    $collection->update([
                        'cover_image' => $nextImage?->image_path,
                    ]);
                }
            });

            // Delete the physical file after the database transaction succeeds.
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            return response()->json([
                'success' => true,
                'message' => 'Gallery image deleted successfully.',
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete gallery image.',
            ], 500);
        }
    }

    public function deleteCollection($id): JsonResponse
    {
        $collection = GalleryCollection::with('images')
            ->findOrFail($id);

        try {
            // Collect all image paths, including the cover path.
            $paths = $collection->images
                ->pluck('image_path')
                ->push($collection->cover_image)
                ->filter()
                ->unique()
                ->values()
                ->all();

            DB::transaction(function () use ($collection) {
                $collection->delete();
            });

            // Delete physical files after successful database deletion.
            if (!empty($paths)) {
                Storage::disk('public')->delete($paths);
            }

            return response()->json([
                'success' => true,
                'message' => 'Gallery collection deleted successfully.',
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete gallery collection.',
            ], 500);
        }
    }

    public function editCollection($id)
    {
        $collection = GalleryCollection::with([
            'images' => function ($query) {
                $query->orderBy('sort_order')
                    ->orderBy('id');
            }
        ])
        ->withCount('images')
        ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | COLLECTION COVER IMAGE
        |--------------------------------------------------------------------------
        */

        $coverPath = $collection->cover_image
            ?? $collection->cover_image_path
            ?? null;

        $collection->cover_url = $this->galleryImageUrl($coverPath);

        /*
        |--------------------------------------------------------------------------
        | EXISTING PHOTOGRAPHS
        |--------------------------------------------------------------------------
        */

        $collection->images->transform(function ($image) {

            // Generate the correct URL using the existing helper.
            $image->image_url = $this->galleryImageUrl(
                $image->image_path ?? $image->path ?? null
            );

            return $image;
        });

        /*
        |--------------------------------------------------------------------------
        | RETURN EDIT PAGE
        |--------------------------------------------------------------------------
        */

        return Inertia::render(
            'MyTroy-Aviation/Gallery/Edit',
            [
                'collection' => $collection,
            ]
        );
    }

    public function updateCollection(Request $request, $id)
    {
        $collection = GalleryCollection::with('images')
            ->findOrFail($id);

        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'is_published' => [
                'required',
                'boolean',
            ],

            'images' => [
                'nullable',
                'array',
                'max:30',
            ],

            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'remove_image_ids' => [
                'nullable',
                'array',
            ],

            'remove_image_ids.*' => [
                'integer',
                'distinct',
            ],
        ]);

        $storedFiles = [];
        $deletedFiles = [];

        try {

            $removeIds = $validated['remove_image_ids'] ?? [];
            $newImages = $validated['images'] ?? [];

            // Only allow deleting photographs belonging to this collection.
            $imagesToDelete = $collection->images()
                ->whereIn('id', $removeIds)
                ->get();

            if ($imagesToDelete->count() !== count($removeIds)) {
                return back()->withErrors([
                    'remove_image_ids' => 'One or more selected photographs are invalid.',
                ]);
            }

            // Ensure that at least one photograph remains.
            $remainingCount = $collection->images()->count()
                - $imagesToDelete->count()
                + count($newImages);

            if ($remainingCount < 1) {
                return back()->withErrors([
                    'images' => 'A gallery collection must contain at least one photograph.',
                ]);
            }

            if ($remainingCount > 30) {
                return back()->withErrors([
                    'images' => 'A collection cannot contain more than 30 photographs.',
                ]);
            }

            DB::transaction(function () use (
                $collection,
                $validated,
                $imagesToDelete,
                $newImages,
                &$storedFiles,
                &$deletedFiles
            ) {

                /*
                |--------------------------------------------------------------------------
                | UPDATE COLLECTION INFORMATION
                |--------------------------------------------------------------------------
                */

                $collection->update([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'is_published' => $validated['is_published'],
                ]);

                /*
                |--------------------------------------------------------------------------
                | REMOVE SELECTED PHOTOGRAPHS
                |--------------------------------------------------------------------------
                */

                $oldCover = $collection->cover_image;

                foreach ($imagesToDelete as $image) {

                    if ($image->image_path) {
                        $deletedFiles[] = $image->image_path;
                    }

                    $image->delete();
                }

                /*
                |--------------------------------------------------------------------------
                | UPLOAD NEW PHOTOGRAPHS
                |--------------------------------------------------------------------------
                */

                $currentCount = $collection->images()->count();

                foreach ($newImages as $index => $file) {

                    $path = $file->store(
                        'gallery/' . $collection->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Unable to store uploaded photograph.'
                        );
                    }

                    $storedFiles[] = $path;

                    $collection->images()->create([
                        'title' => pathinfo(
                            $file->getClientOriginalName(),
                            PATHINFO_FILENAME
                        ),

                        'description' => null,
                        'image_path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                        'sort_order' => $currentCount + $index,
                        'is_published' => true,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | UPDATE COVER PHOTOGRAPH
                |--------------------------------------------------------------------------
                */

                $coverStillExists = $oldCover
                    && $collection->images()
                        ->where('image_path', $oldCover)
                        ->exists();

                if (!$coverStillExists) {

                    $newCover = $collection->images()
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->value('image_path');

                    $collection->update([
                        'cover_image' => $newCover,
                    ]);
                }
            });

            /*
            |--------------------------------------------------------------------------
            | DELETE REMOVED FILES AFTER DATABASE SUCCESS
            |--------------------------------------------------------------------------
            */

            if (!empty($deletedFiles)) {
                Storage::disk('public')->delete($deletedFiles);
            }

            return redirect()
                ->route('troy.gallery.edit', $collection->id)
                ->with(
                    'success',
                    'Gallery collection updated successfully.'
                );

        } catch (Throwable $e) {

            // Remove newly uploaded files if the update fails.
            if (!empty($storedFiles)) {
                Storage::disk('public')->delete($storedFiles);
            }

            report($e);

            return back()->withErrors([
                'update' => 'Unable to update the gallery collection. Please try again.',
            ]);
        }
    }

    public function viewCollection($id)
    {
        $collection = GalleryCollection::query()
            ->with([
                'images' => function ($query) {
                    $query->orderBy('sort_order')
                        ->orderBy('created_at');
                }
            ])
            ->withCount('images')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | COLLECTION COVER IMAGE
        |--------------------------------------------------------------------------
        */

        $coverPath = $collection->cover_image
            ?? $collection->cover_image_path
            ?? null;

        $collection->cover_url = null;

        if ($coverPath) {
            $collection->cover_url = filter_var(
                $coverPath,
                FILTER_VALIDATE_URL
            )
                ? $coverPath
                : Storage::disk('public')->url(
                    ltrim($coverPath, '/')
                );
        }

        /*
        |--------------------------------------------------------------------------
        | COLLECTION PHOTOGRAPHS
        |--------------------------------------------------------------------------
        */

    $collection->cover_url = $this->galleryImageUrl($collection->cover_image);
        $collection->images->transform(function ($image) {
            $image->image_url = $this->galleryImageUrl(
                $image->image_path
            );

            return $image;
        });

        /*
        |--------------------------------------------------------------------------
        | RETURN COLLECTION VIEW
        |--------------------------------------------------------------------------
        */

        return Inertia::render(
            'MyTroy-Aviation/Gallery/View',
            [
                'collection' => $collection,
            ]
        );
    }

    private function galleryImageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }

    /*
|--------------------------------------------------------------------------
| PUBLIC GALLERY API
|--------------------------------------------------------------------------
*/

public function publicGallery()
{
    $collections = GalleryCollection::with([
        'images' => function ($query) {
            $query->orderBy('sort_order')
                  ->orderBy('id');
        }
    ])
    ->withCount('images')
    ->latest()
    ->get();

    $collections->transform(function ($collection) {

        $coverPath = $collection->cover_image
            ?? $collection->cover_image_path
            ?? null;

        $collection->cover_url = $this->galleryImageUrl($coverPath);

        $collection->images->transform(function ($image) {

            $imagePath = $image->image_path
                ?? $image->path
                ?? null;

            $image->image_url = $this->galleryImageUrl($imagePath);

            return $image;
        });

        return $collection;
    });

    return response()->json([
        'success' => true,
        'collections' => $collections,
    ]);
}

public function publicWelcomeGallery()
{
    $collections = GalleryCollection::with([
        'images' => function ($query) {
            $query->orderBy('sort_order')
                  ->orderBy('id');
        }
    ])
    ->withCount('images')
    ->whereHas('images')
    ->latest()
    ->get();

    $collections->transform(function ($collection) {

        $coverPath = $collection->cover_image
            ?? $collection->cover_image_path
            ?? null;

        $collection->cover_url = $this->galleryImageUrl($coverPath);

        $collection->images->transform(function ($image) {

            $imagePath = $image->image_path
                ?? $image->path
                ?? null;

            $image->image_url = $this->galleryImageUrl($imagePath);

            return $image;
        });

        return $collection;
    });

    return response()->json([
        'success' => true,
        'collections' => $collections,
    ]);
}

// public function publicGallery(): JsonResponse
// {
//     try {

//         $collections = GalleryCollection::with([
//             'images' => function ($query) {
//                 $query->where('is_published', true)
//                     ->orderBy('sort_order')
//                     ->orderBy('id');
//             }
//         ])
//         ->withCount([
//             'images as published_images_count' => function ($query) {
//                 $query->where('is_published', true);
//             }
//         ])
//         ->whereHas('images', function ($query) {
//             $query->where('is_published', true);
//         })
//         ->orderByDesc('id')
//         ->get();

//         $collections->transform(function ($collection) {

//             /*
//             |--------------------------------------------------------------------------
//             | COVER IMAGE
//             |--------------------------------------------------------------------------
//             */

//             $coverPath = $collection->cover_image
//                 ?? $collection->cover_image_path
//                 ?? null;

//             $collection->cover_url = null;

//             if ($coverPath) {
//                 $collection->cover_url = filter_var(
//                     $coverPath,
//                     FILTER_VALIDATE_URL
//                 )
//                     ? $coverPath
//                     : Storage::disk('public')->url(
//                         ltrim($coverPath, '/')
//                     );
//             }

//             /*
//             |--------------------------------------------------------------------------
//             | PHOTOGRAPHS
//             |--------------------------------------------------------------------------
//             */

//             $collection->images->transform(function ($image) {

//                 $imagePath = $image->image_path
//                     ?? $image->path
//                     ?? null;

//                 $image->image_url = $this->galleryImageUrl(
//                     $imagePath
//                 );

//                 return $image;
//             });

//             return $collection;
//         });

//         return response()->json([
//             'success' => true,
//             'message' => 'Gallery collections retrieved successfully.',
//             'data' => $collections,
//             'total_collections' => $collections->count(),
//             'total_photographs' => $collections->sum(
//                 'published_images_count'
//             ),
//         ], 200);

//     } catch (Throwable $e) {

//         Log::error('Public Gallery API Error: ' . $e->getMessage());

//         return response()->json([
//             'success' => false,
//             'message' => 'Unable to retrieve gallery collections.',
//         ], 500);
//     }
// }



}
