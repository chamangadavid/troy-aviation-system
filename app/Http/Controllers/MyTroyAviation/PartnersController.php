<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\MyTroyAviation\Partner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PartnersController extends Controller
{
    // public function partnersIndex(Request $request)
    // {
        
    //     return Inertia::render('MyTroy-Aviation/About/Partners', [


    //     ]);
    // }

     /*
    |--------------------------------------------------------------------------
    | PARTNERS ADMINISTRATION INDEX
    |--------------------------------------------------------------------------
    */

    public function partnersIndex(Request $request)
    {
        $query = Partner::query();

        // Search partners
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $partners = $query
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render(
            'MyTroy-Aviation/About/Partners',
            [
                'partners' => $partners,

                'statistics' => [
                    'total' => Partner::count(),

                    'active' => Partner::where(
                        'is_active',
                        true
                    )->count(),

                    'inactive' => Partner::where(
                        'is_active',
                        false
                    )->count(),
                ],

                'filters' => [
                    'search' => $request->search ?? '',
                    'status' => $request->status ?? '',
                ],
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PARTNER
    |--------------------------------------------------------------------------
    */

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'logo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:5120',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $logoPath = $request->file('logo')->store(
            'partners',
            'public'
        );

        if (!$logoPath) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to upload partner logo.',
            ], 500);
        }

        try {
            $partner = Partner::create([
                'name' => $validated['name'],
                'logo' => $logoPath,
                'is_active' => $validated['is_active'],
                'sort_order' => $validated['sort_order']
                    ?? ((Partner::max('sort_order') ?? 0) + 1),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Partner created successfully.',
                'partner' => $partner,
            ], 201);

        } catch (\Throwable $e) {

            Storage::disk('public')->delete($logoPath);

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create partner.',
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW PARTNER
    |--------------------------------------------------------------------------
    */

    public function showPartner($id)
    {
        $partner = Partner::findOrFail($id);

        return response()->json([
            'success' => true,
            'partner' => $partner,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT PARTNER
    |--------------------------------------------------------------------------
    */

    public function editPartner($id)
    {
        $partner = Partner::findOrFail($id);

        return response()->json([
            'success' => true,
            'partner' => $partner,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PARTNER
    |--------------------------------------------------------------------------
    */

    public function updatePartner(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:5120',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        $oldLogo = $partner->logo;
        $newLogo = null;

        try {

            // Upload replacement logo when provided
            if ($request->hasFile('logo')) {

                $newLogo = $request->file('logo')->store(
                    'partners',
                    'public'
                );

                if (!$newLogo) {
                    throw new \RuntimeException(
                        'Unable to upload replacement logo.'
                    );
                }
            }

            $partner->update([
                'name' => $validated['name'],

                'logo' => $newLogo ?? $partner->logo,

                'is_active' => $validated['is_active'],

                'sort_order' => $validated['sort_order']
                    ?? $partner->sort_order,
            ]);

            // Delete previous logo after successful update
            if ($newLogo && $oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            return response()->json([
                'success' => true,
                'message' => 'Partner updated successfully.',
                'partner' => $partner->fresh(),
            ]);

        } catch (\Throwable $e) {

            if ($newLogo) {
                Storage::disk('public')->delete($newLogo);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to update partner.',
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PARTNER
    |--------------------------------------------------------------------------
    */

    public function deletePartner($id)
    {
        $partner = Partner::findOrFail($id);

        $logo = $partner->logo;

        $partner->delete();

        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return response()->json([
            'success' => true,
            'message' => 'Partner deleted successfully.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE PARTNER STATUS
    |--------------------------------------------------------------------------
    */

    public function togglePartnerStatus($id)
    {
        $partner = Partner::findOrFail($id);

        $partner->update([
            'is_active' => !$partner->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => $partner->is_active
                ? 'Partner activated successfully.'
                : 'Partner deactivated successfully.',
            'partner' => $partner->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PUBLIC PARTNERS API
    |--------------------------------------------------------------------------
    */

    public function publicPartnersIndex()
    {
        $partners = Partner::active()
            ->ordered()
            ->get([
                'id',
                'name',
                'logo',
                'is_active',
                'sort_order',
            ]);

        return response()->json([
            'success' => true,
            'partners' => $partners,
        ]);
    }


    public function getPartners(Request $request)
{
    $query = Partner::query();

    // Search
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where('name', 'like', "%{$search}%");
    }

    // Filter by active/inactive
    if ($request->filled('status')) {
        $query->where(
            'is_active',
            $request->status === 'active'
        );
    }

    $partners = $query
        ->orderBy('sort_order')
        ->orderByDesc('id')
        ->paginate($request->input('per_page', 10));

    return response()->json([
        'partners' => $partners,
        'statistics' => [
            'total' => Partner::count(),
            'active' => Partner::where('is_active', true)->count(),
            'inactive' => Partner::where('is_active', false)->count(),
        ],
    ]);
}

}
