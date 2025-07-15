<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EditorialBoardMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EditorialBoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = EditorialBoardMember::orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15);
            
        return view('admin.editorial-board.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.editorial-board.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'affiliation' => 'required|string|max:500',
            'country' => 'required|string|max:100',
            'role' => 'required|in:editor_in_chief,associate_editor,board_member',
            'specialization' => 'nullable|string|max:500',
            'scopus_link' => 'nullable|url|max:255',
            'website_link' => 'nullable|url|max:255',
            'orcid_link' => 'nullable|url|max:255',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $filename = uniqid() . '.' . $request->file('profile_image')->getClientOriginalExtension();
            $request->file('profile_image')->move(public_path('uploads/editorial-board'), $filename);
            $validated['profile_image'] = 'uploads/editorial-board/' . $filename;
        }

        // Set default sort order if not provided
        if (empty($validated['sort_order'])) {
            $maxOrder = EditorialBoardMember::where('role', $validated['role'])->max('sort_order') ?? 0;
            $validated['sort_order'] = $maxOrder + 1;
        }

        EditorialBoardMember::create($validated);

        return redirect()->route('admin.editorial-board.index')
            ->with('success', 'Editorial board member created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = EditorialBoardMember::findOrFail($id);
        return view('admin.editorial-board.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = EditorialBoardMember::findOrFail($id);
        return view('admin.editorial-board.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = EditorialBoardMember::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'affiliation' => 'required|string|max:500',
            'country' => 'required|string|max:100',
            'role' => 'required|in:editor_in_chief,associate_editor,board_member',
            'specialization' => 'nullable|string|max:500',
            'scopus_link' => 'nullable|url|max:255',
            'website_link' => 'nullable|url|max:255',
            'orcid_link' => 'nullable|url|max:255',
            'email' => 'nullable|email|max:255',
            'bio' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($member->profile_image && file_exists(public_path($member->profile_image))) {
                unlink(public_path($member->profile_image));
            }
            $filename = uniqid() . '.' . $request->file('profile_image')->getClientOriginalExtension();
            $request->file('profile_image')->move(public_path('uploads/editorial-board'), $filename);
            $validated['profile_image'] = 'uploads/editorial-board/' . $filename;
        }

        $member->update($validated);

        return redirect()->route('admin.editorial-board.index')
            ->with('success', 'Editorial board member updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = EditorialBoardMember::findOrFail($id);
        
        // Delete profile image if exists
        if ($member->profile_image && file_exists(public_path($member->profile_image))) {
            unlink(public_path($member->profile_image));
        }
        
        $member->delete();

        return redirect()->route('admin.editorial-board.index')
            ->with('success', 'Editorial board member deleted successfully!');
    }

    /**
     * Update sort order for members
     */
    public function updateOrder(Request $request)
    {
        $request->validate([
            'members' => 'required|array',
            'members.*.id' => 'required|exists:editorial_board_members,id',
            'members.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($request->members as $memberData) {
            EditorialBoardMember::where('id', $memberData['id'])
                ->update(['sort_order' => $memberData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
} 