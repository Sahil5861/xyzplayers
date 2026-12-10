@extends('frontend.user-dashboard')

@section('title', 'My Profile')

@section('page_title')
    My Profile
@endsection

@push('css')
    <style>
        .profile-main-card {
            padding: 28px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .profile-avatar {
            width: 62px;
            height: 62px;

            border-radius: 24px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 2rem;
            font-weight: 900;
            color: #fff;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #f7b733);
        }

        .profile-name {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 900;
        }

        .profile-email {
            margin: 4px 0 0;
            color: #667085;
        }

        .pin-box {
            height: 54px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 16px;

            border-radius: 16px;

            background: #f8fafc;

            border: 1px dashed rgba(229, 9, 20, .25);
        }

        .copy-btn {
            border: none;
            background: none;

            color: #e50914;

            font-size: 1rem;
        }

        .subscription-card {
            position: sticky;
            top: 20px;
        }

        .subscription-top {
            display: flex;
            justify-content: space-between;
            align-items: start;
            gap: 15px;
        }

        .subscription-top h3 {
            margin: 6px 0 0;

            font-size: 1.4rem;
            font-weight: 900;
        }

        .mini-label {
            font-size: .7rem;

            text-transform: uppercase;

            letter-spacing: .08em;

            color: #667085;

            font-weight: 900;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;

            padding: 14px 0;

            border-bottom: 1px solid rgba(17, 24, 39, .06);
        }

        .info-row span {
            color: #667085;
            font-weight: 700;
        }

        .info-row strong {
            color: #111827;
        }

        .small-text {
            font-size: .82rem;
        }

        .plan-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 8px 14px;

            border-radius: 999px;

            background:
                linear-gradient(135deg,
                    rgba(16, 185, 129, .14),
                    rgba(16, 185, 129, .06));

            color: #047857;

            font-weight: 900;

            font-size: .78rem;
        }

        #view-password {
            border: none;
            background: transparent;
            position: absolute;
            top: 50%;
            left: 95%;
            transform: translate(-50%, -50%);

        }
    </style>
@endpush

@section('page_description')
    Manage your account details and subscription information.
@endsection
@section('content')

    <div class="row g-4">

        <!-- LEFT -->
        <div class="col-xl-8 col-12">

            <!-- PROFILE CARD -->
            <div class="dashboard-card profile-main-card">

                {{-- <div class="profile-header">

                <div class="profile-avatar">
                    {{ strtoupper(substr(data_get($user,'name','U'),0,1)) }}
                </div>

                <div>

                    <h3 class="profile-name">
                        {{ data_get($user,'name') }}
                    </h3>

                    <p class="profile-email">
                        {{ data_get($user,'email') }}
                    </p>

                </div>

            </div> --}}

                <div class="divider"></div>

                <form method="POST" action="{{ route('user.profile.update') }}">

                    @csrf

                    <div class="row g-4">

                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input type="text" name="name" class="form-control" value="{{ data_get($user, 'name') }}"
                                required>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email" name="email" class="form-control" value="{{ data_get($user, 'email') }}"
                                required>

                        </div>


                        <div class="col-md-6">

                            <label class="form-label">
                                Phone Number
                            </label>

                            <input type="text" name="phone" class="form-control"
                                value="{{ data_get($user, 'mobile') }}">



                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Password
                            </label>

                            <div style="position: relative;">
                                <div style="position: relative;">
                                    <input type="password" name="password" id="password" class="form-control pe-5"
                                        value="{{ data_get($user, 'real_password') }}">

                                    <button type="button" id="view-password"
                                        style="
                                        position:absolute;
                                        right:12px;
                                        top:50%;
                                        transform:translateY(-50%);
                                        border:none;
                                        background:transparent;
                                        padding:0;
                                        cursor:pointer;
                                        color:#6c757d;
                                    ">

                                        <i class="bi bi-eye" id="password-icon"></i>

                                    </button>
                                </div>
                            </div>

                        </div>


                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4">

                            <label class="form-label">
                                Login PIN
                            </label>

                            <div class="pin-box">

                                <span class="pin-value">
                                    {{ data_get($user, 'login_pin', '-') }}
                                </span>

                                <button type="button" class="copy-btn"
                                    onclick="copyPin('{{ data_get($user, 'login_pin') }}')">

                                    <i class="bi bi-copy"></i>

                                </button>

                            </div>

                        </div>

                        @if (isset($user->login_pin_app))
                            <div class="col-md-4">

                                <label class="form-label">
                                    Login PIN APP
                                </label>

                                <div class="pin-box">

                                    <span class="pin-value">
                                        {{ data_get($user, 'login_pin_app', '-') }}
                                    </span>

                                    <button type="button" class="copy-btn"
                                        onclick="copyPin('{{ data_get($user, 'login_pin_app') }}')">

                                        <i class="bi bi-copy"></i>

                                    </button>

                                </div>

                            </div>
                        @endif

                        @if (isset($user->over18_pin))
                            <div class="col-md-4">

                                <label class="form-label">
                                    Over 18 Pin
                                </label>

                                <div class="pin-box">

                                    <span class="pin-value">
                                        {{ data_get($user, 'over18_pin', '-') }}
                                    </span>

                                    <button type="button" class="copy-btn"
                                        onclick="copyPin('{{ data_get($user, 'over18_pin') }}')">

                                        <i class="bi bi-copy"></i>

                                    </button>

                                </div>

                            </div>
                        @endif
                    </div>

                    <div class="mt-4">

                        <button class="btn-brand">

                            <i class="bi bi-check2-circle me-2"></i>

                            Update Profile

                        </button>

                    </div>

                </form>

            </div>

        </div>



        <!-- RIGHT -->
        <div class="col-xl-4 col-12">

            <!-- SUBSCRIPTION CARD -->
            <div class="dashboard-card subscription-card">

                <div class="subscription-top">

                    <div>

                        <div class="mini-label">
                            Active Plan
                        </div>

                        <h3>
                            {{ data_get($subscription, 'plan.name', 'No Plan') }}
                        </h3>

                    </div>

                    <span class="plan-badge">

                        <i class="bi bi-check-circle-fill"></i>

                        {{ ucfirst(data_get($subscription, 'status', 'inactive')) }}

                    </span>

                </div>

                <div class="divider"></div>


                <div class="info-row">

                    <span>Billing Cycle</span>

                    <strong>
                        {{ strtoupper(str_replace('_', ' ', data_get($subscription, 'billing_cycle', '-'))) }}
                    </strong>

                </div>


                <div class="info-row">

                    <span>Amount</span>

                    <strong>
                        ${{ number_format((float) data_get($subscription, 'amount', 0), 2) }}
                    </strong>

                </div>


                <div class="info-row">

                    <span>Next Billing</span>

                    <strong>

                        @if (data_get($subscription, 'next_billing_date'))
                            {{ date('d M Y, g:i A', strtotime(data_get($subscription, 'next_billing_date'))) }}
                        @else
                            --
                        @endif

                    </strong>

                </div>


                <div class="info-row">

                    <span>Subscription ID</span>

                    <strong class="small-text">
                        {{ data_get($subscription, 'paypal_subscription_id', '-') }}
                    </strong>

                </div>

                <div class="divider"></div>


                <a href="{{ route('manage.plans') }}" class="btn btn-dark w-100 rounded-pill py-3 fw-bold">

                    <i class="bi bi-grid me-2"></i>

                    Manage Plans

                </a>

            </div>

        </div>

    </div>
    @push('js')
        <script>
            function copyPin(pin) {
                navigator.clipboard.writeText(pin);

                alert('PIN copied successfully!');
            }

            $('#view-password').on('click', function() {

                const passwordInput = $('#password');
                const passwordIcon = $('#password-icon');

                if (passwordInput.attr('type') === 'password') {

                    passwordInput.attr('type', 'text');

                    passwordIcon
                        .removeClass('bi-eye')
                        .addClass('bi-eye-slash');

                } else {

                    passwordInput.attr('type', 'password');

                    passwordIcon
                        .removeClass('bi-eye-slash')
                        .addClass('bi-eye');

                }

            });
        </script>
    @endpush

@endsection
