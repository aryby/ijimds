@extends('layouts.guest')

@section('title', 'Editorial Board - IJIMDS')

@section('content')
<style>
    .ijmed_cnt_main p {
    line-height: 1rem;
    margin: 1rem 0;
    }
    .hr-text {
        line-height: 0.2em;
        position: relative;
        outline: 0;
        border: 0;
        color: black;
        text-align: left;
        height: 1.2em;
        opacity: .5;

        &:before {
            content: '';
            background: linear-gradient(to right, transparent, #818078, transparent);
            position: absolute;
            left: 0;
            top: 50%;
            width: 40%;
            height: 1px;
        }

        &:after {
            content: attr(data-content);
            position: relative;
            display: inline-block;
            color: black;
            padding: 0 .5em;
            line-height: 1.2em;
            color: #818078;
            background-color: #fcfcfa;
        }
    }
</style>
<div class="ijmed_cnt_content has_sidebar">
    <div class="ijmed_cnt_main" role="main">
        <a id="pkp_content_main"></a>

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
                        EDITORIAL BOARD
                    </span>
                </li>
            </ol>
        </nav>

        <div class="page">
            <h1 class="page_title">EDITORIAL BOARD</h1>

            <!-- Editor-in-Chief -->
            <p><em><strong>
                <hr class="hr-text" data-content="Editor-in-Chief">
                </strong></em></p>
            <p>
                <strong>Nassera Habbat
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Hassan I University of Settat, Morocco<br>
                <strong>E-mail:</strong> <a href="mailto:editorial@ijimds.org">editorial@ijimds.org</a>
            </p>

            <!-- Associate Editor -->
            <hr class="hr-text mt-5" data-content="Associate Editor">
            <p>
                <strong>Hicham Nouri
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Hassan II University of Casablanca, Morocco<br>
            </p>

            <!-- International Board Members -->
            <hr class="hr-text mt-5 mb-0" data-content="International Board Members">
            
            <p>
                <strong>Mohamed Nouri
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Sultan Moulay Slimane University, Morocco<br>
            </p>

            <p>
                <strong>Fatima Ezzahraa Ben Bouazza
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Hassan I University of Settat, Morocco<br>
            </p>

            <p>
                <strong>Bommisetti Ravi Kumar
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Maris Stella College, India<br>
            </p>

            <p>
                <strong>Meriem HOUMER
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Ibn Zohr University, Morocco<br>
            </p>

            <p>
                <strong>Zahra BERRADI
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Abdelmalek Essaadi University, Morocco<br>
            </p>

            <p>
                <strong>Lamyae BENNIS
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Sidi Mohamed Ben Abdellah University, Morocco<br>
            </p>

            <p>
                <strong>Houda Anoun
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Hassan II University, Morocco<br>
            </p>

            <p>
                <strong>Naoufal Rouky
                    <a href="#" target="_blank">Scopus</a>&nbsp;
                    <a href="#" target="_blank">Website</a>&nbsp;
                </strong><br>
                Hassan I University of Settat, Morocco<br>
            </p>

            <div class="join-section">
                <h3>Join Our Editorial Board</h3>
                <p>We are always seeking to collaborate with leading academics and practitioners.</p>
                <p>If you are interested in contributing to International Journal of Intelligent Management and Data Systems as a reviewer or editorial board member, please contact us at <a href="mailto:editorial@ijimds.org">editorial@ijimds.org</a>.</p>
                
                <div class="text-center mt-3">
                    <a href="mailto:editorial@ijimds.org" class="cmp_button">
                        Join Us
                    </a>
                </div>
            </div>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection