@extends('layouts.guest')

@section('title', 'International Journal of Intelligent Management and Data Systems ')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">

        <div class="page_index_journal">

            <section class="homepage_about">
                <div class="row mt-5">
                    <h2 class="mt-0">About the Journal</h2>

                    <div class="col-md-3">
                        <img src="{{ asset('assets/images/EMD.png') }}" alt="EMD Journal" class="img-fluid"
                            style="width: 100%; max-width: 200px;">
                    </div>
                    <div class="col-md-9 mt-0">
                        <p class="mt-0" style="text-align:justify;text-justify:inter-word;"><b>The International Journal of Intelligent Management and Data Systems  </b>is a
                            peer-reviewed scientific journal dedicated to advancing academic research and innovative
                            practices in the fields of economics, finance, entrepreneurship, and strategic management.
                            The International Journal of Intelligent Management and Data Systems  is published quarterly.</p>
                        <p  style="text-align:justify;text-justify:inter-word;">The journal aims to foster interdisciplinary dialogue by welcoming theoretical and empirical
                            contributions that address real-world challenges and decision-making processes within
                            economic and managerial contexts. By promoting methodological rigor and practical relevance,
                            the International Journal of Intelligent Management and Data Systems  serves as a valuable platform
                            for scholars, practitioners, and policymakers seeking to understand and influence the
                            dynamic landscape of global economies and business strategies.</p>
                        <p  style="text-align:justify;text-justify:inter-word;">The journal is a <strong>Gold Open Access</strong> journal, online readers don't have to pay
                            any fees.</p>
                        <p  style="text-align:justify;text-justify:inter-word;"><strong>The journal is currently free to the authors, and all Article Processing Charges
                                (APCs) are waived until 31 August 2026.</strong></p>
                    </div>
                </div>
            </section>

            @if($currentIssue)
            <section class="current_issue">
                <h2>
                    Current Issue
                </h2>
                <div class="current_issue_title">
                    Vol. {{ $currentIssue->volume }} No. {{ $currentIssue->issue_number }} ({{
                    $currentIssue->publication_date ? $currentIssue->publication_date->format('Y') : 'N/A' }})
                </div>
                <div class="obj_issue_toc">

                    <div class="heading">
                        @if($currentIssue->cover_image)
                        <div class="cover">
                            <img src="/pro/public/{{ $currentIssue->cover_image }}"
                                alt="View Vol. {{ $currentIssue->volume }} No. {{ $currentIssue->issue_number }} ({{ $currentIssue->publication_date ? $currentIssue->publication_date->format('Y') : 'N/A' }})">
                        </div>
                        @endif

                        @if($currentIssue->description)
                        <div class="description">
                            <p>{{ $currentIssue->description }}</p>
                        </div>
                        @endif

                        <div class="published">
                            <span class="label">
                                Published:
                            </span>
                            <span class="value">
                                {{ $currentIssue->publication_date ? $currentIssue->publication_date->format('Y-m-d') :
                                'N/A' }}
                            </span>
                        </div>
                    </div>

                    @if($currentIssue->articles && $currentIssue->articles->count() > 0)
                    <div class="sections">
                        <div class="section">
                            <h2>
                                Research Article
                            </h2>
                            <ul class="cmp_article_list articles">
                                @foreach($currentIssue->articles as $article)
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
                                        </div>

                                        <ul class="galleys_links">
                                            @if($article->pdf_file)
                                            <li>
                                                <a class="obj_galley_link pdf"
                                                    href="{{ route('article.download', $article) }}"
                                                    id="article-{{ $article->id }}-galley"
                                                    aria-labelledby="article-{{ $article->id }}-galley article-{{ $article->id }}">
                                                    PDF
                                                </a>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                            <br>
                            <a href="{{ route('articles') }}" class="read_more">
                                View All Articles
                            </a>
                        </div>

                    </div>
                    @endif
                </div>

            </section>
            @endif



        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection