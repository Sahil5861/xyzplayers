<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('SITE_NAME_CAPS') }} - International OTT Streaming Platform</title>
    <meta name="description"
        content="AcomTV delivers premium OTT streaming services with movies, series, live channels and TV shows for US and international audiences.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="shortcut icon" href="{{ asset('frontend/images/logo-80.png') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('frontend/css/root.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    <style>
        .active-plan {
            border: 3px solid #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, .15);
            position: relative;
        }

        .active-plan::before {
            content: "Current Plan";
            position: absolute;
            top: 10px;
            right: 10px;
            background: #10b981;
            color: #fff;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* whatsapp  */
        /* ========================================
   WhatsApp Helpline
======================================== */

        .whatsapp-helpline {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 9999;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 12px 18px 12px 12px;

            background: #25D366;
            color: #fff;
            text-decoration: none;

            border-radius: 50px;

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);

            opacity: 0;
            visibility: hidden;

            transform: translateY(80px);

            transition:
                opacity 0.6s ease,
                transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1),
                visibility 0.6s ease;
        }

        /* Show button */
        .whatsapp-helpline.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* WhatsApp icon */
        .whatsapp-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #fff;
            color: #25D366;

            border-radius: 50%;

            font-size: 27px;

            flex-shrink: 0;
        }

        /* Text */
        .whatsapp-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .whatsapp-text strong {
            font-size: 15px;
            font-weight: 700;
        }

        .whatsapp-text small {
            margin-top: 3px;
            font-size: 11px;
            opacity: 0.9;
        }

        /* Pulse animation */
        .whatsapp-pulse {
            position: absolute;
            inset: 0;

            border-radius: 50px;

            border: 2px solid #25D366;

            animation: whatsappPulse 2s infinite;

            pointer-events: none;
        }

        @keyframes whatsappPulse {
            0% {
                transform: scale(1);
                opacity: 0.8;
            }

            70% {
                transform: scale(1.08);
                opacity: 0;
            }

            100% {
                transform: scale(1.08);
                opacity: 0;
            }
        }

        /* Hover */
        .whatsapp-helpline:hover {
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }

        /* Mobile */
        @media (max-width: 576px) {

            .whatsapp-helpline {
                right: 15px;
                bottom: 15px;

                padding: 9px 14px 9px 9px;

                gap: 9px;
            }

            .whatsapp-icon {
                width: 43px;
                height: 43px;
                font-size: 24px;
            }

            .whatsapp-text strong {
                font-size: 13px;
            }

            .whatsapp-text small {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>


    @include('frontend.includes.header')

    @yield('main')



    {{-- WhatsApp Helpline Button --}}
    {{-- WhatsApp Helpline Button --}}
    @if(!empty($help->whatsapp_url) && $help->status == 1)
        <a href="{{ $help->whatsapp_url }}"
        class="whatsapp-helpline"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="WhatsApp Helpline">

            <span class="whatsapp-pulse"></span>

            <span class="whatsapp-icon">
                <i class="bi bi-whatsapp"></i>
            </span>

            <span class="whatsapp-text">
                <strong>Need Help?</strong>
                <small>Chat with us on WhatsApp</small>
            </span>

        </a>
    @endif


    @include('frontend.includes.footer')
    @include('frontend.includes.plan_modal')



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('frontend/js/script.js') }}?v=1.3"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    
            const whatsappButton = document.querySelector('.whatsapp-helpline');
    
            if (!whatsappButton) return;
    
            setTimeout(function () {
                whatsappButton.classList.add('show');
            }, 2000);
    
        });
    </script>
    @yield('scripts')
</body>

</html>
