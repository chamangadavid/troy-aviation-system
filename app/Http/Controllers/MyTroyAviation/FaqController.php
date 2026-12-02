<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\MyTroyAviation\Faqs;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;

class FaqController extends Controller
{

    public function faqsIndex(Request $request)
    {
        $faqs = Faqs::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->when($request->status !== null && $request->status !== '', function ($query) use ($request) {
                $query->where('is_published', $request->status);
            })
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $categories = Faqs::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return Inertia::render('MyTroy-Aviation/SocialMedia/Faqs/Index', [
            'faqs' => $faqs,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search ?? '',
                'category' => $request->category ?? '',
                'status' => $request->status ?? '',
            ],
            'stats' => [
                'total' => Faqs::count(),
                'published' => Faqs::where('is_published', true)->count(),
                'drafts' => Faqs::where('is_published', false)->count(),
                'categories' => Faqs::distinct('category')->count('category'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Faqs::create($validated);

        return redirect()
            ->route('media.faqs-index')
            ->with('success', 'FAQ created successfully.');
    }

    public function update(Request $request, Faqs $faq)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_published'] = $request->boolean('is_published', false);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $faq->update($validated);

        return redirect()
            ->route('media.faqs-index')
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faqs $faq)
    {
        $faq->delete();

        return redirect()
            ->route('media.faqs-index')
            ->with('success', 'FAQ deleted successfully.');
    }

    public function publicFaqs(): JsonResponse
    {
        $faqs = Faqs::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'category',
                'question',
                'answer',
            ]);

        $groupedFaqs = $faqs
            ->groupBy('category')
            ->map(function ($items, $category) {
                return [
                    'id' => Str::slug($category),
                    'title' => $category,
                    'faqs' => $items->map(function ($faq) {
                        return [
                            'id' => $faq->id,
                            'question' => $faq->question,
                            'answer' => $faq->answer,
                        ];
                    })->values(),
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'faqs' => $groupedFaqs,
        ]);
    }

}
