@extends('layouts.guest')

@section('title', 'International Journal of Intelligent Management and Data Systems')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">

        <div class="page_index_journal">

            <section class="homepage_about">
                <div class="row mt-5">
                    <h2 class="mt-0">
                        @if($homePageSettings && $homePageSettings->title)
                            {{ $homePageSettings->title }}
                        @else
                            About the Journal
                        @endif
                    </h2>

                    <div class="col-md-3">
                        {{-- home page image if exit else default --}}
                        @if($homePageSettings && $homePageSettings->image)
                            <img src="{{ asset('storage/'.$homePageSettings->image) }}" alt="IJIMDS Journal" class="img-fluid"
                                style="width: 100%; max-width: 200px;">
                        @else
                            <img src="{{ asset('assets/images/IJIMDS.png') }}" alt="IJIMDS Journal" class="img-fluid"
                                style="width: 100%; max-width: 200px;">
                        @endif
                    </div>
                    <div class="col-md-9 mt-0">
                        <h3>
                            @if($homePageSettings && $homePageSettings->subtitle_1)
                                {{ $homePageSettings->subtitle_1 }}
                            @else
                            International Journal of Intelligent Management and Data Systems
                            @endif
                        </h3>
                        @if($homePageSettings && $homePageSettings->content_1)
                            <p class="mt-0" style="text-align:justify;text-justify:inter-word;">{!! $homePageSettings->content_1 !!}</p>
                        @else

                        <p class="mt-0" style="text-align:justify;text-justify:inter-word;">The International Journal of Intelligent Management and Data Systems is a peer-reviewed, gold open access journal committed to advancing empirically grounded, data-driven research in intelligent management, decision systems, and related interdisciplinary domains. The journal serves as a rigorous platform for publishing high-impact studies that bridge theory and practice through the application of intelligent technologies and advanced data analytics in management contexts.</p>
                        <p style="text-align:justify;text-justify:inter-word;">The journal is a <strong>Gold Open Access</strong> journal, online readers don't have to pay any fees.</p>
                        
                        <p style="text-align:justify;text-justify:inter-word;"><strong>The journal is currently free to the authors, and all Article Processing Charges (APCs) are waived until 31 August 2027.</strong></p>
                        @endif
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <h3>
                            @if ($homePageSettings && $homePageSettings->subtitle_2)
                                {{ $homePageSettings->subtitle_2 }}
                            @else
                            Journal Focus
                            @endif
                        </h3>
                        <p style="text-align:justify;text-justify:inter-word;">
                            @if ($homePageSettings && $homePageSettings->content_2)
                                {!! $homePageSettings->content_2 !!}
                            @else
                                International Journal of Intelligent Management and Data Systems is particularly interested in studies that:
                            @endif
                        </p>
                        {{-- if not exist $homePageSettings->content_2 then show default content --}}
                        @if (!($homePageSettings && $homePageSettings->content_2))
                        <ul style="text-align:justify;text-justify:inter-word;">
                            <li>Utilize robust analytical methods and sound empirical design</li>
                            <li>Demonstrate real-world relevance and application</li>
                            <li>Advance conceptual frameworks through empirical testing</li>
                            <li>Offer practical recommendations for organizations leveraging intelligent systems</li>
                        </ul>
                        @endif
                    </div>
                </div>
            </section>

            @if($currentIssue)
            <section class="current_issue">
                <h2>
                    Latest Publications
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

    {{-- livewire sidebar --}}
    @livewire('frontend.sidebar')
</div>

@endsection