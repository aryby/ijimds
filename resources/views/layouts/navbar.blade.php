<nav class="navbar navbar-expand-lg navbar-principale mt-0 pt-0 mb-0 pb-0">
    <div class="ijmed_cnt_content mt-0 pt-0 mb-0 pb-0">


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Centered Navigation Links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link px-0 text-white"
                        href="{{ route('home') }}" style="color: #fff">
                        Home
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link ms-3 dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        About
                    </a>
                    <ul class="dropdown-menu">
                         <li><a class="dropdown-item" href="{{ route('about') }}">About the Journal</a></li>
                        <li><a class="dropdown-item" href="{{ route('aims-scope') }}">Aims and Scope</a></li>
                        <li><a class="dropdown-item" href="{{ route('editorial-board') }}">Editorial Board</a></li>
                        <li><a class="dropdown-item" href="{{ route('abstracting-indexing') }}">Abstracting & indexing</a></li>
                        <li><a class="dropdown-item" href="{{ route('ethical-policies') }}">Ethical Policies</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link ms-3 dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        Browse
                    </a>
                    <ul class="dropdown-menu">
                        {{-- <li><a class="dropdown-item" href="{{ route('articles') }}">Browse</a></li> --}}
                        <li><a class="dropdown-item" href="{{ route('current-issues') }}">Current Issue</a></li>
                        <li><a class="dropdown-item" href="{{ route('issues') }}">Archive / Past Issues</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link ms-3 dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                        Publish with us
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('guide-for-authors') }}">Guide for Authors</a></li>
                        <li><a class="dropdown-item" href="{{ route('call-for-papers') }}">Call for Papers</a></li>
                        <li><a class="dropdown-item" href="{{ route('open-access') }}">Open Access</a></li>
                        <li><a class="dropdown-item" href="{{ route('make-submission') }}">Submit Your Article</a></li>
                    
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link ms-3 text-white"
                        href="{{ route('register') }}">
                        Submit Your Article
                    </a>
                </li>

            </ul>
            
            <!-- search -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item nav-search text-white">
                    <a href="{{ route('articles') }}" class="nav-link ms-3 text-white" style="color: #fff !important">
                        Search
                    </a>
                </li>
            </ul>


        </div>
    </div>
</nav>
