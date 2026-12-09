<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AcomTV - My Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root{
            --brand:#e50914;
            --gold:#f7b733;
            --ink:#111827;
            --muted:#667085;
            --line:rgba(17,24,39,.08);
            --soft:#f5f7fb;
        }

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            min-height:100vh;

            font-family:Inter,system-ui,sans-serif;

            background:#f3f5f9;

            color:var(--ink);
        }

        .profile-shell{
            min-height:100vh;
        }

        .profile-hero{
            padding:28px clamp(18px,6vw,70px);

            background:
                radial-gradient(circle at top left,
                rgba(247,183,51,.3),
                transparent 28%),

                linear-gradient(135deg,
                var(--brand),
                #121826);

            color:#fff;
        }

        .brand{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .brand-icon{
            width:42px;
            height:42px;

            border-radius:12px;

            display:flex;
            align-items:center;
            justify-content:center;

            background:
                linear-gradient(135deg,
                var(--brand),
                var(--gold));

            font-size:1.2rem;
        }

        .hero-title{
            margin:20px 0 8px;

            font-size:2rem;
            font-weight:900;
        }

        .hero-copy{
            margin:0;

            color:rgba(255,255,255,.8);
        }

        .profile-body{
            width:min(1200px,calc(100% - 30px));

            margin:auto;

            padding:24px 0 40px;
        }

        .profile-card{
            background:#fff;

            border-radius:18px;

            border:1px solid var(--line);

            padding:22px;

            height:100%;

            box-shadow:
                0 12px 35px rgba(17,24,39,.05);
        }

        .card-title{
            font-size:1.05rem;
            font-weight:900;
            margin-bottom:18px;
        }

        .detail-label{
            color:var(--muted);

            font-size:.7rem;

            font-weight:900;

            text-transform:uppercase;

            letter-spacing:.08em;

            margin-bottom:5px;
        }

        .detail-value{
            font-size:.95rem;
            font-weight:800;
            color:var(--ink);
        }

        .form-label{
            font-size:.72rem;
            font-weight:900;
            color:var(--muted);
            text-transform:uppercase;
            letter-spacing:.08em;
        }

        .form-control{
            height:52px;

            border-radius:14px;

            border:1px solid #dbe2ea;

            font-weight:700;
        }

        .form-control:focus{
            border-color:var(--brand);

            box-shadow:
                0 0 0 4px rgba(229,9,20,.12);
        }

        .pin-box{
            padding:14px;

            border-radius:14px;

            background:var(--soft);

            border:1px dashed rgba(229,9,20,.22);
        }

        .pin-value{
            color:var(--brand);

            font-size:1.2rem;

            font-weight:900;

            letter-spacing:.05em;
        }

        .btn-brand{
            height:52px;

            border:none;

            border-radius:14px;

            padding:0 22px;

            font-weight:900;

            color:#fff;

            background:
                linear-gradient(135deg,
                var(--brand),
                #b20710);
        }

        .btn-brand:hover{
            color:#fff;

            transform:translateY(-1px);

            box-shadow:
                0 16px 35px rgba(229,9,20,.22);
        }

        .plan-badge{
            display:inline-flex;
            align-items:center;
            gap:8px;

            padding:8px 14px;

            border-radius:999px;

            background:
                linear-gradient(135deg,
                rgba(18,184,134,.14),
                rgba(18,184,134,.05));

            color:#0f766e;

            font-weight:900;

            font-size:.78rem;
        }

        .divider{
            height:1px;
            background:var(--line);
            margin:18px 0;
        }

        @media(max-width:768px){

            .hero-title{
                font-size:1.6rem;
            }

            .profile-card{
                padding:18px;
            }

        }
    </style>
</head>

<body>

    <main class="profile-shell">

        <section class="profile-hero">

            <div class="brand">

                <div class="brand-icon">
                    <i class="bi bi-play-fill"></i>
                </div>

                <strong>AcomTV</strong>

            </div>

            <h1 class="hero-title">
                Welcome {{ data_get($user,'name','User') }}
            </h1>

            <p class="hero-copy">
                Manage your account details and subscription information.
            </p>

        </section>

        <section class="profile-body">

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            <div class="row g-4">

                <!-- LEFT -->
                <div class="col-lg-7">

                    <div class="profile-card">

                        <h2 class="card-title">
                            Account Information
                        </h2>

                        <form method="POST"
                            action="{{ route('user.profile.update') }}">

                            @csrf

                            <div class="mb-4">

                                <label class="form-label">
                                    Full Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ data_get($user,'name') }}"
                                    required>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Email Address
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    value="{{ data_get($user,'email') }}"
                                    required>

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Phone Number
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ data_get($user,'phone') }}">

                            </div>

                            <div class="mb-4">

                                <label class="form-label">
                                    Login PIN
                                </label>

                                <div class="pin-box">

                                    <span class="pin-value">
                                        {{ data_get($user,'login_pin_app','-') }}
                                    </span>

                                </div>

                                <small class="text-muted">
                                    Login PIN cannot be changed.
                                </small>

                            </div>

                            <button class="btn-brand">
                                <i class="bi bi-check2-circle me-2"></i>
                                Update Profile
                            </button>

                        </form>

                    </div>

                </div>


                <!-- RIGHT -->
                <div class="col-lg-5">

                    <div class="profile-card">

                        <h2 class="card-title">
                            Active Subscription
                        </h2>

                        @if($subscription)

                            <div class="mb-3">

                                <div class="detail-label">
                                    Current Plan
                                </div>

                                <div class="detail-value">
                                    {{ data_get($subscription,'plan.name','-') }}
                                </div>

                            </div>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Billing Cycle
                                </div>

                                <div class="detail-value">
                                    {{ strtoupper(str_replace('_',' ',data_get($subscription,'billing_cycle','-'))) }}
                                </div>

                            </div>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Subscription Status
                                </div>

                                <div class="mt-2">

                                    <span class="plan-badge">
                                        <i class="bi bi-check-circle-fill"></i>

                                        {{ ucfirst(data_get($subscription,'status','inactive')) }}
                                    </span>

                                </div>

                            </div>

                            <div class="divider"></div>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Subscription ID
                                </div>

                                <div class="detail-value">
                                    {{ data_get($subscription,'paypal_subscription_id','-') }}
                                </div>

                            </div>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Start Date
                                </div>

                                <div class="detail-value">
                                    {{ date('d M Y',strtotime(data_get($subscription,'start_date'))) }}
                                </div>

                            </div>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Next Billing Date
                                </div>

                                <div class="detail-value">
                                    {{ date('d M Y',strtotime(data_get($subscription,'next_billing_date'))) }}
                                </div>

                            </div>

                            <div class="mb-3">

                                <div class="detail-label">
                                    Amount
                                </div>

                                <div class="detail-value">
                                    ${{ number_format((float)data_get($subscription,'amount',0),2) }}
                                    {{ data_get($subscription,'currency','USD') }}
                                </div>

                            </div>

                        @else

                            <div class="text-muted">
                                No active subscription found.
                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </section>

    </main>

</body>

</html>