<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IssueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $issues = Issue::with(['articles'])
            ->latest()
            ->paginate(15);
            
        return view('admin.issues.index', compact('issues'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.issues.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'volume' => 'required|integer|min:1',
            'issue_number' => 'required|integer|min:1',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'publication_date' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $filename = uniqid() . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move(public_path('uploads/issues/covers'), $filename);
            $validated['cover_image'] = 'uploads/issues/covers/' . $filename;
        }

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            $filename = uniqid() . '.' . $request->file('pdf_file')->getClientOriginalExtension();
            $request->file('pdf_file')->move(public_path('uploads/issues/pdfs'), $filename);
            $validated['pdf_file'] = 'uploads/issues/pdfs/' . $filename;
        }

        // Create issue
        $issue = Issue::create($validated);

        return redirect()->route('admin.issues.index')
            ->with('success', 'Issue created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $issue = Issue::with(['articles'])->findOrFail($id);
        
        return view('admin.issues.show', compact('issue'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $issue = Issue::findOrFail($id);
        
        return view('admin.issues.edit', compact('issue'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $issue = Issue::findOrFail($id);
        
        $validated = $request->validate([
            'volume' => 'required|integer|min:1',
            'issue_number' => 'required|integer|min:1',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'publication_date' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover image if exists
            if ($issue->cover_image && file_exists(public_path($issue->cover_image))) {
                unlink(public_path($issue->cover_image));
            }
            $filename = uniqid() . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move(public_path('uploads/issues/covers'), $filename);
            $validated['cover_image'] = 'uploads/issues/covers/' . $filename;
        }

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            // Delete old PDF file if exists
            if ($issue->pdf_file && file_exists(public_path($issue->pdf_file))) {
                unlink(public_path($issue->pdf_file));
            }
            $filename = uniqid() . '.' . $request->file('pdf_file')->getClientOriginalExtension();
            $request->file('pdf_file')->move(public_path('uploads/issues/pdfs'), $filename);
            $validated['pdf_file'] = 'uploads/issues/pdfs/' . $filename;
        }

        // Update issue
        $issue->update($validated);

        return redirect()->route('admin.issues.index')
            ->with('success', 'Issue updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $issue = Issue::findOrFail($id);
        
        // Delete cover image if exists
        if ($issue->cover_image && file_exists(public_path($issue->cover_image))) {
            unlink(public_path($issue->cover_image));
        }
        
        // Delete PDF file if exists
        if ($issue->pdf_file && file_exists(public_path($issue->pdf_file))) {
            unlink(public_path($issue->pdf_file));
        }
        
        // Delete issue
        $issue->delete();

        return redirect()->route('admin.issues.index')
            ->with('success', 'Issue deleted successfully!');
    }
}
