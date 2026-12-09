@php
    // get user id from session or authentication
    $user_id = session('user_id'); // or Auth::id() if using Laravel's authentication
@endphp

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        {{-- <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <span class="brand-mark"><i class="bi bi-play-fill"></i></span>
            Buggi IPTV
        </a> --}}

        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center">
            <img src="{{ asset('frontend/images/logo-80.png') }}" alt="Logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#services">Services</a></li>
                {{-- <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#packages">Packages</a></li> --}}
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
                @if (isset($user_id))
                <li class="nav-item ms-lg-2"><a class="btn btn-brand px-4" href="{{ route('profile') }}">Profile</a>
                </li>    
                @else  
                <li class="nav-item ms-lg-2"><a class="btn btn-brand px-4" href="{{ route('signin') }}">Login</a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</nav>