<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Issue;
use App\Models\Author;
use App\Models\Submission;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_articles' => Article::count(),
            'published_articles' => Article::where('status', 'published')->count(),
            'total_issues' => Issue::count(),
            'published_issues' => Issue::where('status', 'published')->count(),
            'total_authors' => Author::count(),
            'total_submissions' => Submission::count(),
            'pending_submissions' => Submission::where('status', 'submitted')->count(),
            'total_categories' => Category::count(),
        ];

        $latest_articles = Article::with(['category', 'issue'])->latest()->take(5)->get();
        $latest_submissions = Submission::with(['user', 'category'])->latest()->take(5)->get();
        $recent_issues = Issue::latest()->take(3)->get();

        // Articles published per month (last 12 months)
        $articlesPerMonth = Article::where('status', 'published')
            ->where('published_date', '>=', now()->subMonths(11)->startOfMonth())
            ->get()
            ->groupBy(function($item) {
                return $item->published_date ? $item->published_date->format('M Y') : 'Unknown';
            });
        $months = collect(range(0, 11))->map(function($i) {
            return now()->subMonths(11 - $i)->format('M Y');
        });
        $articlesPerMonthData = [];
        foreach ($months as $month) {
            $articlesPerMonthData[$month] = isset($articlesPerMonth[$month]) ? $articlesPerMonth[$month]->count() : 0;
        }

        // Submissions by status
        $statuses = ['submitted', 'under_review', 'accepted', 'rejected'];
        $submissionsByStatus = [];
        foreach ($statuses as $status) {
            $submissionsByStatus[ucwords(str_replace('_', ' ', $status))] = Submission::where('status', $status)->count();
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'latest_articles' => $latest_articles,
            'latest_submissions' => $latest_submissions,
            'recent_issues' => $recent_issues,
            'articlesPerMonth' => $articlesPerMonthData,
            'submissionsByStatus' => $submissionsByStatus,
        ]);
    }
}
