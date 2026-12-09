<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buggi IPTV - Subscription Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --ink: #111827;
            --muted: #667085;
            --brand: #e50914;
            --gold: #f7b733;
            --teal: #12b886;
            --soft: #f7f8fb;
            --line: rgba(17, 24, 39, .1);
            --shadow: 0 24px 70px rgba(17, 24, 39, .18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background: #f5f6f8;
            padding: 0;
        }

        .success-shell {
            width: 100%;
            min-height: 100vh;
            background: #f5f6f8;
            border: 0;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
        }

        .success-hero {
            color: #fff;
            padding: 22px clamp(18px, 6vw, 72px);
            background:
                radial-gradient(circle at 15% 10%, rgba(247, 183, 51, .4), transparent 28%),
                linear-gradient(135deg, var(--brand), #121826);
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            display: inline-grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(135deg, var(--brand), var(--gold));
            border-radius: 8px;
            box-shadow: 0 12px 25px rgba(229, 9, 20, .25);
        }

        .success-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .25rem .55rem;
            border-radius: 999px;
            color: #d1fae5;
            background: rgba(18, 184, 134, .14);
            border: 1px solid rgba(209, 250, 229, .25);
            font-weight: 900;
            font-size: .68rem;
        }

        .success-title {
            margin: 10px 0 6px;
            font-size: clamp(1.45rem, 3.5vw, 2.05rem);
            line-height: 1;
            font-weight: 950;
            letter-spacing: 0;
        }

        .success-copy {
            max-width: 720px;
            color: rgba(255, 255, 255, .78);
            line-height: 1.4;
            font-size: .85rem;
            margin: 0;
        }

        .success-body {
            width: min(1120px, calc(100% - 36px));
            margin: 0 auto;
            padding: 18px 0 22px;
        }

        .detail-card {
            height: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 8px 18px rgba(17, 24, 39, .05);
            padding: 12px 14px;
        }

        .detail-label {
            color: var(--muted);
            font-size: .62rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .15rem;
        }

        .detail-value {
            color: var(--ink);
            font-size: .86rem;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .pin-box {
            padding: 9px 10px;
            border-radius: 8px;
            background: var(--soft);
            border: 1px dashed rgba(229, 9, 20, .28);
        }

        .pin-value {
            display: block;
            color: var(--brand);
            font-size: clamp(1rem, 2.4vw, 1.22rem);
            line-height: 1;
            font-weight: 950;
            letter-spacing: .04em;
        }

        .copy-text {
            cursor: pointer;
            color: var(--brand);
            text-decoration: underline;
        }


        .btn-brand {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
            font-weight: 900;
            border-radius: 8px;
        }

        .btn-brand:hover {
            background: #ad0710;
            border-color: #ad0710;
            color: #fff;
        }

        .btn-outline-dark {
            border-radius: 8px;
            font-weight: 900;
        }

        .h4 {
            font-size: .95rem;
        }

        .fs-4 {
            font-size: .95rem !important;
        }

        .mb-3 {
            margin-bottom: .45rem !important;
        }

        .mb-4 {
            margin-bottom: .65rem !important;
        }

        .mt-4 {
            margin-top: .6rem !important;
        }

        .g-4,
        .gy-4 {
            --bs-gutter-y: .75rem;
        }

        .g-4,
        .gx-4 {
            --bs-gutter-x: .75rem;
        }

        .action-row .btn {
            padding-top: .55rem;
            padding-bottom: .55rem;
            font-size: .9rem;
        }

        .alert {
            padding: .55rem .75rem;
            margin-bottom: .75rem;
            font-size: .86rem;
        }

        .success-hero .gap-3 {
            gap: .55rem !important;
        }

        .pin-box .detail-label {
            margin-bottom: .35rem;
        }

        .detail-card .row.g-3 {
            --bs-gutter-x: .55rem;
            --bs-gutter-y: .55rem;
        }

        @media (max-width: 575px) {
            body {
                display: block;
            }

            .success-hero,
            .success-body {
                width: 100%;
                padding: 16px;
            }
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .success-shell {
                box-shadow: none;
                border: 0;
            }

            .action-row {
                display: none !important;
            }
        }


        .credential-row {
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
        }

        .credential-value {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .credential-value .detail-value {
            font-size: 1rem;
            color: #1d4ed8;
        }

        .copy-btn {
            white-space: nowrap;
            border-radius: 7px;
            font-weight: 700;
        }

        .app-download-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            padding: 18px;
            border: 1px solid rgba(229, 9, 20, .15);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 18px rgba(17, 24, 39, .05);
        }

        .app-download-card h3 {
            margin: 0 0 5px;
            font-size: 1rem;
            font-weight: 900;
        }

        .app-download-card p {
            margin: 0;
            color: var(--muted);
            font-size: .9rem;
        }

        .btn-playstore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            background: #168038;
            border: 1px solid #168038;
            color: #fff;
            text-decoration: none;
            font-weight: 800;
            white-space: nowrap;
        }

        .btn-playstore:hover {
            background: #11652c;
            border-color: #11652c;
            color: #fff;
        }

        @media (max-width: 575px) {
            .credential-value {
                align-items: flex-start;
            }

            .credential-value .detail-value,
            .credential-value .pin-value {
                width: 100%;
            }

            .copy-btn {
                width: 100%;
            }

            .app-download-card {
                align-items: stretch;
            }

            .btn-playstore {
                justify-content: center;
                width: 100%;
            }
        }

        .modern-success-alert {
            position: relative;
            display: flex;
            align-items: center;
            gap: 14px;

            padding: 16px 18px;
            margin-bottom: 18px;

            border-radius: 14px;

            background:
                linear-gradient(135deg,
                    rgba(18, 184, 134, .12),
                    rgba(18, 184, 134, .04));

            border: 1px solid rgba(18, 184, 134, .22);

            overflow: hidden;

            box-shadow:
                0 10px 30px rgba(18, 184, 134, .08);
        }

        .success-icon {
            width: 54px;
            height: 54px;

            flex-shrink: 0;

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(135deg, #12b886, #0ca678);

            color: #fff;

            font-size: 1.4rem;

            box-shadow:
                0 12px 24px rgba(18, 184, 134, .25);
        }

        .success-content h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 900;
            color: #0f172a;
        }

        .success-content p {
            margin: 3px 0 0;
            color: #64748b;
            font-size: .88rem;
        }

        .success-glow {
            position: absolute;
            top: -40px;
            right: -40px;

            width: 120px;
            height: 120px;

            border-radius: 50%;

            background:
                radial-gradient(circle,
                    rgba(18, 184, 134, .18),
                    transparent 70%);
        }



        /* demo minutes alert  */
        /* Free Demo Minutes Highlight */
        .demo-minutes-alert {
            position: relative;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 22px 25px;
            margin-bottom: 22px;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(120deg, #fff8df, #fff0bd, #fff9e8);
            border: 1px solid #f5cf62;
            box-shadow: 0 5px 18px rgba(218, 165, 32, 0.12);
        }

        .demo-minutes-alert::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 5px;
            background: #f0ad00;
        }

        .demo-minutes-icon {
            width: 58px;
            height: 58px;
            min-width: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: linear-gradient(135deg, #ffb800, #f08b00);
            color: #fff;
            font-size: 27px;
            box-shadow: 0 5px 12px rgba(240, 139, 0, 0.25);
        }

        .demo-minutes-content {
            flex: 1;
        }

        .demo-tag {
            display: inline-block;
            background: #fff0b8;
            color: #a76500;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 5px 10px;
            border-radius: 20px;
            margin-bottom: 7px;
        }

        .demo-minutes-content h4 {
            font-size: 17px;
            font-weight: 800;
            color: #754600;
            margin: 0 0 6px;
        }

        .demo-minutes-content p {
            font-size: 13px;
            color: #795b27;
            margin: 0;
            line-height: 1.6;
        }

        .demo-minutes-badge {
            min-width: 110px;
            text-align: center;
            padding: 10px 14px;
            background: #fff;
            border: 1px dashed #e5ad23;
            border-radius: 12px;
            color: #a76500;
        }

        .demo-minutes-badge strong {
            display: block;
            font-size: 34px;
            font-weight: 900;
            line-height: 1.1;
        }

        .demo-minutes-badge span {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        /* Mobile Responsive */
        @media (max-width: 576px) {
            .demo-minutes-alert {
                gap: 12px;
                padding: 16px 14px;
                flex-wrap: wrap;
            }

            .demo-minutes-icon {
                width: 45px;
                height: 45px;
                min-width: 45px;
                font-size: 22px;
            }

            .demo-minutes-content {
                flex: 1;
                min-width: 180px;
            }

            .demo-minutes-content h4 {
                font-size: 14px;
            }

            .demo-minutes-content p {
                font-size: 12px;
            }

            .demo-minutes-badge {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                padding: 8px;
            }

            .demo-minutes-badge strong {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <main class="success-shell" id="successDetails">
        <section class="success-hero">
            <div class="d-flex align-items-center gap-3">
                <span class="brand-mark"><i class="bi bi-play-fill"></i></span>
                <strong class="fs-4">Buggi IPTV</strong>
            </div>
            <div class="success-badge mt-4">
                <i class="bi bi-check-circle-fill"></i>
                Account Created Successfully
            </div>
            <h1 class="success-title">You are ready to stream.</h1>
            <p class="success-copy">Your Buggi IPTV account has been created successfully. Your password and other login
                credentials have been sent to your registered email address. Save the details below for easy access.</p>
        </section>

        <section class="success-body">
            {{-- <div class="alert alert-success fw-bold">{{ session('success') }}</div> --}}
            {{-- <div class="alert alert-success fw-bold">🎉 Account Created Successfully Successfully</div> --}}

            <div class="modern-success-alert">
                <div class="success-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>

                <div class="success-content">
                    <h5>Account Created Successfully!</h5>
                    <p>
                        Your account is ready. We have sent your password and other login credentials
                        to your registered email address. Please check your inbox (and spam folder).
                    </p>
                </div>

                <div class="success-glow"></div>
            </div>


            <!-- Free Demo Minutes Alert -->
            <div class="demo-minutes-alert">
                <div class="demo-minutes-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div class="demo-minutes-content">
                    <span class="demo-tag">
                        <i class="bi bi-gift-fill me-1"></i> FREE BONUS
                    </span>

                    <h4>Congratulations! You Got {{ $minutes }} Free Demo Minutes</h4>

                    <p>
                        Enjoy <strong>{{ $minutes }} minutes of free streaming</strong> with your
                        free plan. Your demo minutes are ready to use.
                        Start streaming and experience Buggi IPTV!
                    </p>
                </div>

                <div class="demo-minutes-badge">
                    <strong>{{ $minutes }}</strong>
                    <span>MINUTES FREE</span>
                </div>
            </div>


            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="detail-card">
                        <h2 class="h4 fw-bold mb-4">Plan Details</h2>
                        <div class="mb-3">
                            <div class="detail-label">Plan</div>
                            <div class="detail-value">{{ data_get($plan, 'name', 'Buggi IPTV Plan') }}</div>
                        </div>
                        {{-- <div class="mb-3">
                            <div class="detail-label">Billing Cycle</div>
                            <div class="detail-value">
                                {{ strtoupper(str_replace('_', ' ', data_get($subscription, 'billing_cycle', '-'))) }}
                            </div>
                        </div> --}}
                        <div class="mb-3">
                            <div class="detail-label">Amount</div>
                            <div class="detail-value">
                                ${{ number_format((float) data_get($subscription, 'amount', 0), 2) }}
                                {{ data_get($subscription, 'currency', 'USD') }}</div>
                        </div>
                        {{-- <div>
                            <div class="detail-label">Subscription ID</div>
                            <div class="detail-value">{{ data_get($subscription, 'paypal_subscription_id', '-') }}</div>
                        </div> --}}
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="detail-card">
                        <h2 class="h4 fw-bold mb-4">Your Login Details</h2>
                        <div class="credential-row mb-3">
                            <div class="detail-label">Service Domain</div>
                            <div class="credential-value">
                                <span class="detail-value copy-text" data-copy="{{ $domain }}">
                                    {{ $domain }}
                                </span>
                                <button type="button" class="btn btn-sm btn-outline-secondary copy-btn"
                                    data-copy="{{ $domain }}" aria-label="Copy service domain">
                                    <i class="bi bi-copy"></i> Copy
                                </button>
                            </div>
                        </div>

                        <div class="credential-row mb-3">
                            <div class="detail-label">TV Login PIN</div>
                            <div class="credential-value">
                                <span class="pin-value copy-text" data-copy="{{ data_get($user, 'login_pin', '-') }}">
                                    {{ data_get($user, 'login_pin', '-') }}
                                </span>
                                <button type="button" class="btn btn-sm btn-outline-secondary copy-btn"
                                    data-copy="{{ data_get($user, 'login_pin', '-') }}" aria-label="Copy TV login PIN">
                                    <i class="bi bi-copy"></i> Copy
                                </button>
                            </div>
                        </div>

                        @if (!empty(data_get($user, 'login_pin_app')))
                            <div class="credential-row mb-3">
                                <div class="detail-label">App Login PIN</div>
                                <div class="credential-value">
                                    <span class="pin-value copy-text"
                                        data-copy="{{ data_get($user, 'login_pin_app') }}">
                                        {{ data_get($user, 'login_pin_app') }}
                                    </span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary copy-btn"
                                        data-copy="{{ data_get($user, 'login_pin_app') }}"
                                        aria-label="Copy app login PIN">
                                        <i class="bi bi-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>


            <div class="app-download-card mt-4">
                <div class="mb-3">
                    <h3>
                        <i class="bi bi-download me-2"></i>
                        Download Buggi IPTV Apps
                    </h3>
                    <p>
                        Choose your device, install the app and use your respective
                        login PIN to sign in.
                    </p>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-3">

                    <!-- Mobile App -->

                    <a href="https://play.google.com/store/apps/details?id=dash.xyzplayers.com" target="_blank"
                        rel="noopener noreferrer" class="btn-playstore">
                        <i class="bi bi-phone"></i>
                        Mobile App
                        <i class="bi bi-google-play ms-1"></i>
                    </a>

                    <!-- TV App -->
                    <a href="https://play.google.com/store/apps/details?id=com.xyzplayers.tvapp" target="_blank"
                        rel="noopener noreferrer" class="btn-playstore">
                        <i class="bi bi-tv"></i>
                        TV App
                        <i class="bi bi-google-play ms-1"></i>
                    </a>

                </div>
            </div>


            <div class="action-row d-flex flex-column flex-sm-row gap-3 mt-4">
                <a href="{{ url('/') }}" class="btn btn-outline-dark btn-lg px-4">
                    <i class="bi bi-arrow-left me-2"></i> Back to Home
                </a>
                <button type="button" class="btn btn-brand btn-lg px-4" id="saveDetails">
                    <i class="bi bi-download me-2"></i> Save Details
                </button>
            </div>
        </section>
    </main>

    <script>
        document.getElementById("saveDetails").addEventListener("click", () => {
            const details = [
                "Buggi IPTV Account Details",
                "Your password and other credentials have been sent to your registered email.",
                "Plan: {{ data_get($plan, 'name', 'Buggi IPTV Plan') }}",
                "Billing Cycle: {{ data_get($subscription, 'billing_cycle', '-') }}",
                "Amount: ${{ number_format((float) data_get($subscription, 'amount', 0), 2) }} {{ data_get($subscription, 'currency', 'USD') }}",
                "Email: {{ data_get($user, 'email', '-') }}",
                "Phone: {{ data_get($user, 'mobile', '-') }}",
                "Login PIN: {{ data_get($user, 'login_pin', '-') }}",
                "App PIN: {{ data_get($user, 'login_pin_app', '-') }}",
                "Domain: {{ $domain }}",
                "Google Play App: https://play.google.com/store/apps/details?id=com.getplaybox.cti",
            ].join("\n");

            const blob = new Blob([details], {
                type: "text/plain"
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.href = url;
            link.download = "buggi-iptv-account-details.txt";
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        });
    </script>
    <script>
        document.querySelectorAll('.copy-text, .copy-btn').forEach(item => {
            item.addEventListener('click', async function(event) {
                // Prevent the copy button's click from triggering any parent handler.
                event.stopPropagation();

                const text = this.getAttribute('data-copy') || this.textContent.trim();

                try {
                    await navigator.clipboard.writeText(text);

                    const button = this.closest('.credential-value')?.querySelector('.copy-btn');
                    if (button) {
                        const original = button.innerHTML;
                        button.innerHTML = '<i class="bi bi-check2"></i> Copied';
                        setTimeout(() => button.innerHTML = original, 1500);
                    }
                } catch (error) {
                    alert('Unable to copy automatically. Please select and copy the value.');
                }
            });
        });
    </script>
</body>

</html>
