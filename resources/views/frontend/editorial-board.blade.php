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

            @if($editorInChief)
            <p><em><strong>
                <hr class="hr-text" data-content="Editor-in-Chief">
                </strong></em></p>
            <p>
                <strong>{{ $editorInChief->name }}
                    <!-- @if($editorInChief->orcid_link)
                    <a href="{{ $editorInChief->orcid_link }}" target="_blank">
                        <i class="fab fa-orcid"></i> ORCID
                    </a>
                    @endif -->
                    @if($editorInChief->scopus_link)
                    &nbsp;<a href="{{ $editorInChief->scopus_link }}" target="_blank">Scopus</a>&nbsp;
                    @endif
                    @if($editorInChief->website_link)
                    &nbsp;<a href="{{ $editorInChief->website_link }}" target="_blank">Website</a>&nbsp;
                    @endif
                </strong><br>
                {{ $editorInChief->full_affiliation }}<br>

                @if($editorInChief->email)
                <strong>E-mail:</strong> <a href="mailto:{{ $editorInChief->email }}">{{ $editorInChief->email }}</a>
                @endif
            </p>

            @endif
            @if($associateEditors && $associateEditors->count() > 0)
            <hr class="hr-text mt-5" data-content="Associate Editor">
            @foreach($associateEditors as $associateEditor)
            <p>
                <strong>{{ $associateEditor->name }}
                    <!-- @if($associateEditor->orcid_link)
                    <a href="{{ $associateEditor->orcid_link }}" target="_blank">
                        <i class="fab fa-orcid"></i> ORCID
                    </a>
                    @endif -->
                    @if($associateEditor->scopus_link)
                    &nbsp;<a href="{{ $associateEditor->scopus_link }}" target="_blank">Scopus</a>&nbsp;
                    @endif
                    @if($associateEditor->website_link)
                    &nbsp;<a href="{{ $associateEditor->website_link }}" target="_blank">Website</a>&nbsp;
                    @endif
                </strong><br>
                {{ $associateEditor->full_affiliation }}<br>
                @if($associateEditor->specialization)
                <strong>Research Areas:</strong> {{ $associateEditor->specialization }}
                @endif
            </p>
            @endforeach
            @endif
            @if($boardMembers && $boardMembers->count() > 0)
            <hr class="hr-text mt-5 mb-0" data-content="Editorial Board Members">
            @foreach($boardMembers as $member)
            <p>
                <strong>{{ $member->name }}
                    <!-- @if($member->orcid_link)
                    <a href="{{ $member->orcid_link }}" target="_blank">
                        <i class="fab fa-orcid"></i> ORCID
                    </a>
                    @endif -->
                    @if($member->scopus_link)
                    &nbsp;<a href="{{ $member->scopus_link }}" target="_blank">Scopus</a>&nbsp;
                    @endif
                    @if($member->website_link)
                    &nbsp;<a href="{{ $member->website_link }}" target="_blank">Website</a>&nbsp;
                    @endif
                </strong><br>
                {{ $member->full_affiliation }}<br>
                @if($member->specialization)
                <strong>Research Areas:</strong> {{ $member->specialization }}
                @endif
            </p>
            @endforeach
            @endif

            

            <div class="join-section">
                <h3>Join Our Editorial Board</h3>
                <p>We are always seeking to collaborate with leading academics and practitioners.</p>
                <p>If you are interested in contributing to International Journal of Economic and Management</p>
                <p>Decisions as a reviewer or editorial board member, please contact us at <a
                        href="mailto:editorial@ijimds.org">editorial@ijimds.org</a>.</p>
            </div>

        </div><!-- .page -->

    </div><!-- ijmed_cnt_main -->

    @include('components.landing-sidebar')
</div>

@endsection