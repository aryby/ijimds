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
                <p>The International Journal of Intelligent Management and Data Systems invites submissions of original research articles, review papers, and case studies focusing on the following areas:</p>
                
                <p>We welcome submissions in, but not limited to, the following fields:</p>
                
                <ul>
                    <li>Data Management and Analytics</li>
                    <li>Information Systems and Digital Infrastructure</li>
                    <li>Digital Transformation and Innovation</li>
                    <li>Knowledge Management and Organizational Learning</li>
                    <li>Artificial Intelligence for Information Management</li>
                    <li>Business Intelligence and Decision Support Systems</li>
                    <li>Social and Organizational Aspects of Information Use</li>
                    <li>Information Policy and Governance</li>
                    <li>Operations and Process Management</li>
                    <li>Consumer Behavior and Marketing Information Systems</li>
                    <li>Sustainability in Information Management</li>
                    <li>Societal Impacts of Information Management</li>
                    <li>Behavioral Economics and Behavioral Finance</li>
                    <li>Derivatives and Structured Financial Products</li>
                    <li>Economic Theory and Applications</li>
                    <li>Entrepreneurship and Business Innovation</li>
                    <li>Financial Management and Risk Analysis</li>
                    <li>Human Resource Management and Organizational Behavior</li>
                    <li>Insurance Markets and Risk Coverage</li>
                    <li>International Economics and Global Trade</li>
                    <li>Strategic Management and Leadership</li>
                    <li>Market Finance and Capital Markets</li>
                    <li>Marketing Strategies and Consumer Behavior</li>
                    <li>Risk Assessment and Risk Management</li>
                    <li>Artificial Intelligence & Emerging Technologies in economic and management</li>
                </ul>

                <div class="mt-4">
                    <h3>Submit Your Article</h3>
                    <p>We invite researchers, academics, and professionals to submit their original and high-quality manuscripts to the International Journal of Intelligent Management and Data Systems. The manuscripts should be submitted by clicking the following link to our journal Submission Portal:</p>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('register') }}" class="button-home">
                            Submit your article Now!
                        </a>
                    </div>
                </div>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>
                        
@endsection 