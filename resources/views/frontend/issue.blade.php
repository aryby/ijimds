@extends('layouts.guest')

@section('title', 'Volume ' . $issue->volume . ' Issue ' . $issue->issue_number . ' - ' . $issue->title)

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">

        <div class="page_index_journal">

            <!-- Issue Information -->
            <section class="current_issue">
                <h2>Volume {{ $issue->volume }} Issue {{ $issue->issue_number }}</h2>
                <div class="current_issue_title">
                    {{ $issue->title }}
                </div>
                <div class="obj_issue_toc">

                    <div class="heading">
                        @if($issue->cover_image)
                        <div class="cover">
                            <img src="/pro/public/{{ $issue->cover_image }}"
                                alt="View Vol. {{ $issue->volume }} No. {{ $issue->issue_number }}">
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
                        
                        @if($issue->pdf_file)
                        <div class="mt-3">
                            <a href="{{ Storage::url($issue->pdf_file) }}" class="obj_galley_link pdf" target="_blank">
                                <i class="fas fa-download me-2"></i>Download Full Issue PDF
                            </a>
                        </div>
                        @endif
                    </div>

                    @if($issue->articles && $issue->articles->count() > 0)
                    <div class="sections">
                        <div class="section">
                            <h2>
                                Research Articles
                            </h2>
                            <ul class="cmp_article_list articles">
                                @foreach($issue->articles as $article)
                                <li>
                                    <div class="obj_article_summary">
                                        <h4 class="title">
                                            <a id="article-{{ $article->id }}" 
                                                href="{{ route('article.show', $article->slug) }}"
                                                target="_blank" >
                                                {{ $article->title }}
                                            </a>
                                        </h4>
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
                                            
                                            @if($article->published_date)
                                            <div class="published">{{ $article->published_date->format('M d, Y') }}</div>
                                            @endif
                                        </div>

                                        @if($article->abstract)
                                        <div class="summary">
                                            <p>{{ Str::limit($article->abstract, 200) }}</p>
                                        </div>
                                        @endif

                                        <ul class="galleys_links">
                                            @if($article->pdf_file)
                                            <li>
                                                <a class="obj_galley_link pdf"
                                                    href="{{ Storage::url($article->pdf_file) }}"
                                                    id="article-{{ $article->id }}-galley"
                                                    aria-labelledby="article-{{ $article->id }}-galley article-{{ $article->id }}"
                                                    target="_blank">
                                                    PDF
                                                </a>
                                            </li>
                                            @endif
                                            <li>
                                                <a class="obj_galley_link"
                                                    href="{{ route('article.show', $article->slug) }}"
                                                    target="_blank">
                                                    Read Article
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @else
                    <div class="sections">
                        <div class="section">
                            <h2>Research Articles</h2>
                            <div class="text-center py-4">
                                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">No Articles Published</h6>
                                <p class="text-muted small">No articles have been published in this issue yet.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection 