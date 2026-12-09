<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="navbar-brand d-flex align-items-center text-white mb-3" href="{{ route('home') }}">
                    {{-- <span class="brand-mark"><i class="bi bi-play-fill"></i></span>
                    Buggi IPTV --}}
                    <img src="{{ asset('frontend/images/logo-80.png') }}" alt="Logo">   
                </a>
                <p>Buggi IPTV provides international OTT streaming services with movies, series, live channels and TV
                    shows for modern digital entertainment brands.</p>
                <div class="mt-3">
                    <a class="social" href="javascript:void(0)" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a class="social" href="javascript:void(0)" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a class="social" href="javascript:void(0)" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h5 class="footer-title">Company</h5>
                <p><a href="{{ route('home') }}#services">Services</a></p>
                <p><a href="{{ route('home') }}#contact">Contact</a></p>
            </div>
            <div class="col-6 col-lg-3">
                <h5 class="footer-title">Features</h5>
                <p>1,000+ Movies and Shows</p>
                <p>Live TV Channels</p>
                <p>Multi-Device Streaming</p>
            </div>
            <div class="col-lg-3">
                <h5 class="footer-title">Need Help?</h5>
                <p>Email: {{env('SITE_EMAIL')}}</p>
                <p>Phone: {{env('PHONENUMBER')}}</p>
                <a class="btn btn-brand px-4" href="#contact">Talk to Sales</a>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
            <p class="mb-0">&copy; 2026 Buggi IPTV. All rights reserved.</p>
            <p class="mb-0">International OTT Streaming Service</p>
        </div>
    </div>
</footer>
