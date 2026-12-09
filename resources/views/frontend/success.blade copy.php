<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AcomTV - Subscription Success</title>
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
            background:
                linear-gradient(rgba(8, 11, 20, .76), rgba(8, 11, 20, .76)),
                url("https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=1800&q=85") center/cover fixed;
            display: grid;
            place-items: center;
            padding: 28px 14px;
        }

        .success-shell {
            width: min(980px, 100%);
            background: rgba(255, 255, 255, .96);
            border: 1px solid rgba(255, 255, 255, .5);
            border-radius: 8px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .success-hero {
            color: #fff;
            padding: 34px;
            background:
                radial-gradient(circle at 15% 10%, rgba(247, 183, 51, .4), transparent 28%),
                linear-gradient(135deg, var(--brand), #121826);
        }

        .brand-mark {
            width: 44px;
            height: 44px;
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
            padding: .45rem .75rem;
            border-radius: 999px;
            color: #d1fae5;
            background: rgba(18, 184, 134, .14);
            border: 1px solid rgba(209, 250, 229, .25);
            font-weight: 900;
            font-size: .88rem;
        }

        .success-title {
            margin: 18px 0 10px;
            font-size: clamp(2rem, 5vw, 3.2rem);
            line-height: 1;
            font-weight: 950;
            letter-spacing: 0;
        }

        .success-copy {
            max-width: 720px;
            color: rgba(255, 255, 255, .78);
            line-height: 1.75;
            margin: 0;
        }

        .success-body {
            padding: 34px;
        }

        .detail-card {
            height: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(17, 24, 39, .07);
            padding: 22px;
        }

        .detail-label {
            color: var(--muted);
            font-size: .82rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .35rem;
        }

        .detail-value {
            color: var(--ink);
            font-size: 1.05rem;
            font-weight: 900;
            overflow-wrap: anywhere;
        }

        .pin-box {
            padding: 18px;
            border-radius: 8px;
            background: var(--soft);
            border: 1px dashed rgba(229, 9, 20, .28);
        }

        .pin-value {
            display: block;
            color: var(--brand);
            font-size: clamp(1.55rem, 4vw, 1.25rem);
            line-height: 1;
            font-weight: 950;
            letter-spacing: .04em;
        }

        .copy-text{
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
    </style>
</head>

<body>
    <main class="success-shell" id="successDetails">
        <section class="success-hero">
            <div class="d-flex align-items-center gap-3">
                <span class="brand-mark"><i class="bi bi-play-fill"></i></span>
                <strong class="fs-4">AcomTV</strong>
            </div>
            <div class="success-badge mt-4">
                <i class="bi bi-check-circle-fill"></i>
                Subscription Activated
            </div>
            <h1 class="success-title">You are ready to stream.</h1>
            <p class="success-copy">Your AcomTV subscription is active. Save these login details and use the domain
                below to access your service.</p>
        </section>

        <section class="success-body">
            @if (session('success'))
                <div class="alert alert-success fw-bold">{{ session('success') }}</div>
            @endif

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="detail-card">
                        <h2 class="h4 fw-bold mb-4">Plan Details</h2>
                        <div class="mb-3">
                            <div class="detail-label">Plan</div>
                            <div class="detail-value">{{ data_get($plan, 'name', 'AcomTV Plan') }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="detail-label">Billing Cycle</div>
                            <div class="detail-value">
                                {{ str_replace('_', ' ', data_get($subscription, 'billing_cycle', '-')) }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="detail-label">Amount</div>
                            <div class="detail-value">
                                ${{ number_format((float) data_get($subscription, 'amount', 0), 2) }}
                                {{ data_get($subscription, 'currency', 'USD') }}</div>
                        </div>
                        <div>
                            <div class="detail-label">Subscription ID</div>
                            <div class="detail-value">{{ data_get($subscription, 'paypal_subscription_id', '-') }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="detail-card">
                        <h2 class="h4 fw-bold mb-4">Your Login Details</h2>
                        <div class="mb-3">
                            <div class="detail-label">Email</div>
                            <div class="detail-value">{{ data_get($user, 'email', '-') }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="detail-label">Phone</div>
                            <div class="detail-value">{{ data_get($user, 'mobile', '-') }}</div>
                        </div>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="pin-box">
                                    <div class="detail-label">Login PIN</div>
                                    <span class="pin-value copy-text" title="Copy Text"
                                        data-copy="{{ data_get($user, 'login_pin', '-') }}">{{ data_get($user, 'login_pin', '-') }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="pin-box">
                                    <div class="detail-label">App PIN</div>
                                    <span class="pin-value copy-text" title="Copy Text"
                                        data-copy="{{ data_get($user, 'login_pin', '-') }}">{{ data_get($user, 'login_pin_app', '-') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Access Domain</div>
                        <div class="detail-value">
                            <span class="copy-text" title="Copy Text" data-copy="{{ $domain }}"
                                style="cursor:pointer; color:blue; text-decoration:underline;">
                                {{ $domain }}
                            </span>
                        </div>
                    </div>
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
                "AcomTV Subscription Details",
                "Plan: {{ data_get($plan, 'name', 'AcomTV Plan') }}",
                "Billing Cycle: {{ data_get($subscription, 'billing_cycle', '-') }}",
                "Amount: ${{ number_format((float) data_get($subscription, 'amount', 0), 2) }} {{ data_get($subscription, 'currency', 'USD') }}",
                "Email: {{ data_get($user, 'email', '-') }}",
                "Phone: {{ data_get($user, 'mobile', '-') }}",
                "Login PIN: {{ data_get($user, 'login_pin', '-') }}",
                "App PIN: {{ data_get($user, 'login_pin_app', '-') }}",
                "Domain: {{ $domain }}",
            ].join("\n");

            const blob = new Blob([details], {
                type: "text/plain"
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.href = url;
            link.download = "acomtv-subscription-details.txt";
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        });
    </script>
    <script>
        document.querySelectorAll('.copy-text').forEach(item => {

            item.addEventListener('click', function() {

                let text = this.getAttribute('data-copy');

                navigator.clipboard.writeText(text);

                // Optional alert
                alert('Copied: ' + text);
            });

        });
    </script>
</body>

</html>
