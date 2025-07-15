@extends('layouts.guest')

@section('title', 'Call for Papers - IJIMDS')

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
                            Call for Papers
                        </span>
                    </li>
                </ol>
            </nav>

            <h1>Call for Papers</h1>

            <section class="homepage_about">
                <h2>Call for Papers</h2>
                <p>The International Journal of Intelligent Management and Data Systems  (IJIMDS) invites submissions of original research articles, review papers, and case studies focusing on the following areas:</p>
                
                <p>We welcome submissions in, but not limited to, the following fields:</p>
                
                <ul>
                    <li>Accounting, Control, and Auditing</li>
                    <li>Financial Markets and Institutions</li>
                    <li>Banking and Financial Services</li>
                    <li>Behavioral Economics and Behavioral Finance</li>
                    <li>Business Intelligence and Data Analytics</li>
                    <li>Corporate Finance and Investment Strategies</li>
                    <li>Corporate Social Responsibility (CSR) and Sustainability</li>
                    <li>Derivatives and Structured Financial Products</li>
                    <li>Economic Theory and Applications</li>
                    <li>Entrepreneurship and Business Innovation</li>
                    <li>Financial Management and Risk Analysis</li>
                    <li>Human Resource Management and Organizational Behavior</li>
                    <li>Insurance Markets and Risk Coverage</li>
                    <li>International Economics and Global Trade</li>
                    <li>International Finance and Cross-Border Investment</li>
                    <li>Islamic Finance and Ethical Investment</li>
                    <li>Strategic Management and Leadership</li>
                    <li>Market Finance and Capital Markets</li>
                    <li>Marketing Strategies and Consumer Behavior</li>
                    <li>Risk Assessment and Risk Management</li>
                    <li>Artificial Intelligence & Emerging Technologies in economic and management</li>
                                </ul>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
                        </div>
                        
@endsection 