@extends('layouts.guest')

@section('title', 'Abstracting & Indexing - IJIMDS')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

        <div class="page_index_journal">

            <section class="homepage_about">
                <h2>Abstracting &amp; Indexing</h2>
                <p><strong>Indexed in</strong></p>
                <ul>
                    <li><a href="https://www.crossref.org" target="_blank" rel="noopener">Crossref</a></li>
                    <li><a href="https://scholar.google.com" target="_blank" rel="noopener">Google Scholar</a></li>
                    <li><a href="https://www.worldcat.org" target="_blank" rel="noopener">WorldCat</a></li>
                    <li><a href="https://journals.indexcopernicus.com" target="_blank" rel="noopener">Index Copernicus</a></li>
                </ul>

                <p><strong>Under evaluation</strong></p>
                <ul>
                    <li><a href="https://revues.imist.ma" target="_blank" rel="noopener">Portail des Revues Scientifiques Marocaines (PRSM)</a></li>
                    <li><a href="https://doaj.org" target="_blank" rel="noopener">Directory of Open Access Journals (DOAJ)</a></li>
                    <li><a href="https://www.ebsco.com" target="_blank" rel="noopener">EBSCO</a> / <a href="https://www.proquest.com" target="_blank" rel="noopener">ProQuest</a></li>
                    <li><a href="https://www.scopus.com" target="_blank" rel="noopener">Scopus</a></li>
                    <li><a href="https://www.webofscience.com" target="_blank" rel="noopener">Web of Science (ESCI)</a></li>
                </ul>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection


