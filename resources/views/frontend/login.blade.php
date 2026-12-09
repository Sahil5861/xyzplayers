<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buggi IPTV - Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        :root {
            --brand: #e50914;
            --gold: #f7b733;
            --ink: #111827;
            --muted: #667085;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;

            background:
                radial-gradient(circle at top left,
                    rgba(247, 183, 51, .18),
                    transparent 30%),

                linear-gradient(135deg,
                    #121826,
                    #1e293b);

            font-family: Inter, system-ui, sans-serif;
        }

        .login-card {
            width: min(440px, calc(100% - 24px));

            background: #fff;

            border-radius: 22px;

            overflow: hidden;

            box-shadow:
                0 30px 80px rgba(0, 0, 0, .25);
        }

        .login-hero {
            padding: 28px 30px;

            background:
                radial-gradient(circle at top left,
                    rgba(247, 183, 51, .35),
                    transparent 30%),

                linear-gradient(135deg,
                    var(--brand),
                    #111827);

            color: #fff;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(135deg,
                    var(--brand),
                    var(--gold));

            font-size: 1.2rem;
        }

        .login-title {
            margin: 18px 0 8px;
            font-size: 1.9rem;
            font-weight: 900;
        }

        .login-copy {
            color: rgba(255, 255, 255, .8);
            margin: 0;
        }

        .login-body {
            padding: 28px;
            display: none;
        }

        .login-body.active {
            display: block
        }

        .form-label {
            font-size: .82rem;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .form-control {
            height: 54px;
            border-radius: 14px;
            border: 1px solid #dbe1ea;
            padding: 0 16px;
            font-weight: 700;
        }

        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(229, 9, 20, .12);
        }

        .btn-login {
            height: 54px;

            border: none;

            border-radius: 14px;

            background:
                linear-gradient(135deg,
                    var(--brand),
                    #b20710);

            color: #fff;

            font-weight: 900;

            width: 100%;

            transition: .25s;
        }

        .btn-login:hover {
            transform: translateY(-2px);

            box-shadow:
                0 18px 35px rgba(229, 9, 20, .25);
        }

        .helper {
            text-align: center;
            margin-top: 18px;
            color: #94a3b8;
            font-size: .88rem;
        }


        .custom-message {
            position: relative;
            padding: 12px 45px 12px 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            font-size: 14px;
        }

        .custom-message-success {
            color: #0f5132;
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
        }

        .custom-message-danger {
            color: #842029;
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
        }

        .custom-message-warning {
            color: #664d03;
            background-color: #fff3cd;
            border: 1px solid #ffecb5;
        }

        .custom-message-info {
            color: #055160;
            background-color: #cff4fc;
            border: 1px solid #b6effb;
        }

        .message-close {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);

            border: none;
            background: transparent;

            font-size: 24px;
            line-height: 1;

            cursor: pointer;
            color: inherit;

            opacity: 0.7;
        }

        .message-close:hover {
            opacity: 1;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-hero">

            <div class="brand">
                {{-- <div class="brand-icon">
                    <i class="bi bi-play-fill"></i>
                </div>

                <div>
                    <strong>Buggi IPTV</strong>
                </div> --}}
                <img src="{{ asset('frontend/images/logo-80.png') }}" alt="Logo">
            </div>

            <h1 class="login-title">
                Welcome Back
            </h1>

            <p class="login-copy">
                Login using your registered Email.
            </p>

        </div>

        <div class="login-body active">

            <div id="message"></div>

            {{-- NORMAL LOGIN --}}
            <div id="passwordLogin">

                <form id="passwordLoginForm">

                    @csrf

                    <div class="mb-4">

                        <label class="form-label">
                            Email Address
                        </label>

                        <input type="email" name="email" id="loginEmail" class="form-control"
                            placeholder="Enter your email" required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">

                            <input type="password" name="password" id="loginPassword" class="form-control"
                                placeholder="Enter your password" required>

                            <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                                aria-label="Show password">
                                <i class="bi bi-eye" id="passwordIcon"></i>
                            </button>

                        </div>

                    </div>

                    <button type="submit" class="btn-login" id="passwordLoginBtn">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Login Now

                    </button>

                </form>

                <div class="text-center mt-3">

                    <a href="javascript:void(0)" id="showOtpLogin"
                        style="color:#e50914;font-weight:700;text-decoration:none;">

                        Login with OTP

                    </a>

                </div>

            </div>


            {{-- OTP LOGIN --}}
            <div id="otpLogin" class="d-none">

                <form id="otpLoginForm">

                    @csrf

                    <div class="mb-4">

                        <label class="form-label">
                            Email Address
                        </label>

                        <input type="email" name="email" id="otpEmail" class="form-control"
                            placeholder="Enter your email" required>

                    </div>


                    <div class="mb-4 d-none" id="otpSection">

                        <label class="form-label">
                            Enter OTP
                        </label>

                        <input type="text" name="otp" id="otp" class="form-control"
                            placeholder="Enter 6 digit OTP" maxlength="6" inputmode="numeric">

                        <div class="text-muted mt-2" style="font-size:13px;">
                            OTP has been sent to your email.
                        </div>


                        <!-- Timer + Resend -->
                        <div class="d-flex justify-content-between align-items-center mt-3">

                            <span id="otpTimer" class="text-muted" style="font-size:13px;">
                                Resend available in 05:00
                            </span>

                            <a href="javascript:void(0)" id="resendOtpBtn" class="text-danger disabled"
                                style="font-size:13px; pointer-events:none;">
                                Resend OTP
                            </a>

                        </div>

                    </div>


                    <button type="button" class="btn-login" id="sendOtpBtn">

                        <i class="bi bi-envelope me-2"></i>
                        Send OTP

                    </button>


                    <button type="button" class="btn-login d-none" id="verifyOtpBtn">

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Verify & Login

                    </button>

                </form>


                <div class="text-center mt-3">

                    <a href="javascript:void(0)" id="showPasswordLogin"
                        style="color:#e50914;font-weight:700;text-decoration:none;">

                        Login with Password

                    </a>

                </div>

            </div>


            <div class="helper">
                Secure access to your {{ env('APP_NAME') }} account
            </div>

        </div>

    </div>


    <script>
        let otpTimerInterval;
        let otpTimeLeft = 120; // 5 minutes


        function startOtpTimer() {

            clearInterval(otpTimerInterval);

            otpTimeLeft = 120;

            $('#resendOtpBtn')
                .addClass('disabled')
                .css('pointer-events', 'none');

            updateOtpTimer();

            otpTimerInterval = setInterval(function() {

                otpTimeLeft--;

                updateOtpTimer();

                if (otpTimeLeft <= 0) {

                    clearInterval(otpTimerInterval);

                    $('#otpTimer').text('You can resend OTP now');

                    $('#resendOtpBtn')
                        .removeClass('disabled')
                        .css('pointer-events', 'auto');

                }

            }, 1000);
        }


        function updateOtpTimer() {

            let minutes = Math.floor(otpTimeLeft / 60);
            let seconds = otpTimeLeft % 60;

            minutes = String(minutes).padStart(2, '0');
            seconds = String(seconds).padStart(2, '0');

            $('#otpTimer').text(
                `Resend available in ${minutes}:${seconds}`
            );
        }

        document.getElementById('togglePassword').addEventListener('click', function() {

            const passwordInput = document.getElementById('loginPassword');
            const passwordIcon = document.getElementById('passwordIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.replace('bi-eye', 'bi-eye-slash');
                this.setAttribute('aria-label', 'Hide password');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.replace('bi-eye-slash', 'bi-eye');
                this.setAttribute('aria-label', 'Show password');
            }

        });


        $('#sendOtpBtn').on('click', function() {

            let email = $('#otpEmail').val();

            if (!email) {
                showMessage('Please enter your email address.', 'danger');
                return;
            }

            let button = $(this);

            button.prop('disabled', true)
                .html('<i class="bi bi-hourglass-split me-2"></i>Sending...');

            $.ajax({

                url: "{{ route('send.login.otp') }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    email: email
                },

                success: function(response) {

                    if (response.status) {

                        showMessage(response.message, 'success');

                        $('#otpSection').removeClass('d-none');

                        $('#sendOtpBtn').addClass('d-none');

                        $('#verifyOtpBtn').removeClass('d-none');

                        $('#otp').focus();

                        startOtpTimer();
                    }
                },

                error: function(xhr) {

                    let message = 'Something went wrong.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    showMessage(message, 'danger');

                    button.prop('disabled', false)
                        .html('<i class="bi bi-envelope me-2"></i>Send OTP');
                }

            });

        });

        $('#resendOtpBtn').on('click', function() {

            if (otpTimeLeft > 0) {
                return;
            }

            let email = $('#otpEmail').val();

            if (!email) {
                showMessage('Please enter your email address.', 'danger');
                return;
            }

            let button = $(this);

            button
                .css('pointer-events', 'none')
                .text('Sending...');

            $.ajax({

                url: "{{ route('send.login.otp') }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    email: email
                },

                success: function(response) {

                    if (response.status) {

                        showMessage(response.message, 'success');

                        $('#otp').val('').focus();

                        // Restart 5 minute timer
                        startOtpTimer();

                    } else {

                        showMessage(
                            response.message || 'Unable to resend OTP.',
                            'danger'
                        );

                        $('#resendOtpBtn')
                            .css('pointer-events', 'auto')
                            .text('Resend OTP');
                    }
                },

                error: function(xhr) {

                    let message = 'Something went wrong.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    showMessage(message, 'danger');

                    $('#resendOtpBtn')
                        .css('pointer-events', 'auto')
                        .text('Resend OTP');
                }

            });

        });


        $('#verifyOtpBtn').on('click', function() {

            let email = $('#otpEmail').val();
            let otp = $('#otp').val();

            if (!otp || otp.length !== 6) {

                showMessage('Please enter a valid 6 digit OTP.', 'danger');

                return;
            }

            let button = $(this);

            button.prop('disabled', true)
                .html('<i class="bi bi-hourglass-split me-2"></i>Verifying...');

            $.ajax({

                url: "{{ route('verify.login.otp') }}",

                type: "POST",

                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    otp: otp
                },

                success: function(response) {

                    if (response.status) {

                        showMessage(response.message, 'success');

                        window.location.href = response.redirect;
                    }

                },

                error: function(xhr) {

                    let message = 'Invalid OTP.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    showMessage(message, 'danger');

                    button.prop('disabled', false)
                        .html('<i class="bi bi-box-arrow-in-right me-2"></i>Verify & Login');
                }

            });

        });


        $('#passwordLoginForm').on('submit', function(e) {

            e.preventDefault();

            let button = $('#passwordLoginBtn');

            button.prop('disabled', true)
                .html('<i class="bi bi-hourglass-split me-2"></i>Logging in...');


            $.ajax({

                url: "{{ route('signin.submit') }}",

                type: "POST",

                data: $(this).serialize(),

                success: function(response) {

                    if (response.status) {

                        showMessage(response.message, 'success');

                        window.location.href = response.redirect;

                    }

                },

                error: function(xhr) {

                    let message = 'Invalid email or password.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }

                    showMessage(message, 'danger');

                    button.prop('disabled', false)
                        .html('<i class="bi bi-box-arrow-in-right me-2"></i>Login Now');
                }

            });

        });


        function showMessage(message, type) {

            $('#message').html(`
                <div class="custom-message custom-message-${type}">
                    
                    <span class="message-text">
                        ${message}
                    </span>

                    <button type="button"
                            class="message-close"
                            onclick="closeMessage()">
                        &times;
                    </button>

                </div>
            `);

        }


        function closeMessage() {

            $('#message .custom-message').fadeOut(200, function() {
                $(this).remove();
            });

        }


        $('#showOtpLogin').on('click', function() {

            $('#passwordLogin').addClass('d-none');
            $('#otpLogin').removeClass('d-none');

            $('#message').html('');

        });


        $('#showPasswordLogin').on('click', function() {

            $('#otpLogin').addClass('d-none');
            $('#passwordLogin').removeClass('d-none');

            $('#message').html('');

        });
    </script>

</body>

</html>
