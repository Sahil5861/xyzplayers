<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Successful</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:20px;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:10px;">

        <h2 style="color:#1e3a8a;">Payment Successful</h2>

        <p>Dear {{ $user->name }},</p>

        <p>
            Your payment has been completed successfully.
        </p>

        <table width="100%" cellpadding="10" style="border-collapse: collapse; margin-top:20px;">
            <tr>
                <td style="border:1px solid #ddd;"><strong>Transaction ID</strong></td>
                <td style="border:1px solid #ddd;">{{ $payment->paypal_transaction_id }}</td>
            </tr>

            <tr>
                <td style="border:1px solid #ddd;"><strong>Amount</strong></td>
                <td style="border:1px solid #ddd;">
                    {{ $payment->currency }} {{ $payment->amount }}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #ddd;"><strong>Status</strong></td>
                <td style="border:1px solid #ddd;">
                    {{ ucfirst($payment->status) }}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid #ddd;"><strong>Next Billing Date</strong></td>
                <td style="border:1px solid #ddd;">
                    {{ \Carbon\Carbon::parse($subscription->next_billing_date)->format('d M Y') }}
                </td>
            </tr>
        </table>

        <p style="margin-top:30px;">
            Thank you for your payment.
        </p>

        <p>
            Regards,<br>
            {{ config('app.name') }}
        </p>

    </div>

</body>
</html>