@extends('layouts.guest')

@section('title', 'Open Access - IJIMDS')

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
                            Open Access
                        </span>
                    </li>
                </ol>
            </nav>

            <h1 class="mb-4">Open Access</h1>

            <section class="homepage_about mb-4">
                <h2 class="h4">Open Access Policy</h2>
                <p>
                    This is a <strong>Gold Open Access</strong> journal which means that all content is freely available without charge to the user or their institution. Users are allowed to read, download, copy, distribute, print, search, or link to the full texts of the articles, or use them for any other lawful purpose, without asking prior permission from the publisher or the author. This is in accordance with the Budapest Open Access Initiative (BOAI) definition of open access.
                </p>
            </section>

            <section class="homepage_about mb-4">
                <h2 class="h4">License & Copyright</h2>
                <p>
                    The International Journal of Intelligent Management and Data Systems  applies the <strong>Creative Commons Attribution (CC-BY)</strong> license to published articles. Under this license, authors retain ownership of the copyright for their content, but they allow anyone to download, reuse, reprint, modify, distribute and/or copy the content as long as the original authors and source are cited. Appropriate attribution can be provided by simply citing the original article.
                </p>
            </section>

            <section class="homepage_about">
                <h2 class="h4">Article Processing Charge</h2>
                <p>
                    All articles published in the International Journal of Intelligent Management and Data Systems  are published in Gold Open Access.<br>
                    International Journal of Intelligent Management and Data Systems  does not charge a submission fee, which means there are no charges for rejected articles. The length of an article and figures or supplementary data are not subject to additional fees by the journal.<br>
                    <strong>The journal is currently free to the authors, and all Article Processing Charges (APCs) are waived until 31 August 2026.</strong>
                </p>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection 