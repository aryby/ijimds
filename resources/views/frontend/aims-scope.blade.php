@extends('layouts.guest')

@section('title', 'Aims and Scope - IJIMDS')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

        <div class="page_index_journal">

            <section class="homepage_about">
                <a id="homepageAbout"></a>
                <h2>Aims and Scope</h2>
                <p>International Journal of Intelligent Management and Data Systems prioritize methodological rigor, empirical depth, and practical relevance. Whether the results are confirmatory or exploratory, we value well-executed research that delivers clear contributions to both academic theory and managerial practice.</p>
                <p>Our scope includes, but is not limited to, the following key areas:</p>
                
                <div class="row">
                    <div class="col-md-6">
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
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul>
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
                    </div>
                </div>
                
                <p><strong>All submitted work must be original. Any manuscript suspected of plagiarism or academic misconduct will be subject to immediate rejection, and the responsibility lies solely with the author(s).</strong></p>
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection 