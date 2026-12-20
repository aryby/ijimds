<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Issue;
use App\Models\Category;
use App\Models\Author;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\EditorialBoardMember;

class HomeController extends Controller
{
    public function index()
    {

        // home page settings
        $homePageSettings = \App\Models\HomePage::first();

        // Get current/latest issue with articles
        $currentIssue = Issue::published()
            ->with(['articles' => function($query) {
                $query->published()->with(['authors', 'category']);
            }])
            ->latest('publication_date')
            ->first();

        // Get latest articles for the homepage
        $latestArticles = Article::published()
            ->with(['authors', 'category', 'issue'])
            ->latest('published_date')
            ->take(6)
            ->get();

        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get total counts for statistics
        $totalArticles = Article::published()->count();
        $totalIssues = Issue::published()->count();
        $totalAuthors = Author::count();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.home', compact(
            'currentIssue', 
            'latestArticles', 
            'categories', 
            'totalArticles', 
            'totalIssues', 
            'totalAuthors',
            'mostViewedArticles',
            'homePageSettings'
        ));
    }

    public function about()
    {
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.about', compact('categories', 'mostViewedArticles'));
    }

    public function aimsScope()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.aims-scope', compact('categories', 'mostViewedArticles'));
    }

    public function editorialBoard()
    {
        // Get editorial board members by role with proper ordering
        $editorInChief = EditorialBoardMember::active()->byRoleOrdered('editor_in_chief')->first();
        $associateEditors = EditorialBoardMember::active()->byRoleOrdered('associate_editor')->get();
        $boardMembers = EditorialBoardMember::active()->byRoleOrdered('board_member')->get();

        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.editorial-board', compact(
            'editorInChief', 
            'associateEditors', 
            'boardMembers', 
            'categories', 
            'mostViewedArticles'
        ));
    }

    public function ethicalPolicies()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.ethical-policies', compact('categories', 'mostViewedArticles'));
    }

    public function abstractingindexing()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.abstracting-indexing', compact('categories', 'mostViewedArticles'));
    }

    public function guideForAuthors()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.guide-for-authors', compact('categories', 'mostViewedArticles'));
    }

    public function callForPapers()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.call-for-papers', compact('categories', 'mostViewedArticles'));
    }

    public function openAccess()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.open-access', compact('categories', 'mostViewedArticles'));
    }

    public function makeSubmission()
    {
        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.make-submission', compact('categories', 'mostViewedArticles'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'privacy' => 'accepted',
        ]);

        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'under_review',
        ]);

        return redirect()->route('contact')->with('success', 'Your message has been sent successfully!');
    }

    public function currentIssues()
    {
        // Get current/latest issue with articles
        $currentIssue = Issue::published()
            ->with(['articles' => function($query) {
                $query->published()->with(['authors', 'category']);
            }])
            ->latest('publication_date')
            ->first();

        // Get categories for sidebar
        $categories = Category::active()->get();

        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('frontend.current-issues', compact(
            'currentIssue', 
            'categories', 
            'mostViewedArticles'
        ));
    }

    public function issues()
    {
        $issues = Issue::published()->latest()->paginate(4);
        return view('frontend.issues', compact('issues'));
    }

    public function issue(Issue $issue)
    {
        $issue->load('articles');
        return view('frontend.issue', compact('issue'));
    }

    public function articles(Request $request)
    {
        $query = Article::published()->with(['authors', 'category']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('keywords', 'like', "%$search%")
                  ->orWhereHas('authors', function($q2) use ($search) {
                      $q2->where('name', 'like', "%$search%");
                  });
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Sorting
        if ($request->input('sort') === 'oldest') {
            $query->orderBy('published_date', 'asc');
        } elseif ($request->input('sort') === 'title') {
            $query->orderBy('title', 'asc');
        } else {
            $query->orderBy('published_date', 'desc');
        }

        $articles = $query->paginate(12);

        // Sidebar data
        $categories = Category::withCount(['articles' => function($q) {
            $q->published();
        }])->active()->get();

        $latestArticles = Article::published()->latest('published_date')->take(5)->get();
        $mostViewed = Article::published()->orderBy('views', 'desc')->take(5)->get();
        $totalArticles = Article::published()->count();

        return view('frontend.articles', compact(
            'articles', 'categories', 'latestArticles', 'mostViewed', 'totalArticles'
        ));
    }

    public function article(Article $article)
    {
        $article->load(['authors', 'category', 'issue']);
        $article->incrementViews();
        
        // Get related articles based on category and keywords
        $relatedArticles = collect();
        
        // First, try to get articles from the same category
        if ($article->category_id) {
            $categoryArticles = Article::published()
                ->where('id', '!=', $article->id)
                ->where('category_id', $article->category_id)
                ->with(['authors', 'category'])
                ->latest()
                ->take(3)
                ->get();
            
            $relatedArticles = $relatedArticles->merge($categoryArticles);
        }
        
        // If we don't have enough, try to get articles with similar keywords
        if ($relatedArticles->count() < 6 && $article->keywords) {
            $keywords = array_map('trim', explode(',', $article->keywords));
            $keywordArticles = Article::published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->where(function($query) use ($keywords) {
                    foreach ($keywords as $keyword) {
                        if (strlen($keyword) > 2) {
                            $query->orWhere('keywords', 'LIKE', '%' . $keyword . '%');
                        }
                    }
                })
                ->with(['authors', 'category'])
                ->latest()
                ->take(6 - $relatedArticles->count())
                ->get();
            
            $relatedArticles = $relatedArticles->merge($keywordArticles);
        }
        
        // If still not enough, get latest articles
        if ($relatedArticles->count() < 6) {
            $latestArticles = Article::published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->with(['authors', 'category'])
                ->latest()
                ->take(6 - $relatedArticles->count())
                ->get();
            
            $relatedArticles = $relatedArticles->merge($latestArticles);
        }
        
        return view('frontend.article', compact('article', 'relatedArticles'));
    }

    public function downloadArticle(Article $article)
    {
        // Check if article has a PDF file
        if (!$article->pdf_file) {
            return back()->with('error', 'PDF file not available for this article.');
        }

        $filePath = public_path($article->pdf_file);
        if (!file_exists($filePath)) {
            return back()->with('error', 'PDF file not found.');
        }

        // Increment download counter
        $article->incrementDownloads();

        // Generate filename for download
        $filename = \Illuminate\Support\Str::slug($article->title) . '.pdf';

        // Return file download response
        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    // Optional: Download supplementary ZIP file for an article (if you have such a feature)
    public function downloadSupplementary(Article $article)
    {
        if (!$article->supplementary_files) {
            return back()->with('error', 'Supplementary file not available for this article.');
        }

        $filePath = public_path($article->supplementary_files);
        if (!file_exists($filePath)) {
            return back()->with('error', 'Supplementary file not found.');
        }

        $filename = \Illuminate\Support\Str::slug($article->title) . '.zip';
        return response()->download($filePath, $filename, [
            'Content-Type' => 'application/zip',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = $category->articles()->published()->latest()->paginate(12);
        return view('frontend.category', compact('category', 'articles'));
    }

    public function authors()
    {
        $authors = Author::active()->paginate(20);
        return view('frontend.authors', compact('authors'));
    }

    public function author($id)
    {
        $author = Author::with('articles')->findOrFail($id);
        return view('frontend.author', compact('author'));
    }
}
