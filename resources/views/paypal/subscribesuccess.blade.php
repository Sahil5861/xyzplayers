<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Subscription Successful | Buggi IPTV</title>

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
            color: #ffffff;
        }

        .success-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .success-box {
            width: 100%;
            max-width: 480px;
            padding: 45px 30px;
            text-align: center;
            background: #111a2b;
            border: 1px solid rgba(34, 197, 94, 0.25);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .success-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: rgba(34, 197, 94, 0.12);
            color: #22c55e;
            font-size: 38px;
        }

        .success-box h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .success-box p {
            color: #a8b3c7;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .success-btn {
            display: inline-block;
            padding: 12px 28px;
            background: #22c55e;
            color: #08120b;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .success-btn:hover {
            background: #16a34a;
            color: #08120b;
            transform: translateY(-2px);
        }

        @media (max-width: 576px) {
            .success-box {
                padding: 35px 22px;
            }

            .success-box h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="success-page">

        <div class="success-box">

            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>

            <h2>Subscription Activated!</h2>

            <p>
                Your subscription has been successfully activated.
                You can now enjoy your favorite content without interruption.
            </p>

            {{-- <a href="https://buggiiptv.com/" class="success-btn">
                <i class="bi bi-house-door me-2"></i>
                Back to Home
            </a> --}}

        </div>

    </div>

</body>
</html>