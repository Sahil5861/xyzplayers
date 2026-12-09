<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Buggi IPTV Dashboard')
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet"
      href="https://cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        :root {
            --brand: #e50914;
            --gold: #f7b733;
            --ink: #111827;
            --muted: #667085;
            --line: rgba(17, 24, 39, .08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;

            background: #f4f6fa;

            font-family: Inter, system-ui, sans-serif;

            color: var(--ink);
        }


        /* SHELL */

        .dashboard-shell {
            display: flex;
            min-height: 100vh;
        }


        /* SIDEBAR */

        /* SIDEBAR */

        .sidebar {
            width: 220px;

            background:
                linear-gradient(180deg,
                    #0f172a,
                    #020617);

            color: #fff;

            padding: 18px 14px;

            display: flex;
            flex-direction: column;

            position: relative;

            overflow: hidden;
        }

        .logout-link {
            margin-top: auto;
        }

        .sidebar::before {
            content: '';

            position: absolute;

            width: 280px;
            height: 280px;

            background:
                radial-gradient(circle,
                    rgba(229, 9, 20, .18),
                    transparent 70%);

            top: -120px;
            left: -100px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 14px;

            margin-bottom: 45px;

            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 42px;
            height: 42px;

            border-radius: 16px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(135deg,
                    #ff2d20,
                    #ffb703);

            font-size: 1.3rem;

            box-shadow:
                0 10px 25px rgba(255, 45, 32, .3);
        }

        .sidebar-brand span {
            font-size: 1.18rem;
            font-weight: 900;
            letter-spacing: -.02em;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 12px;

            position: relative;
            z-index: 2;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 14px;

            padding: 12px 14px;

            border-radius: 18px;

            color: #cbd5e1;

            text-decoration: none;

            font-weight: 700;
            font-size: 0.95rem;

            transition: .25s ease;
        }

        .sidebar-link i {
            font-size: 1.1rem;
        }

        .sidebar-link:hover {

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .08),
                    rgba(255, 255, 255, .02));

            color: #fff;

            transform: translateX(4px);
        }

        .sidebar-link.active {

            background:
                linear-gradient(135deg,
                    rgba(229, 9, 20, .28),
                    rgba(229, 9, 20, .08));

            color: #fff;

            border: 1px solid rgba(255, 255, 255, .06);

            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, .05),
                0 10px 20px rgba(229, 9, 20, .12);
        }

        .sidebar-user {

            margin-top: auto;

            padding: 14px;

            border-radius: 18px;

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .06),
                    rgba(255, 255, 255, .02));

            display: flex;
            align-items: center;
            gap: 12px;

            border: 1px solid rgba(255, 255, 255, .06);
        }

        .sidebar-user-avatar {
            width: 48px;
            height: 48px;

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(135deg,
                    #ff2d20,
                    #ffb703);

            color: #fff;

            font-weight: 900;
        }

        .sidebar-user-name {
            font-weight: 800;
            color: #fff;
        }

        .sidebar-user-email {
            font-size: .78rem;
            color: #94a3b8;

            max-width: 150px;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }


        /* MAIN */

        .dashboard-main {
            flex: 1;
        }



        /* TOP HERO */

        /* HERO */

        .top-hero {

            padding: 18px 26px;

            position: relative;

            overflow: hidden;

            background:
                linear-gradient(135deg,
                    #ff1e14,
                    #7a0019,
                    #111827);

            color: #fff;
        }

        .top-hero::before {
            content: '';

            position: absolute;

            width: 300px;
            height: 300px;

            background:
                radial-gradient(circle,
                    rgba(255, 183, 3, .25),
                    transparent 70%);

            top: -120px;
            right: -80px;
        }

        .top-hero h1 {
            margin: 0;

            font-size: 1.65rem;

            font-weight: 900;

            position: relative;
            z-index: 2;
        }

        .top-hero p {
            margin: 6px 0 0;

            color: rgba(255, 255, 255, .84);

            font-size: .98rem;

            position: relative;
            z-index: 2;
        }

        .topbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 12px;

            padding: 10px 14px;

            border-radius: 18px;

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .14),
                    rgba(255, 255, 255, .05));

            border: 1px solid rgba(255, 255, 255, .08);

            backdrop-filter: blur(10px);
        }

        .topbar-avatar {
            width: 44px;
            height: 44px;

            border-radius: 14px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(135deg,
                    #ff2d20,
                    #ffb703);

            color: #fff;

            font-weight: 900;
        }

        .topbar-name {
            font-weight: 800;
            color: #fff;
        }

        .topbar-email {
            font-size: .78rem;
            color: rgba(255, 255, 255, .72);

            max-width: 180px;

            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media(max-width:768px) {

            .topbar-content {
                flex-direction: column;
                align-items: start;
            }

            .topbar-user {
                width: 100%;
            }

        }



        /* CONTENT */

        .dashboard-content {
            padding: 22px;

            background:
                linear-gradient(180deg,
                    #f8fafc,
                    #eef2f7);

            min-height: calc(100vh - 120px);
        }



        /* CARDS */

        .dashboard-card {
            background:
                linear-gradient(180deg,
                    rgba(255, 255, 255, .96),
                    rgba(255, 255, 255, .92));

            backdrop-filter: blur(12px);

            border-radius: 24px;

            border: 1px solid rgba(255, 255, 255, .7);

            padding: 22px;

            box-shadow:
                0 10px 30px rgba(15, 23, 42, .05),
                0 1px 2px rgba(15, 23, 42, .06);
        }



        /* MOBILE */

        @media(max-width:991px) {

            .sidebar {
                width: 90px;
            }

            .sidebar-brand span,
            .sidebar-link span {
                display: none;
            }

            .top-hero {
                padding: 18px;
            }

            .dashboard-content {
                padding: 18px;
            }
        }

        .form-label {
            font-size: .72rem;
            font-weight: 900;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .form-control {
            height: 46px;

            border-radius: 14px;

            border: 1px solid #dbe2ea;
            font-size: 0.92rem;
            font-weight: 700;
        }

        .form-control:focus {
            border-color: var(--brand);

            box-shadow:
                0 0 0 4px rgba(229, 9, 20, .12);
        }

        .btn-brand {
            height: 46px;
            font-size: 0.92rem;

            border: none;

            border-radius: 14px;

            padding: 0 22px;

            font-weight: 900;

            color: #fff;

            background:
                linear-gradient(135deg,
                    var(--brand),
                    #b20710);
        }

        .btn-brand:hover {
            color: #fff;

            transform: translateY(-1px);

            box-shadow:
                0 16px 35px rgba(229, 9, 20, .22);
        }

        @media(max-width:991px) {

            /* SIDEBAR */

            .sidebar {

                position: fixed;

                left: 0;
                right: 0;
                bottom: 0;

                width: 100%;
                height: 72px;

                z-index: 9999;

                padding: 10px 12px;

                background:
                    linear-gradient(135deg,
                        rgba(2, 6, 23, .98),
                        rgba(15, 23, 42, .98));

                backdrop-filter: blur(20px);

                border-top:
                    1px solid rgba(255, 255, 255, .06);

                display: flex;
                align-items: center;
                justify-content: center;
            }

            .sidebar::before {
                display: none;
            }


            /* BRAND HIDE */

            .sidebar-brand {
                display: none;
            }


            /* NAV */

            .sidebar-nav {

                width: 100%;

                display: flex;
                flex-direction: row;

                align-items: center;
                justify-content: space-around;

                gap: 0;
            }


            /* LINKS */

            .sidebar-link {

                width: 58px;
                height: 58px;

                padding: 0;

                border-radius: 18px;

                display: flex;
                align-items: center;
                justify-content: center;

                font-size: 1.2rem;

                position: relative;
            }

            .sidebar-link span {
                display: none;
            }

            .sidebar-link i {
                font-size: 1.15rem;
            }


            /* ACTIVE */

            .sidebar-link.active {

                background:
                    linear-gradient(135deg,
                        #e50914,
                        #ff7b00);

                color: #fff;

                box-shadow:
                    0 10px 25px rgba(229, 9, 20, .35);
            }


            /* CONTENT */

            .dashboard-content {
                padding: 16px;
                padding-bottom: 95px;
            }


            /* HERO */

            .top-hero {
                border-radius: 0 0 24px 24px;
            }

        }
    </style>

    @stack('css')

</head>

<body>

    <div class="dashboard-shell">


        <!-- SIDEBAR -->

        <aside class="sidebar">

            <div class="sidebar-brand">

                <div class="brand-icon">
                    <i class="bi bi-play-fill"></i>
                </div>

                <span>{{ env('APP_NAME') }}</span>

            </div>



            <nav class="sidebar-nav">

                <a href="{{ route('profile') }}"
                    class="sidebar-link {{ request()->routeIs('profile') ? 'active' : '' }}">

                    <i class="bi bi-person-circle"></i>

                    <span>Profile</span>

                </a>


                {{-- <a href="#"
                    class="sidebar-link {{ request()->routeIs('user.manage.plans') ? 'active' : '' }}">

                    <i class="bi bi-grid"></i>

                    <span>Plans</span>

                </a> --}}


                <a href="{{ route('payments') }}"
                    class="sidebar-link {{ request()->routeIs('payments') ? 'active' : '' }}">

                    <i class="bi bi-wallet"></i>

                    <span>Payments</span>

                </a>

                <a href="{{ route('requests') }}"
                    class="sidebar-link {{ request()->routeIs('requests') ? 'active' : '' }}">

                    <i class="bi bi-inbox"></i>

                    <span>Requests</span>

                </a>



                <a href="{{ route('user.logout') }}" class="sidebar-link logout-link">

                    <i class="bi bi-box-arrow-right"></i>

                    <span>Logout</span>

                </a>

            </nav>
        </aside>



        <!-- MAIN -->

        <main class="dashboard-main">


            <!-- HERO -->

            <section class="top-hero">

                <div class="topbar-content">

                    <div>

                        <h1>
                            @yield('page_title')
                        </h1>

                        <p>
                            @yield('page_description')
                        </p>

                    </div>


                    <!-- USER -->
                    <div class="topbar-user">

                        <div class="topbar-avatar">

                            {{ strtoupper(substr(data_get($user, 'name', 'U'), 0, 1)) }}

                        </div>

                        <div>

                            <div class="topbar-name">
                                {{ data_get($user, 'name') }}
                            </div>

                            <div class="topbar-email">
                                {{ data_get($user, 'email') }}
                            </div>

                        </div>

                    </div>

                </div>

            </section>



            <!-- CONTENT -->

            <section class="dashboard-content">

                @yield('content')

            </section>

        </main>

    </div>

    <script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('js')

</body>

</html>
