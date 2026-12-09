<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registration Successful</title>
</head>

<body style="margin:0;padding:0;background:#f4f6f9;font-family:Arial,sans-serif;">

    <div style="max-width:600px;margin:30px auto;background:#ffffff;border-radius:10px;overflow:hidden;">

        <div style="background:#e50914;padding:25px;text-align:center;color:#ffffff;">
            <h2 style="margin:0;">Registration Successful!</h2>
            <p style="margin:10px 0 0;">Welcome to {{ config('app.name') }}</p>
        </div>

        <div style="padding:30px;">

            <h3>Hello {{ $user->name }},</h3>

            <p>
                Your registration and subscription have been successfully completed.
                Below are your account and subscription details.
            </p>

            <h3 style="border-bottom:1px solid #eee;padding-bottom:10px;">
                Account Details
            </h3>

            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>

            <p>
                <strong>Password:</strong>
                <span style="background:#f3f4f6;padding:8px 12px;">
                    {{ $password }}
                </span>
            </p>

            <p><strong>Login PIN:</strong> {{ $user->login_pin }}</p>

            @if($user->login_pin_app)
                <p><strong>App Login PIN:</strong> {{ $user->login_pin_app }}</p>
            @endif

            @if($user->over18_pin)
                <p><strong>Above 18 PIN:</strong> {{ $user->over18_pin }}</p>
            @endif

            <h3 style="border-bottom:1px solid #eee;padding-bottom:10px;margin-top:25px;">
                Subscription Details
            </h3>

            <p><strong>Plan:</strong> {{ $plan->name }}</p>

            <p>
                <strong>Price:</strong>
                ${{ number_format((float)$planPrice->price, 2) }}
            </p>

            <p>
                <strong>Validity:</strong>
                {{ $planPrice->days }} Days
            </p>


            <p>
                @php
                    $settings = \App\Models\Setting::first();
                @endphp
                <strong>Watch Time:</strong>
                {{ $settings->demo_minutes }} Minutes
            </p>

            <p>
                <strong>Subscription Expiry:</strong>
                {{ \Carbon\Carbon::parse($userPlan->plan_end_date)->format('d M Y') }}
            </p>

            <div style="margin-top:30px;text-align:center;">
                <a href="{{ url('/') }}"
                   style="background:#e50914;color:#ffffff;padding:12px 25px;text-decoration:none;border-radius:5px;">
                    Visit Website
                </a>
            </div>

            <p style="margin-top:30px;color:#777;font-size:13px;">
                Please keep your login credentials secure and do not share them
                with anyone.
            </p>

        </div>

        <div style="background:#f9fafb;padding:15px;text-align:center;color:#888;font-size:12px;">
            © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>

    </div>

</body>
</html>
