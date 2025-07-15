@extends('layouts.guest')

@section('title', 'Submissions - International Journal of Intelligent Management and Data Systems ')

@section('content')

<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

        <div class="page page_submissions">
            <!-- Breadcrumbs -->
            <nav class="cmp_breadcrumbs" role="navigation">
                <ol>
                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                        <span class="separator">/</span>
                    </li>
                    <li class="current">
                        <span aria-current="page">
                            Submissions
                        </span>
                    </li>
                </ol>
            </nav>

            <h1>
                Submissions
            </h1>

            @guest
            <div class="cmp_notification">
                <a href="{{ route('login') }}">Login</a> or <a href="{{ route('register') }}">Register</a> to make a submission.
            </div>
            @endguest

            <section class="homepage_about">
                <a id="homepageAbout"></a>
                <h2>Submit Your Article</h2>
                
                <p>
                    We invite researchers, academics, and professionals to submit their original and high-quality 
                    manuscripts to the International Journal of Intelligent Management and Data Systems . 
                    The manuscripts should be submitted by clicking the following link to our 
                    journal Submission Portal
                </p>

                
            </section>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection 