<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SideBar;
use Illuminate\Http\Request;

class SideBarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.settings.sidebar.index', [
            'sidebars' => SideBar::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.settings.sidebar.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'editor_in_chief' => 'required|string|max:255',
            'university' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'submission_to_first_decision' => 'nullable|string|max:255',
            'submission_to_acceptance' => 'nullable|string|max:255',
            'accept_to_publish' => 'nullable|string|max:255',
            'acceptance_rate' => 'nullable|string|max:255',
            'issn' => 'nullable|string|max:255',
        ]);

        SideBar::create($validatedData);

        return redirect()->route('admin.settings.sidebar.index')->with('success', 'Sidebar created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SideBar $sidebar)
    {
        return view('admin.settings.sidebar.show', ['sideBar' => $sidebar]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SideBar $sidebar)
    {
        return view('admin.settings.sidebar.edit', ['sideBar' => $sidebar]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SideBar $sidebar)
    {
        $validatedData = $request->validate([
            'editor_in_chief' => 'required|string|max:255',
            'university' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'frequency' => 'nullable|string|max:255',
            'submission_to_first_decision' => 'nullable|string|max:255',
            'submission_to_acceptance' => 'nullable|string|max:255',
            'accept_to_publish' => 'nullable|string|max:255',
            'acceptance_rate' => 'nullable|string|max:255',
            'issn' => 'nullable|string|max:255',
        ]);

        $sidebar->update($validatedData);

        return redirect()->route('admin.settings.sidebar.index')->with('success', 'Sidebar updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SideBar $sidebar)
    {
        $sidebar->delete();
        return redirect()->route('admin.settings.sidebar.index')->with('success', 'Sidebar deleted successfully.');
    }
}
