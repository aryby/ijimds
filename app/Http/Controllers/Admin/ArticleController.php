<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Issue;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with(['category', 'issue', 'authors', 'user'])
            ->latest()
            ->paginate(15);
            
        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $issues = Issue::all();
        $categories = Category::all();
        $authors = Author::all();
        
        return view('admin.articles.create', compact('issues', 'categories', 'authors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Only title, abstract, and status are required. All other fields are optional.
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'content' => 'nullable|string',
            'keywords' => 'nullable|string',
            'doi' => 'nullable|string|max:255|unique:articles',
            'status' => 'required|in:draft,published,under_review',
            'issue_id' => 'nullable|exists:issues,id',
            'category_id' => 'nullable|exists:categories,id',
            'page_start' => 'nullable|integer|min:1',
            'page_end' => 'nullable|integer|min:1|gte:page_start',
            'published_date' => 'nullable|date',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240', // 10MB max
            'cover_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            'author_ids' => 'nullable|array',
            'author_ids.*' => 'exists:authors,id',
            'corresponding_author_id' => 'nullable|exists:authors,id',
        ]);

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            $filename = uniqid() . '.' . $request->file('pdf_file')->getClientOriginalExtension();
            $request->file('pdf_file')->move(public_path('uploads/articles/pdfs'), $filename);
            $validated['pdf_file'] = 'uploads/articles/pdfs/' . $filename;
        }

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $filename = uniqid() . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move(public_path('uploads/articles/covers'), $filename);
            $validated['cover_image'] = 'uploads/articles/covers/' . $filename;
        }

        // Create article
        $article = Article::create([
            'title' => $validated['title'],
            'abstract' => $validated['abstract'],
            'content' => $validated['content'] ?? '',
            'keywords' => $validated['keywords'] ?? '',
            'doi' => $validated['doi'] ?? null,
            'status' => $validated['status'],
            'issue_id' => $validated['issue_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'user_id' => auth()->id(),
            'page_start' => $validated['page_start'] ?? null,
            'page_end' => $validated['page_end'] ?? null,
            'published_date' => $validated['published_date'] ?? null,
            'pdf_file' => $validated['pdf_file'] ?? null,
            'cover_image' => $validated['cover_image'] ?? null,
        ]);

        // Attach authors with pivot data
        $authorData = [];
        foreach ($validated['author_ids'] as $index => $authorId) {
            $authorData[$authorId] = [
                'is_corresponding_author' => $authorId == $validated['corresponding_author_id'],
                'author_order' => $index + 1,
            ];
        }
        
        $article->authors()->attach($authorData);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::with(['category', 'issue', 'authors', 'user'])->findOrFail($id);
        
        return view('admin.articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::with(['authors' => function($query) {
            $query->withPivot('is_corresponding_author', 'author_order');
        }])->findOrFail($id);
        $issues = Issue::all();
        $categories = Category::all();
        $authors = Author::all();
        
        return view('admin.articles.edit', compact('article', 'issues', 'categories', 'authors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);
        
        // Only title, abstract, and status are required. All other fields are optional.
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'content' => 'nullable|string',
            'keywords' => 'nullable|string',
            'doi' => 'nullable|string|max:255|unique:articles,doi,' . $id,
            'status' => 'required|in:draft,published,under_review',
            'issue_id' => 'nullable|exists:issues,id',
            'category_id' => 'nullable|exists:categories,id',
            'page_start' => 'nullable|integer|min:1',
            'page_end' => 'nullable|integer|min:1|gte:page_start',
            'published_date' => 'nullable|date',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'cover_image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'author_ids' => 'nullable|array',
            'author_ids.*' => 'exists:authors,id',
            'corresponding_author_id' => 'nullable|exists:authors,id',
        ]);

        // Handle PDF file upload
        if ($request->hasFile('pdf_file')) {
            // Delete old file if exists
            if ($article->pdf_file && file_exists(public_path($article->pdf_file))) {
                unlink(public_path($article->pdf_file));
            }
            $filename = uniqid() . '.' . $request->file('pdf_file')->getClientOriginalExtension();
            $request->file('pdf_file')->move(public_path('uploads/articles/pdfs'), $filename);
            $validated['pdf_file'] = 'uploads/articles/pdfs/' . $filename;
        }

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old file if exists
            if ($article->cover_image && file_exists(public_path($article->cover_image))) {
                unlink(public_path($article->cover_image));
            }
            $filename = uniqid() . '.' . $request->file('cover_image')->getClientOriginalExtension();
            $request->file('cover_image')->move(public_path('uploads/articles/covers'), $filename);
            $validated['cover_image'] = 'uploads/articles/covers/' . $filename;
        }

        // Update article
        $article->update([
            'title' => $validated['title'],
            'abstract' => $validated['abstract'],
            'content' => $validated['content'] ?? '',
            'keywords' => $validated['keywords'] ?? '',
            'doi' => $validated['doi'] ?? null,
            'status' => $validated['status'],
            'issue_id' => $validated['issue_id'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'page_start' => $validated['page_start'] ?? null,
            'page_end' => $validated['page_end'] ?? null,
            'published_date' => $validated['published_date'] ?? null,
            'pdf_file' => $validated['pdf_file'] ?? $article->pdf_file,
            'cover_image' => $validated['cover_image'] ?? $article->cover_image,
        ]);

        // Update authors
        $authorData = [];
        foreach ($validated['author_ids'] as $index => $authorId) {
            $authorData[$authorId] = [
                'is_corresponding_author' => $authorId == $validated['corresponding_author_id'],
                'author_order' => $index + 1,
            ];
        }
        
        $article->authors()->sync($authorData);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);
        
        // Delete PDF file if exists
        if ($article->pdf_file && file_exists(public_path($article->pdf_file))) {
            unlink(public_path($article->pdf_file));
        }
        
        // Delete cover image if exists
        if ($article->cover_image && file_exists(public_path($article->cover_image))) {
            unlink(public_path($article->cover_image));
        }
        
        // Delete article (authors will be detached automatically due to cascade)
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Article deleted successfully!');
    }
}
