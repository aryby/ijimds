@extends('layouts.guest')

@section('title', 'Journal Issues - IJIMDS')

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
                    <li class="current" aria-current="page">
                        <span aria-current="page">
                            Archives
                        </span>
                    </li>
                </ol>
            </nav>

            <h1>Archives</h1>

            @if(isset($issues) && $issues->count() > 0)
                <div class="obj_issue_toc">
                    <div class="sections">
                        @foreach($issues as $issue)
                        <div class="section">
                            <h2>
                                <a href="{{ route('issue.show', $issue->slug) }}" target="_blank" >
                                    Vol. {{ $issue->volume }} No. {{ $issue->issue_number }} ({{ $issue->publication_date ? $issue->publication_date->format('Y') : 'N/A' }})
                                </a>
                            </h2>
                            
                            <div class="heading">
                                @if($issue->cover_image)
                                <div class="cover">
                                    <img src="/pro/public/{{ $issue->cover_image }}" alt="View Vol. {{ $issue->volume }} No. {{ $issue->issue_number }} ({{ $issue->publication_date ? $issue->publication_date->format('Y') : 'N/A' }})">
                                </div>
                                @endif

                                @if($issue->description)
                                <div class="description">
                                    <p>{{ $issue->description }}</p>
                                </div>
                                @endif

                                <div class="published">
                                    <span class="label">
                                        Published:
                                    </span>
                                    <span class="value">
                                        {{ $issue->publication_date ? $issue->publication_date->format('Y-m-d') : 'N/A' }}
                                    </span>
                                </div>
                            </div>

                            {{-- @if($issue->articles && $issue->articles->count() > 0)
                            <ul class="cmp_article_list articles">
                                @foreach($issue->articles as $article)
                                <li>
                                    <div class="obj_article_summary">
                                        <h3 class="title">
                                            <a id="article-{{ $article->id }}" href="{{ route('article.show', $article->slug) }}" target="_blank" >
                                                {{ $article->title }}
                                            </a>
                                        </h3>
                                        @if($article->doi)
                                        <div id="doi_article-{{ $article->id }}" class="doiInSummary">
                                            <strong>
                                                DOI:
                                            </strong>
                                            <a href="https://doi.org/{{ $article->doi }}" target="_blank" >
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
                            @endif --}}
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $issues->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">No Issues Published Yet</h5>
                    <p class="text-muted">
                        No issues have been published yet. Check back soon for the latest publications.
                    </p>
                    <a href="{{ route('articles') }}" class="button-home">
                        Browse Articles
                    </a>
                </div>
            @endif

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection 