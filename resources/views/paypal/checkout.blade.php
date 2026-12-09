
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Subscribe | XYZ Players</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    
</head>

<body>

<div class="checkout-page">

    <!-- HEADER -->
    <nav class="navbar bg-white border-bottom py-3">
        <div class="container">
            <a href="#" class="navbar-brand fw-bold text-primary fs-4">
                <span class="brand-icon me-2">
                    {{-- <i class="bi bi-play-fill"></i> --}}
                    <img src="{{ asset('frontend/images/logo-80.png') }}" alt="Logo">
                </span>
                XYZ <span class="text-dark">Players</span>
            </a>

            <div class="text-secondary small">
                <i class="bi bi-shield-lock-fill text-success me-1"></i>
                Secure Checkout
            </div>
        </div>
    </nav>

    @if($config['mode'] !== 'live')
        <div class="text-center mt-3">
            <span class="badge text-bg-warning">
                Sandbox Test Mode
            </span>
        </div>
    @endif

    @if($error)

        <div class="container py-5">
            <div class="alert alert-danger mx-auto" style="max-width:550px">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $error }}
            </div>
        </div>

    @else

        <main class="container checkout-container">

            <div class="row g-4 g-lg-5 align-items-center">

                <!-- PLAN INTRODUCTION -->
                <div class="col-lg-6">

                    <span class="text-primary fw-bold small text-uppercase">
                        Welcome to XYZ Players
                    </span>

                    <h1 class="display-5 fw-bold mt-3 mb-3">
                        Enjoy more with
                        <span class="text-primary">XYZ Players.</span>
                    </h1>

                    <p class="text-secondary lh-lg mb-4">
                        Choose your subscription plan and enjoy access
                        to your selected XYZ Players package.
                        Complete your secure payment to get started.
                    </p>

                    <!-- SELECTED PLAN -->
                    <div class="card plan-card border-0 shadow-sm">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-primary small fw-bold">
                                        YOUR SELECTED PLAN
                                    </span>

                                    <h4 class="fw-bold mt-2 mb-0">
                                        {{ $plan['name'] }}
                                    </h4>
                                </div>

                                <div class="plan-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                            </div>

                            <p class="text-secondary small lh-lg">
                                {{ $plan['description'] ?: 'Your selected XYZ Players subscription. Enjoy your plan with secure billing.' }}
                            </p>

                            <div class="d-flex align-items-baseline gap-2 mb-3">
                                <h2 class="fw-bold text-primary mb-0">
                                    {{ $plan['amount'] }}
                                    {{ $plan['currency'] }}
                                </h2>

                                <span class="text-secondary small">
                                    / {{ ucfirst(str_replace('_', ' ', $plan['payment_type'])) }}
                                </span>
                            </div>

                            <hr class="border-light-subtle">

                            <div class="d-flex flex-column gap-3">

                                <div class="d-flex gap-2 align-items-center small">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Secure debit and credit card payment
                                </div>

                                <div class="d-flex gap-2 align-items-center small">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Selected subscription billing interval
                                </div>

                                <div class="d-flex gap-2 align-items-center small">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Secure payment processing by PayPal
                                </div>

                                <div class="d-flex gap-2 align-items-center small">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    Manage your subscription anytime
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- SECURITY INFO -->
                    <div class="security-box mt-4 d-flex gap-3 align-items-start">
                        <i class="bi bi-shield-check fs-3 text-primary"></i>

                        <div>
                            <h6 class="fw-bold mb-1">
                                Your payment is protected
                            </h6>

                            <p class="text-secondary small mb-0">
                                Your card details are securely handled by PayPal
                                and are never stored on our server.
                            </p>
                        </div>
                    </div>

                </div>


                <!-- PAYMENT FORM -->
                <div class="col-lg-6">

                    <div class="card payment-card border-0 shadow">

                        <div class="card-body p-4 p-md-5">

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div>
                                    <span class="text-primary fw-bold small">
                                        CHECKOUT
                                    </span>

                                    <h3 class="fw-bold mt-2 mb-1">
                                        Payment details
                                    </h3>

                                    <p class="text-secondary small mb-0">
                                        Enter your details to continue.
                                    </p>
                                </div>

                                <div class="paypal-brand">
                                    <span class="paypal-p"><i class="bi bi-paypal"></i></span>
                                    PayPal
                                </div>

                            </div>

                            <form id="card-form" novalidate>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Email address
                                    </label>

                                    <input
                                        type="email"
                                        id="email"
                                        class="form-control form-control-lg"
                                        autocomplete="email"
                                        placeholder="you@example.com"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Name on card
                                    </label>

                                    <div id="card-name" class="card-input"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">
                                        Card number
                                    </label>

                                    <div id="card-number" class="card-input"></div>
                                </div>

                                <div class="row g-3">

                                    <div class="col-6">
                                        <label class="form-label fw-semibold small">
                                            Expiry date
                                        </label>

                                        <div id="card-expiry" class="card-input"></div>
                                    </div>

                                    <div class="col-6">
                                        <label class="form-label fw-semibold small">
                                            Security code
                                        </label>

                                        <div id="card-cvv" class="card-input"></div>
                                    </div>

                                </div>

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-lg w-100 mt-4 fw-semibold"
                                    id="pay-button"
                                >
                                    <i class="bi bi-lock-fill me-2"></i>
                                    Subscribe {{ $plan['amount'] }}
                                    {{ $plan['currency'] }}
                                </button>

                                <p
                                    id="msg"
                                    class="msg mt-3"
                                    role="status"
                                    @if(!$cancelled) hidden @endif
                                >
                                    @if($cancelled)
                                        Payment cancelled. You have not been charged.
                                    @endif
                                </p>

                            </form>

                            <div class="text-center mt-4 pt-3 border-top">

                                <div class="text-success small fw-semibold mb-2">
                                    <i class="bi bi-shield-lock-fill me-1"></i>
                                    Encrypted & secure payment
                                </div>

                                <p class="text-secondary small mb-0">
                                    Your payment information is processed securely.
                                    Please review the recurring billing terms before subscribing.
                                </p>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </main>

    @endif

    <!-- FOOTER -->
    <footer class="border-top bg-white py-3 mt-auto">
        <div class="container d-flex flex-wrap justify-content-between gap-2">
            <span class="text-secondary small">
                © {{ date('Y') }} XYZ Players. All rights reserved.
            </span>

            <span class="text-secondary small">
                <i class="bi bi-shield-lock me-1"></i>
                Secure checkout powered by PayPal
            </span>
        </div>
    </footer>

</div>


@if(!$error)

<script>
    window.CARD = @json([
        'ref' => $ref,
        'planId' => $plan['id'],
        'pending_id' => $pendingId
    ])
</script>

<script src="{{ $sdkUrl }}"
    onerror="
        var m = document.getElementById('msg');
        m.hidden = false;
        m.className = 'msg alert alert-danger';
        m.textContent = 'PayPal could not load. Check your internet connection.';
    ">
</script>

<script src="{{ asset('assets/card.js') }}"></script>

@endif

</body>
</html>
