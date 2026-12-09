<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Subscription Activated</title>
</head>

<body style="font-family: Arial, sans-serif; color:#333;">

    <h2>🎉 Subscription Activated Successfully</h2>

    <p>Hello,</p>

    <p>
        Thank you for subscribing. Your subscription has been activated successfully.
    </p>


    {{-- Subscription Details --}}
    <table cellpadding="8" cellspacing="0" border="1" width="100%"
        style="border-collapse:collapse;">

        <tr>
            <td><strong>Plan</strong></td>
            <td>{{ $data['plan']->name ?? '' }}</td>
        </tr>

        <tr>
            <td><strong>Billing Cycle</strong></td>
            <td>{{ ucfirst($data['plan_price']->payment_type ?? '') }}</td>
        </tr>

        <tr>
            <td><strong>Amount</strong></td>
            <td>${{ $data['plan_price']->price ?? '' }}</td>
        </tr>

    </table>


    {{-- Login Credentials --}}
    <br>

    <h3>🔐 Login Credentials</h3>

    <p>
        You can use the following credentials to login to your account:
    </p>

    <table cellpadding="8" cellspacing="0" border="1" width="100%"
        style="border-collapse:collapse;">

        <tr>
            <td><strong>Email</strong></td>
            <td>{{ $data['email'] ?? '' }}</td>
        </tr>

        <tr>
            <td><strong>Password</strong></td>
            <td>{{ $data['password'] ?? '' }}</td>
        </tr>

    </table>

    <p style="font-size:13px; color:#666;">
        Please keep your login credentials secure and do not share them with anyone.
    </p>


    {{-- IPTV PINs --}}
    @if(isset($data['login_pin']) || isset($data['login_pin_app']) || isset($data['above_18_pin']))

        <br>

        <h3>📺 IPTV PIN Details</h3>

        @if(isset($data['login_pin']))
            <p>
                <strong>Login PIN:</strong>
                {{ $data['login_pin'] }}
            </p>
        @endif

        @if(isset($data['login_pin_app']))
            <p>
                <strong>App Login PIN:</strong>
                {{ $data['login_pin_app'] }}
            </p>
        @endif

        @if(isset($data['above_18_pin']))
            <p>
                <strong>18+ PIN:</strong>
                {{ $data['above_18_pin'] }}
            </p>
        @endif

    @endif


    <br>

    <p>
        Regards,<br>
        <strong>AcomTV</strong>
    </p>

</body>
</html>