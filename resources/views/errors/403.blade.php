
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Access Denied' }} | {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #e50918;
            --dark: #172033;
            --muted: #788397;
            --border: #e9edf3;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            background: #f6f7f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--dark);
        }

        .error-card {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 45px 35px;
            text-align: center;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .045);
        }

        .error-icon {
            width: 85px;
            height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            background: #fff0f1;
            color: var(--primary);
            border-radius: 50%;
            font-size: 38px;
        }

        .error-code {
            font-size: 65px;
            font-weight: 800;
            line-height: 1;
            color: var(--primary);
            letter-spacing: -3px;
        }

        .error-title {
            font-size: 25px;
            font-weight: 750;
            margin: 15px 0 10px;
        }

        .error-message {
            font-size: 14px;
            line-height: 1.8;
            color: var(--muted);
            margin-bottom: 25px;
        }

        .contact-box {
            padding: 17px;
            background: #f8f9fb;
            border: 1px solid var(--border);
            border-radius: 9px;
            margin-bottom: 25px;
        }

        .contact-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff0f1;
            color: var(--primary);
            border-radius: 8px;
            font-size: 18px;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            font-weight: 600;
        }

        .btn-primary:hover {
            background: #c90012;
            border-color: #c90012;
        }

        .btn {
            border-radius: 7px;
            padding: 11px 20px;
            font-size: 14px;
        }

        @media(max-width: 575px) {
            .error-card {
                padding: 35px 22px;
            }

            .error-code {
                font-size: 55px;
            }

            .error-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <div class="error-card">

        <div class="error-icon">
            <i class="bi {{ $icon ?? 'bi-shield-lock-fill' }}"></i>
        </div>

        <div class="error-code">
            {{ $code ?? 403 }}
        </div>

        <h1 class="error-title">
            {{ $title ?? 'Access Denied' }}
        </h1>

        <p class="error-message">
            {{ $message ?? 'You do not have permission to access this page.' }}
        </p>

        @if(!empty($contactMobile))

            <div class="contact-box">

                <div class="d-flex align-items-center gap-3 text-start">

                    <div class="contact-icon">
                        <i class="bi bi-headset"></i>
                    </div>

                    <div class="flex-grow-1">

                        <div class="small text-secondary">
                            Need assistance?
                        </div>

                        <div class="fw-bold">
                            {{ $contactName ?? 'Your Administrator' }}
                        </div>

                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactMobile) }}"
                           class="text-decoration-none fw-semibold"
                           style="color:var(--primary)">
                            <i class="bi bi-telephone-fill me-1"></i>
                            {{ $contactMobile }}
                        </a>

                    </div>

                </div>

            </div>

        @endif

        <div class="d-flex justify-content-center flex-wrap gap-2">

            @if(!empty($contactMobile))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactMobile) }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-telephone me-1"></i>
                    Contact Admin
                </a>
            @endif

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>
            @endauth

        </div>

        <div class="border-top mt-4 pt-3">
            <small class="text-secondary">
                &copy; {{ date('Y') }} {{ config('app.name') }}.
                All rights reserved.
            </small>
        </div>

    </div>

</body>
</html>
