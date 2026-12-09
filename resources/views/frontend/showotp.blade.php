<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Verify OTP | Buggi IPTV</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #080d18;
            color: #fff;
        }

        .otp-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .otp-box {
            width: 100%;
            max-width: 450px;
            padding: 40px 30px;
            text-align: center;
            background: #111a2b;
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .otp-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: rgba(34, 197, 94, 0.12);
            color: #22c55e;
            font-size: 34px;
        }

        .otp-box h2 {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .otp-box p {
            color: #a8b3c7;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .otp-email {
            color: #22c55e;
            font-weight: 600;
            word-break: break-all;
        }

        .otp-input {
            width: 100%;
            height: 58px;
            background: #080d18;
            border: 1px solid #344158;
            border-radius: 9px;
            color: #fff;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 12px;
            text-align: center;
            outline: none;
            margin-bottom: 20px;
            padding-left: 12px;
        }

        .otp-input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.12);
        }

        .otp-input::placeholder {
            color: #526078;
            letter-spacing: 8px;
        }

        .verify-btn {
            width: 100%;
            padding: 13px;
            background: #22c55e;
            color: #08120b;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            transition: 0.2s;
        }

        .verify-btn:hover {
            background: #16a34a;
            transform: translateY(-2px);
        }

        .resend-text {
            color: #a8b3c7;
            font-size: 13px;
            margin-top: 22px;
            margin-bottom: 0;
        }

        .resend-btn {
            background: none;
            border: none;
            color: #22c55e;
            font-weight: 600;
            cursor: pointer;
        }

        .resend-btn:hover {
            text-decoration: underline;
        }

        .alert {
            font-size: 13px;
            text-align: left;
        }

        @media(max-width: 576px) {
            .otp-box {
                padding: 35px 22px;
            }

            .otp-box h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="otp-page">

    <div class="otp-box">

        <div class="otp-icon">
            <i class="bi bi-envelope-check"></i>
        </div>

        <h2>Verify Your Email</h2>

        <p>
            We've sent a 6-digit verification code to
            <br>
            @php
                $parts = explode('@', $email);
                $maskedEmail = substr($parts[0], 0, 2)
                    . str_repeat('*', max(strlen($parts[0]) - 2, 3))
                    . '@' . ($parts[1] ?? 'gmail.com');
            @endphp

            <span class="otp-email">{{ $maskedEmail }}</span>
            <br><br>

            @php
                $is_test_mode = env('TEST_MODE');

                $storedOtp = session('otp');

            @endphp

            @if ($is_test_mode)
                <span class="p-2 bg-warning">You are in test mode. Use this as the OTP : {{$storedOtp}}</span>
            @endif
            Please enter the OTP below to continue.
            This code is valid for 5 minutes.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('site.login') }}" method="POST">

            @csrf

            <input
                type="text"
                name="otp"
                class="otp-input"
                placeholder="------"
                maxlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                autocomplete="one-time-code"
                required
                autofocus
            >

            <button type="submit" class="verify-btn">
                Verify & Continue
                <i class="bi bi-arrow-right ms-1"></i>
            </button>

        </form>

        <p class="resend-text">
            Didn't receive the OTP?

            <form action="{{ route('send.login.otp') }}" method="POST">
                @csrf

                <input type="hidden" name="email" value="{{ $email }}">

                <button type="submit" class="resend-btn">
                    Resend OTP
                </button>
            </form>
        </p>

    </div>

</div>

<script>
    const otpInput = document.querySelector('.otp-input');

    otpInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
    });
</script>

</body>
</html>