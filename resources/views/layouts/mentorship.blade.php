<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Mentorship Program') - Tech Leaders Network
    </title>

    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet"
    >

    {{-- Main CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Profile CSS --}}
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">

    {{-- =====================================================
         MENTORSHIP LAYOUT CSS
    ====================================================== --}}
    <style>
        :root {
            --mentor-primary: #3376F2;
            --mentor-primary-dark: #245ED1;
            --mentor-primary-light: #EEF4FF;
            --mentor-navy: #0F172A;
            --mentor-text: #172033;
            --mentor-muted: #64748B;
            --mentor-border: #E2E8F0;
            --mentor-bg: #F7F9FC;
            --mentor-white: #FFFFFF;
            --mentor-green: #16A34A;
            --mentor-orange: #F59E0B;
            --mentor-red: #DC2626;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--mentor-bg);
            color: var(--mentor-text);
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* =====================================================
           PAGE WRAPPER
        ====================================================== */

        .mentorship-page {
            min-height: calc(100vh - 80px);
            padding: 35px 20px 60px;
        }

        .mentorship-container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
        }

        /* =====================================================
           HERO
        ====================================================== */

        .hero {
            background: linear-gradient(
                135deg,
                #ffffff 0%,
                #f4f8ff 100%
            );

            border: 1px solid var(--mentor-border);
            border-radius: 22px;
            padding: 38px 40px;
            margin-bottom: 25px;

            box-shadow: 0 8px 30px rgba(15, 23, 42, 0.05);
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border-radius: 50px;

            background: var(--mentor-primary-light);
            color: var(--mentor-primary);

            font-size: 12px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;

            margin-bottom: 12px;
        }

        .hero h1 {
            margin: 0 0 12px;
            color: var(--mentor-navy);
            font-size: 34px;
            font-weight: 800;
            line-height: 1.25;
        }

        .hero h1 .accent {
            color: var(--mentor-primary);
        }

        .hero p {
            max-width: 720px;
            margin: 0;
            color: var(--mentor-muted);
            font-size: 15px;
            line-height: 1.7;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 23px;
        }

        /* =====================================================
           BUTTONS
        ====================================================== */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            min-height: 42px;
            padding: 10px 18px;

            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;

            transition: all .2s ease;
        }

        .btn-primary {
            background: var(--mentor-primary);
            border: 1px solid var(--mentor-primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--mentor-primary-dark);
            border-color: var(--mentor-primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-outline {
            background: #fff;
            border: 1px solid var(--mentor-border);
            color: var(--mentor-text);
        }

        .btn-outline:hover {
            border-color: var(--mentor-primary);
            color: var(--mentor-primary);
            background: var(--mentor-primary-light);
        }

        /* =====================================================
           CARDS
        ====================================================== */

        .card {
            background: var(--mentor-white);
            border: 1px solid var(--mentor-border);
            border-radius: 18px;
            box-shadow: 0 5px 22px rgba(15, 23, 42, .04);
            overflow: hidden;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 20px 22px;
            background: #fff;

            border-bottom: 1px solid var(--mentor-border);
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 12px;

            color: var(--mentor-navy);
            font-family: 'Poppins', sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .card-sub {
            margin-top: 3px;
            color: var(--mentor-muted);
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 400;
        }

        .card-body {
            padding: 22px;
        }

        .icon-circle {
            width: 42px;
            height: 42px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 12px;
            background: var(--mentor-primary-light);
            color: var(--mentor-primary);

            font-size: 17px;
        }

        /* =====================================================
           STAT ROW
        ====================================================== */

        .stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .stat-box {
            background: #fff;
            border: 1px solid var(--mentor-border);
            border-radius: 16px;
            padding: 22px;

            box-shadow: 0 5px 18px rgba(15, 23, 42, .035);
        }

        .stat-box .num {
            color: var(--mentor-navy);
            font-family: 'Poppins', sans-serif;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 8px;
        }

        .stat-box .lbl {
            color: var(--mentor-muted);
            font-size: 13px;
            font-weight: 500;
        }

        /* =====================================================
           TWO COLUMN GRID
        ====================================================== */

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        /* =====================================================
           MENTEE CARD
        ====================================================== */

        .mentee-card {
            margin: 0 22px;
            padding: 18px;

            border: 1px solid var(--mentor-border);
            border-radius: 14px;

            background: #fff;
        }

        .mentee-card:last-child {
            margin-bottom: 22px;
        }

        .mentee-card .top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
        }

        .mentee-card .person {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .mentee-card .avatar {
            width: 46px;
            height: 46px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 50%;
            background: var(--mentor-primary-light);
            color: var(--mentor-primary);

            font-weight: 700;
            overflow: hidden;
        }

        .mentee-card .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mentee-card .name {
            color: var(--mentor-navy);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 700;
        }

        .mentee-card .role {
            margin-top: 3px;
            color: var(--mentor-muted);
            font-size: 12px;
        }

        /* =====================================================
           STATUS BADGES
        ====================================================== */

        .status {
            display: inline-flex;
            align-items: center;

            padding: 6px 10px;

            border-radius: 50px;

            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-active,
        .status-confirmed,
        .status-completed {
            background: #ECFDF3;
            color: var(--mentor-green);
        }

        .status-pending,
        .status-scheduled {
            background: #FFF7ED;
            color: var(--mentor-orange);
        }

        .status-rejected,
        .status-cancelled {
            background: #FEF2F2;
            color: var(--mentor-red);
        }

        /* =====================================================
           INFO ROW
        ====================================================== */

        .info-row {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;

            margin-top: 14px;
            padding-top: 14px;

            border-top: 1px solid var(--mentor-border);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 7px;

            color: var(--mentor-muted);
            font-size: 12px;
        }

        .info-item i {
            color: var(--mentor-primary);
        }

        /* =====================================================
           LINKS
        ====================================================== */

        .link-more {
            color: var(--mentor-primary);
            font-size: 13px;
            font-weight: 600;
        }

        .link-more:hover {
            color: var(--mentor-primary-dark);
        }

        /* =====================================================
           EMPTY STATE
        ====================================================== */

        .empty-state {
            padding: 42px 25px;
            text-align: center;
        }

        .empty-state .empty-icon {
            width: 55px;
            height: 55px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;
            background: var(--mentor-primary-light);
            color: var(--mentor-primary);

            margin-bottom: 14px;
            font-size: 21px;
        }

        .empty-state h3 {
            margin: 0 0 7px;

            color: var(--mentor-navy);
            font-size: 16px;
            font-weight: 700;
        }

        .empty-state p {
            max-width: 450px;
            margin: 0 auto;

            color: var(--mentor-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 900px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .stat-row {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 700px) {
            .mentorship-page {
                padding: 20px 14px 40px;
            }

            .hero {
                padding: 28px 22px;
                border-radius: 17px;
            }

            .hero h1 {
                font-size: 27px;
            }

            .stat-row {
                grid-template-columns: 1fr;
            }

            .card-header {
                padding: 17px;
            }

            .mentee-card {
                margin-left: 15px;
                margin-right: 15px;
            }
        }

        @media (max-width: 480px) {
            .actions {
                flex-direction: column;
            }

            .actions .btn {
                width: 100%;
            }

            .hero p {
                font-size: 14px;
            }
        }
    </style>

    @stack('styles')

    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">
</head>

<body>

    {{-- =====================================================
         EXISTING WEBSITE NAVBAR
    ====================================================== --}}
    @include('partials.navbar')


    {{-- =====================================================
         MENTORSHIP CONTENT
    ====================================================== --}}
    <main class="mentorship-page">
        <div class="mentorship-container">

            @yield('content')

        </div>
    </main>


    {{-- =====================================================
         EXISTING WEBSITE FOOTER
    ====================================================== --}}
    @include('partials.footer')


    {{-- =====================================================
         JAVASCRIPT
    ====================================================== --}}

    <script src="{{ asset('js/navbar.js') }}"></script>

    <script src="{{ asset('js/profile.js') }}"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>

</html>