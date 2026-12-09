@extends('frontend.layout')
@section('main')
    <div id="home" class="carousel slide hero-slider" data-bs-ride="carousel" data-bs-touch="true">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#home" data-bs-slide-to="0" class="active" aria-current="true"
                aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#home" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#home" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active slide-one">
                <div class="container hero-content">
                    <div class="hero-copy-block">
                        <span class="eyebrow"><i class="bi bi-stars"></i> Premium OTT Streaming Platform</span>
                        <h1 class="hero-title">{{ env('APP_NAME') }} streaming built for global audiences.</h1>
                        <p class="hero-copy">Launch a polished OTT experience with 1,000+ movies, original series, live
                            channels and TV shows, optimized for viewers across the United States and international
                            markets.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#packages" class="btn btn-brand btn-lg px-4">View Plans</a>
                            <a href="#contact" class="btn btn-outline-light btn-lg px-4">Talk to Sales</a>
                        </div>
                        <div class="hero-stats">
                            <div class="stat-pill"><strong>1K+</strong><span>Movies & Shows</span></div>
                            <div class="stat-pill"><strong>250+</strong><span>Live Channels</span></div>
                            <div class="stat-pill"><strong>4K</strong><span>Ready Playback</span></div>
                        </div>
                    </div>
                </div>
                <div class="hero-visual" aria-hidden="true">
                    <div class="stream-widget">
                        <div class="stream-thumb"></div>
                        <div class="stream-row"><span></span></div>
                        <div class="stream-meta"><span>Now Streaming</span><span>4K</span></div>
                    </div>
                    <div class="stream-widget">
                        <div class="stream-meta"><span>Live Channels</span><span>250+</span></div>
                        <div class="stream-row"><span></span></div>
                    </div>
                </div>
            </div>
            <div class="carousel-item slide-two">
                <div class="container hero-content">
                    <div class="hero-copy-block">
                        <span class="eyebrow"><i class="bi bi-broadcast"></i> Live TV, Sports and News</span>
                        <h1 class="hero-title">A premium alternative to traditional cable.</h1>
                        <p class="hero-copy">Bring live entertainment, breaking news, sports, family programming and
                            on-demand content together in a refined OTT product.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#services" class="btn btn-brand btn-lg px-4">Explore Services</a>
                            <a href="#packages" class="btn btn-outline-light btn-lg px-4">Compare Plans</a>
                        </div>
                    </div>
                </div>
                <div class="hero-visual" aria-hidden="true">
                    <div class="stream-widget">
                        <div class="stream-thumb"></div>
                        <div class="stream-row"><span></span></div>
                        <div class="stream-meta"><span>Sports Live</span><span>HD</span></div>
                    </div>
                    <div class="stream-widget">
                        <div class="stream-meta"><span>News, TV, Movies</span><span>24/7</span></div>
                        <div class="stream-row"><span></span></div>
                    </div>
                </div>
            </div>
            <div class="carousel-item slide-three">
                <div class="container hero-content">
                    <div class="hero-copy-block">
                        <span class="eyebrow"><i class="bi bi-phone"></i> Smart TV, Mobile and Web</span>
                        <h1 class="hero-title">Stream everywhere your customers watch.</h1>
                        <p class="hero-copy">Deliver smooth access across smart TVs, phones, tablets and browsers with
                            scalable packages and a viewing experience made for international households.</p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="#contact" class="btn btn-brand btn-lg px-4">Request Demo</a>
                            <a href="#packages" class="btn btn-outline-light btn-lg px-4">See Pricing</a>
                        </div>
                    </div>
                </div>
                <div class="hero-visual" aria-hidden="true">
                    <div class="stream-widget">
                        <div class="stream-thumb"></div>
                        <div class="stream-row"><span></span></div>
                        <div class="stream-meta"><span>Smart Devices</span><span>5</span></div>
                    </div>
                    <div class="stream-widget">
                        <div class="stream-meta"><span>Global Access</span><span>Ready</span></div>
                        <div class="stream-row"><span></span></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#home" data-bs-slide="prev"
            aria-label="Previous slide">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#home" data-bs-slide="next"
            aria-label="Next slide">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>

    <section class="trust-band">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="trust-item"><i class="bi bi-globe2"></i> Global-ready streaming</div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="trust-item"><i class="bi bi-shield-check"></i> Secure user experience</div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="trust-item"><i class="bi bi-router"></i> Adaptive HD and 4K</div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="trust-item"><i class="bi bi-clock-history"></i> 24/7 customer support</div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-marquee" aria-label="{{ env('APP_NAME') }} highlights">
        <div class="marquee-track">
            <div class="marquee-group">
                <span><i class="bi bi-play-circle-fill"></i> 1,000+ Movies and Shows</span>
                <span><i class="bi bi-broadcast-pin"></i> Live Channels</span>
                <span><i class="bi bi-phone"></i> Multi-Device Streaming</span>
                <span><i class="bi bi-badge-4k-fill"></i> 4K Ready Playback</span>
                <span><i class="bi bi-headset"></i> 24/7 Support</span>
            </div>
            <div class="marquee-group" aria-hidden="true">
                <span><i class="bi bi-play-circle-fill"></i> 1,000+ Movies and Shows</span>
                <span><i class="bi bi-broadcast-pin"></i> Live Channels</span>
                <span><i class="bi bi-phone"></i> Multi-Device Streaming</span>
                <span><i class="bi bi-badge-4k-fill"></i> 4K Ready Playback</span>
                <span><i class="bi bi-headset"></i> 24/7 Support</span>
            </div>
        </div>
    </section>

    <section id="services" class="section-pad">
        <div class="container">
            <div class="row justify-content-between align-items-end mb-5">
                <div class="col-lg-6 reveal">
                    <div class="section-label">Services</div>
                    <h2 class="section-title">OTT services built for premium markets.</h2>
                </div>
                <div class="col-lg-5 reveal">
                    <p class="section-copy mb-0">From content access to device-friendly playback, {{ env('APP_NAME') }} helps
                        providers deliver a clean, reliable and international-grade viewing experience.</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="service-card p-4">
                        <div class="service-icon"><i class="bi bi-film"></i></div>
                        <h3>On-Demand Library</h3>
                        <p>1,000+ movies and shows across popular categories for households, families and daily
                            entertainment.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="service-card p-4">
                        <div class="service-icon"><i class="bi bi-collection-play"></i></div>
                        <h3>Original Series</h3>
                        <p>Series and episodic content with clear package access and smooth playback for long viewing
                            sessions.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="service-card p-4">
                        <div class="service-icon"><i class="bi bi-tv"></i></div>
                        <h3>Live Channels</h3>
                        <p>Entertainment, sports, news and lifestyle channels organized for a simple TV-like experience.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 reveal">
                    <div class="service-card p-4">
                        <div class="service-icon"><i class="bi bi-headset"></i></div>
                        <h3>Global Support</h3>
                        <p>Fast assistance for activation, plan selection, demos and service questions across time
                            zones.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content-strip section-pad">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 reveal">
                    <div class="section-label">Content</div>
                    <h2 class="section-title">A modern entertainment hub for worldwide viewers.</h2>
                    <p class="section-copy">{{ env('APP_NAME') }} gives subscribers a premium streaming destination without confusing
                        choices. Pick a plan, start streaming and enjoy content on the devices people already use every
                        day.</p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a class="btn btn-brand px-4" href="#packages">Compare Plans</a>
                        <a class="btn btn-outline-dark px-4" href="#contact">Ask Question</a>
                    </div>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="poster-grid">
                        <div class="poster" data-title="Blockbuster Movies"
                            style="background-image:url('https://images.unsplash.com/photo-1512070679279-8988d32161be?auto=format&fit=crop&w=700&q=80')">
                        </div>
                        <div class="poster" data-title="Web Series"
                            style="background-image:url('https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?auto=format&fit=crop&w=700&q=80')">
                        </div>
                        <div class="poster" data-title="Live Channels"
                            style="background-image:url('https://images.unsplash.com/photo-1578022761797-b8636ac1773c?auto=format&fit=crop&w=700&q=80')">
                        </div>
                        <div class="poster" data-title="TV Shows"
                            style="background-image:url('https://images.unsplash.com/photo-1551818255-e6e10975bc17?auto=format&fit=crop&w=700&q=80')">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <section id="packages" class="section-pad">
        <div class="container">
            <div class="text-center mx-auto mb-4 reveal" style="max-width: 720px;">
                <div class="section-label">Packages</div>
                <h2 class="section-title">Plans designed for international customers.</h2>
                <p class="section-copy">Clear USD pricing, multi-device access and premium features for homes, families
                    and high-volume streamers.</p>
            </div>

            @php
                $billingOrder = ['monthly', 'quarterly', 'half_yearly', 'yearly'];

                // Collect all unique billing types across all packages
                $allTypes = collect();
                foreach ($packages as $pkg) {
                    $allTypes = $allTypes->merge(collect($pkg['plan_prices'])->keys());
                }
                $allTypes = $allTypes
                    ->unique()
                    ->sortBy(function ($type) use ($billingOrder) {
                        $pos = array_search($type, $billingOrder);
                        return $pos === false ? 999 : $pos;
                    })
                    ->values();

                $defaultGlobalType = $allTypes->contains('monthly') ? 'monthly' : $allTypes->first();
            @endphp

            <div class="text-center mb-5 reveal">
                <div class="billing-toggle" id="globalBillingToggle">
                    @foreach ($allTypes as $type)
                        <button type="button"
                            class="billing-toggle-btn {{ $type === $defaultGlobalType ? 'active' : '' }}"
                            data-type="{{ $type }}" onclick="switchGlobalBilling('{{ $type }}')">
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="row g-4 align-items-stretch" id="packagesGrid">
                @foreach ($packages as $package)
                    @php
                        $planPrices = collect($package['plan_prices']); // Collection keyed by type => Collection of prices
                        $featuresByType = collect($package['features_by_type']); // Collection keyed by type => Collection of features
                        $pkgId = $package['id'];

                        // Build simple price map: type => float price (or null)
                        $priceMap = [];
                        foreach ($planPrices as $type => $prices) {
                            $first = collect($prices)->first();
                            $priceMap[$type] = $first ? (float) $first->price : null;
                        }

                        // Build simple feature map: type => array of feature names
                        $featureMap = [];
                        foreach ($featuresByType as $type => $feats) {
                            $featureMap[$type] = collect($feats)->pluck('name')->all();
                        }

                        $hasDefault = array_key_exists($defaultGlobalType, $priceMap);
                        $initType = $hasDefault
                            ? $defaultGlobalType
                            : $package['default_type'] ?? array_key_first($priceMap);
                    @endphp

                    <div class="col-lg-4 reveal package-col" data-plan-id="{{ $pkgId }}"
                        data-prices='@json($priceMap)' data-features='@json($featureMap)'>
                        <div class="package-card p-4 h-100 d-flex flex-column">

                            <h3>{{ $package['name'] }}</h3>
                            <p class="text-muted" style="font-size:14px; margin-bottom:12px;">
                                {{ $package['short_desc'] }}
                            </p>

                            <div class="price" style="margin-bottom: 8px;">
                                <strong id="price-{{ $pkgId }}">
                                    {{ isset($priceMap[$initType]) ? '$' . number_format($priceMap[$initType], 2) : 'N/A' }}
                                </strong>
                                <span id="period-{{ $pkgId }}">
                                    {{ isset($priceMap[$initType]) ? '/' . str_replace('_', ' ', $initType) : '' }}
                                </span>
                            </div>

                            <ul class="feature-list mt-3 flex-grow-1" id="features-{{ $pkgId }}">
                                @foreach ($featureMap[$initType] ?? [] as $featName)
                                    <li><i class="bi bi-check-circle-fill"></i> {{ $featName }}</li>
                                @endforeach
                            </ul>

                            <button class="btn btn-outline-dark w-100 purchase-btn mt-auto"
                                data-primary-payment-type="{{ $initType }}" data-plan-id="{{ $pkgId }}"
                                {{ !isset($priceMap[$initType]) ? 'disabled' : '' }}>
                                {{ isset($priceMap[$initType]) ? 'Select ' . $package['name'] : 'Not available' }}
                            </button>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> --}}


    <section id="packages" class="section-pad">
        <div class="container">
            <div class="text-center mx-auto mb-4 reveal" style="max-width: 720px;">
                <div class="section-label">Packages</div>
                <h2 class="section-title">Compare every plan at a glance</h2>
                <p class="section-copy">Scroll through the features — the plan names, prices, and actions stay with you.
                </p>
            </div>


            @php
                $billingOrder = ['monthly', 'half_yearly', 'yearly'];

                $allTypes = collect();

                foreach ($packages as $pkg) {
                    $allTypes = $allTypes->merge(collect($pkg['plan_prices'])->keys());
                }

                $allTypes = $allTypes
                    ->filter(fn($type) => in_array($type, $billingOrder))
                    ->unique()
                    ->sortBy(fn($type) => array_search($type, $billingOrder))
                    ->values();

                $defaultGlobalType = $allTypes->contains('monthly') ? 'monthly' : $allTypes->first();

                $tableData = [];

                foreach ($packages as $package) {
                    $priceMap = [];
                    $featureMap = [];

                    foreach ($package['plan_prices'] as $type => $prices) {
                        $priceMap[$type] = collect($prices)
                            ->map(function ($price) use ($package) {
                                $features = collect($package['features_by_price_id'][$price->id] ?? [])
                                    ->pluck('name')
                                    ->values()
                                    ->all();

                                return [
                                    'id' => $price->id,
                                    'price' => (float) $price->price,
                                    'days' => $price->days,
                                    'features' => $features,
                                ];
                            })
                            ->values()
                            ->all();

                        // Features across all pricing tiers of this billing type
                        $featureMap[$type] = collect($priceMap[$type])
                            ->flatMap(fn($price) => $price['features'])
                            ->unique()
                            ->values()
                            ->all();
                    }

                    $tableData[] = [
                        'id' => $package['id'],
                        'name' => $package['name'],
                        'tagline' => $package['short_desc'],
                        'prices' => $priceMap,
                        'features' => $featureMap,
                    ];
                }
            @endphp

            {{-- <div class="text-center mb-5 reveal">
                <div class="billing-toggle" id="globalBillingToggle">
                    @foreach ($allTypes as $type)
                        <button type="button"
                            class="billing-toggle-btn {{ $type === $defaultGlobalType ? 'active' : '' }}"
                            data-type="{{ $type }}" onclick="switchGlobalBilling('{{ $type }}')">
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div id="planComparisonWrapper" class="plan-table-wrapper reveal"></div>

            <script id="planTableData" type="application/json">
                {!! json_encode([
                    'defaultType' => $defaultGlobalType,
                    'packages'    => $tableData,
                ]) !!}
            </script> --}}

            <div class="text-center mb-5 reveal">
                <div class="billing-toggle" id="globalBillingToggle">

                    @if (count($allTypes) > 1)
                    @foreach ($allTypes as $type)
                        <button type="button"
                            class="billing-toggle-btn {{ $type === $defaultGlobalType ? 'active' : '' }}"
                            data-type="{{ $type }}" onclick="switchGlobalBilling('{{ $type }}')">

                            {{ ucfirst(str_replace('_', ' ', $type)) }}

                        </button>
                    @endforeach
                    @endif

                </div>
            </div>

            <div id="planComparisonWrapper" class="plan-table-wrapper reveal"></div>

            <script id="planTableData" type="application/json">
                {!! json_encode([
                    'defaultType' => $defaultGlobalType,
                    'packages' => $tableData,
                ]) !!}
            </script>
        </div>
    </section>

    {{-- JS data + switcher — outside .row, inside section or body --}}
    {{-- <script>
        const PLAN_DATA = {
            @foreach ($packages as $package)
                {{ $package['id'] }}: {
                    prices: {
                        @foreach ($package['plan_prices'] as $type => $prices)
                            '{{ $type }}': '{{ number_format($prices->first()->price, 2) }}',
                        @endforeach
                    },
                    features: {
                        @foreach ($package['features_by_type'] as $type => $feats)
                            '{{ $type }}': [
                                @foreach ($feats as $feat)
                                    '{{ addslashes($feat['name']) }}',
                                @endforeach
                            ],
                        @endforeach
                    }
                },
            @endforeach
        };

        function switchPlan(pkgId, type) {
            const data = PLAN_DATA[pkgId];
            if (!data) return;

            // Update price + period
            document.getElementById('price-' + pkgId).textContent =
                '$' + (data.prices[type] || '0.00');
            document.getElementById('period-' + pkgId).textContent =
                '/' + type.replace(/_/g, ' ');

            // Update features list
            const list = document.getElementById('features-' + pkgId);
            const feats = data.features[type] || [];
            list.innerHTML = feats.length ?
                feats.map(name =>
                    `<li><i class="bi bi-check-circle-fill"></i>${name}</li>`
                ).join('') :
                `<li style="color:#94a3b8; font-size:13px;">No features for this plan.</li>`;

            // Update active tab
            document.querySelectorAll('#tabs-' + pkgId + ' .pkg-tab')
                .forEach(t => t.classList.toggle('active', t.dataset.type === type));

            // Update purchase button's payment type
            const btn = document.querySelector(`[data-plan-id="${pkgId}"]`);
            if (btn) btn.dataset.primaryPaymentType = type;
        }
    </script> --}}

    <script>
        const tableData = JSON.parse(
            document.getElementById('planTableData').textContent
        );

        const PLAN_DATA = tableData.packages;


        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }

        function switchGlobalBilling(type) {

            // Update active billing tab
            document.querySelectorAll('#globalBillingToggle .billing-toggle-btn')
                .forEach(button => {
                    button.classList.toggle(
                        'active',
                        button.dataset.type === type
                    );
                });

            // renderComparisonTable(type);
            renderPlanTable(type);
        }

        // Render default billing duration
        document.addEventListener('DOMContentLoaded', function() {

            switchGlobalBilling(tableData.defaultType);

        });
    </script>
    <style>
        .pkg-tabs {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .pkg-tab {
            padding: 4px 13px;
            border-radius: 99px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
        }

        .pkg-tab:hover {
            border-color: #10b981;
            color: #059669;
        }

        .pkg-tab.active {
            background: #059669;
            border-color: #059669;
            color: #fff;
        }
    </style>

    <section id="contact" class="content-strip section-pad">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5 reveal">
                    <div class="contact-panel">
                        <div>
                            <div class="section-label text-white">Contact</div>
                            <h2 class="section-title mb-3">Bring {{ env('APP_NAME') }} to your market.</h2>
                            <p>Share your requirements and our team will contact you with package details, activation
                                support and a personalized demo.</p>
                        </div>
                        <div>
                            <div class="contact-line"><i class="bi bi-telephone-fill"></i> {{ env('PHONENUMBER') }}</div>
                            <div class="contact-line"><i class="bi bi-envelope-fill"></i> {{ env('SALES_EMAIL') }}</div>
                            <div class="contact-line"><i class="bi bi-geo-alt-fill"></i> United States and global
                                service</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 reveal">
                    <form class="contact-box p-4 p-md-5" id="contactForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" id="name"
                                    placeholder="Your name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-bold">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" id="phone"
                                    placeholder="+1 (555) 123-4567" required>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" id="email"
                                    placeholder="you@example.com" required>
                            </div>
                            <div class="col-12">
                                <label for="message" class="form-label fw-bold">Message</label>
                                <textarea class="form-control" name="message" id="message" rows="5"
                                    placeholder="Tell us about your market, audience size or launch timeline"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-brand btn-lg px-5">Submit Form</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <div class="custom-alert" id="customAlert" role="status" aria-live="polite">
        <div class="alert-card">
            <i class="bi bi-check-circle-fill"></i>
            <div>
                <strong id="alertTitle">Success</strong>
                <div id="alertMessage">Your request has been received.</div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById("contactForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const form = e.target;

            let formData = new FormData(form);

            fetch("/submit-enquiry", {
                    method: "POST",
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        const name = document.getElementById("name").value || "Customer";
                        showAlert("Success", "Thank you " + name + ", AcomTV team will contact you soon.");
                        form.reset();
                    } else {
                        showAlert("Error", "Something went wrong!");
                    }
                })
                .catch(err => {
                    console.error(err);
                    showAlert("Error", "Server error!");
                });
        });
    </script>
@endsection
