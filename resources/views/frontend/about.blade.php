@extends('layouts.guest')

@section('title', 'About IJIMDS')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

        <div class="page page_about">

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
                            About
                        </span>
                    </li>
                </ol>
            </nav>

            <h2>About the Journal</h2>

            <!-- Journal Overview -->
            <section class="homepage_about">
                
                <div class="row">
                    <div class="col-md-3">
                        <img src="{{ asset('assets/images/IJIMDS.png') }}" alt="IJIMDS Journal" class="img-fluid"
                            style="width: 100%; max-width: 200px;">
                    </div>
                    <div class="col-md-9">
                        <p>
                            The International Journal of Intelligent Management and Data Systems is a peer-reviewed, gold open access journal committed to advancing empirically grounded, data-driven research in intelligent management, decision systems, and related interdisciplinary domains. The journal serves as a rigorous platform for publishing high-impact studies that bridge theory and practice through the application of intelligent technologies and advanced data analytics in management contexts.
                        </p>
                        {{-- <p>
                            The journal is a Gold Open Access journal, online readers don't have to pay any fees. The journal is currently free to the authors, and all Article Processing Charges (APCs) are waived until 31 August 2027.
                        </p> --}}
                    </div>
                </div>
            </section>

            <!-- Journal Focus -->
            <section class="homepage_about">
                <h2>Journal Focus</h2>
                <p>
                    IJIMDS is particularly interested in studies that:
                </p>
                <ul>
                    <li>Utilize robust analytical methods and sound empirical design</li>
                    <li>Demonstrate real-world relevance and application</li>
                    <li>Advance conceptual frameworks through empirical testing</li>
                    <li>Offer practical recommendations for organizations leveraging intelligent systems</li>
                </ul>
                <p>
                    We encourage submissions that integrate emerging technologies such as machine learning, natural language processing, agent-based modeling, and big data analytics into the management research landscape.
                </p>
            </section>

            <!-- Types of Contributions -->
            <section class="homepage_about">
                <h2>Types of Contributions</h2>
                <p>
                    We welcome a diverse range of research contributions that reflect the evolving nature of intelligent management:
                </p>
                
                <h3>Traditional Research Formats</h3>
                <ul>
                    <li><strong>Original Research Articles:</strong> Empirical studies using quantitative, qualitative, or mixed methods.</li>
                    <li><strong>Theory-Driven Papers:</strong> Conceptual contributions supported by empirical validation.</li>
                    <li><strong>Systematic Reviews and Meta-Analyses:</strong> Comprehensive syntheses using bibliometric or scientometric techniques.</li>
                    <li><strong>Methodological Papers:</strong> Novel or comparative approaches with empirical application.</li>
                    <li><strong>Survey-Based Research:</strong> Large-scale data with rigorous statistical interpretation.</li>
                    <li><strong>Experimental and Quasi-Experimental Studies:</strong> Causal insights in real or simulated environments.</li>
                    <li><strong>Field and Observational Studies:</strong> Rich, contextual investigations from organizational settings.</li>
                    <li><strong>Design Science Research:</strong> Development and evaluation of artifacts in intelligent systems.</li>
                </ul>

                <h3>Alternative Research Formats</h3>
                <ul>
                    <li><strong>Replication Studies:</strong> Reinforcing or challenging existing findings through empirical scrutiny.</li>
                    <li><strong>Evidence-Based Research Opinions:</strong> Theoretical propositions grounded in data.</li>
                    <li><strong>Industry Case Studies:</strong> In-depth analysis of practical implementations of intelligent systems.</li>
                    <li><strong>Longitudinal Studies:</strong> Insights into changes and trends over time.</li>
                    <li><strong>Large-Scale Data Analytics:</strong> High-volume data studies yielding actionable insights.</li>
                    <li><strong>Data-Driven Conceptual Papers:</strong> Frameworks rooted in extensive empirical datasets.</li>
                </ul>

                <p><strong>All submissions must clearly demonstrate:</strong></p>
                <ul>
                    <li>Well-defined research questions and objectives</li>
                    <li>Methodologically sound data collection and analysis</li>
                    <li>Empirical support for conclusions drawn</li>
                    <li>Meaningful contributions to theory and practice</li>
                    <li>Ethical integrity and transparency in research processes</li>
                </ul>
            </section>


        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection