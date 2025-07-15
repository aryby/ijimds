@extends('layouts.guest')

@section('title', 'Articles - IJIMDS')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

        <div class="page page_issue">

            <nav class="cmp_breadcrumbs" role="navigation" aria-label="You are here:">
                <ol>
                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                        <span class="separator">/</span>
                    </li>
                    <li>
                        <a href="{{ route('issues') }}">
                            Archives
                        </a>
                        <span class="separator">/</span>
                                    </li>
                    <li class="current" aria-current="page">
                        <span aria-current="page">
                            Articles
                        </span>
                                    </li>
                </ol>
            </nav>

            <h1>Articles</h1>

            <form method="GET" action="{{ route('articles') }}" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" style="background:#f8f9fa; color:#222; border:1px solid #ccc;" placeholder="Search articles, keywords, or authors..." value="{{ request('search') }}">
                    <button class="button-home" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('articles') }}" class="button-home ms-2" style="text-decoration:none;">
                            Clear Filters
                        </a>
                    @endif
                </div>
            </form>

                @if(isset($articles) && $articles->count() > 0)
                <div class="obj_issue_toc">
                    <div class="sections">
                        <div class="section">
                            <h2>Research Article</h2>
                            <ul class="cmp_article_list articles">
                        @foreach($articles as $article)
                                <li>
                                    <div class="obj_article_summary">
                                        <h3 class="title">
                                            <a id="article-{{ $article->id }}" href="{{ route('article.show', $article->slug) }}">
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        @if($article->doi)
                                        <div id="doi_article-{{ $article->id }}" class="doiInSummary">
                                            <strong>
                                                DOI:
                                            </strong>
                                            <a href="https://doi.org/{{ $article->doi }}">
                                                https://doi.org/{{ $article->doi }}
                                            </a>
                                            </div>
                                        @endif
                                            
                                        <div class="meta">
                                                @if($article->authors && $article->authors->count())
                                            <div class="authors">
                                                {{ $article->authors->pluck('name')->join(', ') }}
                                            </div>
                                            @endif
                                            
                                            @if($article->page_start && $article->page_end)
                                            <div class="pages">{{ $article->page_start }}-{{ $article->page_end }}</div>
                                            @endif
                                        </div>

                                        <ul class="galleys_links">
                                            @if($article->pdf_file)
                                            <li>
                                                <a class="obj_galley_link pdf" href="{{ route('article.download', $article) }}" id="article-{{ $article->id }}-galley" aria-labelledby="article-{{ $article->id }}-galley article-{{ $article->id }}">
                                                    PDF
                                                </a>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </li>
                        @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $articles->links() }}
                    </div>
                @else
                <div class="text-center py-5">
                            <h5 class="text-muted">No Articles Found</h5>
                    <p class="text-muted">
                                @if(request('search') || request('category'))
                                    No articles match your search criteria. Try adjusting your filters.
                                @else
                                    No articles are currently available.
                                @endif
                            </p>
                            @if(request('search') || request('category'))
                                <a href="{{ route('articles') }}" class="button-home">
                            Clear Filters
                                </a>
                            @endif
                </div>
                        @endif

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
                </div>

@endsection 