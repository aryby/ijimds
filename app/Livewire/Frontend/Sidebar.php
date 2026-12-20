<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use App\Models\Category;
use App\Models\Article;

class Sidebar extends Component
{
    public function render()
    {
        // Get most viewed articles for sidebar
        $mostViewedArticles = Article::published()
            ->with(['authors', 'category'])
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
        $sidebarData = \App\Models\SideBar::first();
        $categories = Category::active()->get();
        return view('livewire.frontend.sidebar', compact('sidebarData', 'mostViewedArticles', 'categories'));
    }
}
