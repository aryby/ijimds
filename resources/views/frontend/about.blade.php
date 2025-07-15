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

            <h1>About IJIMDS</h1>

            <!-- Journal Overview -->
            <section class="homepage_about">
                <h2>International Journal of Intelligent Management and Data Systems </h2>
                
                <div class="row">
                    <div class="col-md-3">
                        <img src="{{ asset('assets/images/EMD.png') }}" alt="EMD Journal" class="img-fluid"
                            style="width: 100%; max-width: 200px;">
                    </div>
                    <div class="col-md-9">
                        <p><strong>ISSN:</strong> 3009-576X</p>
                        <p><strong>DOI:</strong> https://doi.org/10.62241/ijimds.....</p>

                        <p>
                            The International Journal of Intelligent Management and Data Systems  is a peer-reviewed scientific
                            journal dedicated to advancing academic research and innovative practices in the fields of
                            economics, finance, entrepreneurship, and strategic management. The International Journal of
                            Economic and Management Decisions is published quarterly. Established to foster global
                            collaboration, our journal connects researchers, practitioners, and policymakers across
                            disciplines and continents.
                        </p>
                        <p>
                            The journal is a Gold Open Access journal, online readers don't have to pay any fees. The
                            journal is currently free to the authors, and all Article Processing Charges (APCs) are waived
                            until 31 August 2026.
                        </p>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-4 text-center">
                        <a href="{{ route('issues') }}" class="cmp_button">
                            Browse Current Issue
                        </a>
                    </div>
                    <div class="col-md-4 text-center">
                        <a href="{{ route('call-for-papers') }}" class="cmp_button">
                            View Call for Papers
                        </a>
                    </div>
                    <div class="col-md-4 text-center">
                        <a href="{{ route('register') }}" class="cmp_button">
                            Make a Submission
                        </a>
                    </div>
                </div>
            </section>

            <!-- Aims and Scope -->
            <section class="homepage_about">
                <h2>Aims and Scope</h2>
                
                <p>
                    The International Journal of Intelligent Management and Data Systems  is committed to publishing
                    high-quality original research articles, both theoretical and applied, across all areas of
                    economics, finance, management, and related disciplines.
                </p>
                <p>
                    Our journal provides a platform for scholars to explore cutting-edge developments, address
                    emerging challenges, and engage in scientific dialogue among academics, researchers, and
                    practitioners worldwide.
                </p>
                <p>
                    We welcome submissions in, but not limited to, the following fields:
                </p>

                <div class="row">
                    <div class="col-md-6">
                        <ul class="pkp_unstyled_list">
                            <li>• Accounting, Control, and Auditing</li>
                            <li>• Financial Markets and Institutions</li>
                            <li>• Banking and Financial Services</li>
                            <li>• Behavioral Economics and Behavioral Finance</li>
                            <li>• Business Intelligence and Data Analytics</li>
                            <li>• Corporate Finance and Investment Strategies</li>
                            <li>• Corporate Social Responsibility (CSR) and Sustainability</li>
                            <li>• Derivatives and Structured Financial Products</li>
                            <li>• Economic Theory and Applications</li>
                            <li>• Entrepreneurship and Business Innovation</li>
                            <li>• Financial Management and Risk Analysis</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="pkp_unstyled_list">
                            <li>• Human Resource Management and Organizational Behavior</li>
                            <li>• Insurance Markets and Risk Coverage</li>
                            <li>• International Economics and Global Trade</li>
                            <li>• International Finance and Cross-Border Investment</li>
                            <li>• Islamic Finance and Ethical Investment</li>
                            <li>• Strategic Management and Leadership</li>
                            <li>• Market Finance and Capital Markets</li>
                            <li>• Marketing Strategies and Consumer Behavior</li>
                            <li>• Risk Assessment and Risk Management</li>
                            <li>• Artificial Intelligence & Emerging Technologies in economic and management</li>
                        </ul>
                    </div>
                </div>

                <div class="cmp_notification">
                    <strong>Important:</strong> All submitted work must be original. Any manuscript suspected of
                    plagiarism or academic misconduct will be subject to immediate rejection, and the responsibility
                    lies solely with the author(s).
                </div>
            </section>


        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection