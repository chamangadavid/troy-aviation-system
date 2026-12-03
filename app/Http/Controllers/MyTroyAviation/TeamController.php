<?php

namespace App\Http\Controllers\MyTroyAviation;

use App\Http\Controllers\Controller;
use App\Models\MyTroyAviation\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TeamController extends Controller
{
    
    public function teamIndex(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $teamMembers = TeamMember::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%")
                      ->orWhere('department', 'like', "%{$search}%");
                });
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->where('is_active', $status);
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('MyTroy-Aviation/Team/Index', [
            'teamMembers' => $teamMembers,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
            'statistics' => [
                'total' => TeamMember::count(),
                'active' => TeamMember::where('is_active', true)->count(),
                'inactive' => TeamMember::where('is_active', false)->count(),
            ],
        ]);
    }

    public function storeTeam(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'initials' => 'nullable|string|max:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'email' => 'nullable|email|max:255',
            'linkedin' => 'nullable|url|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('team', 'public');
        }

        if (empty($validated['initials'])) {
            $validated['initials'] = collect(
                preg_split('/\s+/', trim($validated['name']))
            )
                ->filter()
                ->take(2)
                ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))
                ->implode('');
        }

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $member = TeamMember::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Team member added successfully.',
            'member' => $member->fresh(),
        ]);
    }

    public function showTeam($id)
    {
        $member = TeamMember::findOrFail($id);

        return response()->json([
            'success' => true,
            'member' => $member,
        ]);
    }

    public function editTeam($id)
    {
        $member = TeamMember::findOrFail($id);

        return response()->json([
            'success' => true,
            'member' => $member,
        ]);
    }


    public function updateTeam(Request $request, $id)
    {
        $member = TeamMember::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'initials' => 'nullable|string|max:10',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'email' => 'nullable|email|max:255',
            'linkedin' => 'nullable|url|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {

            if ($member->image) {
                Storage::disk('public')->delete($member->image);
            }

            $validated['image'] = $request->file('image')
                ->store('team', 'public');
        }

        if (empty($validated['initials'])) {
            $validated['initials'] = collect(
                preg_split('/\s+/', trim($validated['name']))
            )
                ->filter()
                ->take(2)
                ->map(fn ($word) => Str::upper(Str::substr($word, 0, 1)))
                ->implode('');
        }

        $validated['is_active'] = $request->boolean(
            'is_active',
            $member->is_active
        );

        $member->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Team member updated successfully.',
            'member' => $member->fresh(),
        ]);
    }

    public function deleteTeam($id)
    {
        $member = TeamMember::findOrFail($id);

        if ($member->image) {
            Storage::disk('public')->delete($member->image);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Team member deleted successfully.',
        ]);
    }

    public function toggleTeamStatus($id)
    {
        $member = TeamMember::findOrFail($id);

        $member->update([
            'is_active' => !$member->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => $member->is_active
                ? 'Team member activated successfully.'
                : 'Team member deactivated successfully.',
            'member' => $member->fresh(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | PUBLIC TEAM MEMBERS
    |--------------------------------------------------------------------------
    */

    public function publicTeamIndex()
    {
        $members = TeamMember::active()
            ->ordered()
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'name' => $member->name,
                    'position' => $member->position,
                    'department' => $member->department,
                    'initials' => $member->initials,
                    'image' => $member->image,
                    'image_url' => $member->image_url,
                    'email' => $member->email,
                    'linkedin' => $member->linkedin,
                ];
            });

        return response()->json([
            'success' => true,
            'team' => $members,
        ]);
    }







}
