@extends('frontend.user-dashboard')

@section('title', 'My Payments')

@section('page_title')
    My Payments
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
        <div class="col-xl-12 col-12">

            <!-- PROFILE CARD -->
            <div class="detail-card">

                <h2 class="h4 fw-bold mb-4">
                    Payment History
                </h2>

                @if ($payments->count())

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Payment ID</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($payments as $payment)
                                    <tr>

                                        <td>
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            {{ data_get($payment, 'subscription.plan.name', '-') }}
                                        </td>

                                        <td>
                                            {{ $payment->currency }}
                                            {{ number_format($payment->amount, 2) }}
                                        </td>

                                        <td>
                                            {{ $payment->paypal_transaction_id ?? '-' }}
                                        </td>

                                        <td>

                                            @if ($payment->status === 'completed')
                                                <span class="badge bg-success">
                                                    Completed
                                                </span>
                                            @elseif($payment->status === 'pending')
                                                <span class="badge bg-warning text-dark">
                                                    Pending
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            @endif

                                        </td>

                                        <td>
                                            {{ $payment->payment_date
                                                ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                                                : $payment->created_at->format('d M Y') }}
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>
                @else
                    <div class="text-center py-5">

                        <i class="bi bi-receipt fs-1 text-muted"></i>

                        <p class="text-muted mt-3 mb-0">
                            No payment history found.
                        </p>

                    </div>

                @endif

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
