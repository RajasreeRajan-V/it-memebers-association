<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tech Leaders Network — One Platform, Endless Opportunities</title>

    <style>
     .inv-scope{--brand:#3364d7;--brand-dark:#2f57c9;--soft:#eef3ff;--ink:#111827;--mute:#6b7280;--line:#e5e7eb;--ok:#15803d;--warn:#b45309;--bad:#b91c1c;color:var(--ink);font-size:15px;line-height:1.5}
    .inv-scope, .inv-scope *{box-sizing:border-box}
    .inv-scope .inv-wrap{max-width:1180px;margin:0 auto;padding:28px 20px 60px}
    .inv-scope .inv-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:22px}
    .inv-scope .inv-head h1{margin:0;font-size:1.55rem}
    .inv-scope .inv-head p{margin:4px 0 0;color:var(--mute)}
    .inv-scope .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;box-shadow:0 2px 10px rgba(17,24,39,.04)}
    .inv-scope .card + .card{margin-top:18px}
    .inv-scope .card h2{margin:0 0 12px;font-size:1.05rem}
    .inv-scope .grid{display:grid;gap:18px}
    .inv-scope .grid-3{grid-template-columns:repeat(auto-fill,minmax(300px,1fr))}
    .inv-scope .grid-2{grid-template-columns:repeat(auto-fit,minmax(280px,1fr))}
    .inv-scope .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:9px;border:1px solid var(--brand);background:var(--brand);color:#fff;font:inherit;font-weight:600;font-size:.88rem;cursor:pointer;text-decoration:none}
    .inv-scope .btn:hover{background:var(--brand-dark)}
    .inv-scope .btn-ghost{background:#fff;color:var(--brand)}
    .inv-scope .btn-ghost:hover{background:var(--soft)}
    .inv-scope .btn-danger{background:#fff;color:var(--bad);border-color:#fecaca}
    .inv-scope .btn-danger:hover{background:#fef2f2}
    .inv-scope .btn-ok{background:var(--ok);border-color:var(--ok)}
    .inv-scope .btn-sm{padding:6px 11px;font-size:.8rem}
    .inv-scope .badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.74rem;font-weight:700;background:#e5e7eb;color:#374151}
    .inv-scope .b-draft{background:#e5e7eb;color:#374151}
    .inv-scope .b-pending,.inv-scope .b-requested,.inv-scope .b-interested{background:#fef3c7;color:var(--warn)}
    .inv-scope .b-approved,.inv-scope .b-accepted,.inv-scope .b-confirmed{background:#dcfce7;color:var(--ok)}
    .inv-scope .b-rejected,.inv-scope .b-declined,.inv-scope .b-denied{background:#fee2e2;color:var(--bad)}
    .inv-scope .b-closed{background:#e0e7ff;color:#3730a3}
    .inv-scope .b-match{background:#dbeafe;color:#1d4ed8}
    .inv-scope .alert{padding:12px 16px;border-radius:10px;margin-bottom:18px;font-weight:500}
    .inv-scope .alert-success{background:#dcfce7;color:#166534}
    .inv-scope .alert-error{background:#fee2e2;color:#991b1b}
    .inv-scope .alert-info{background:#e0f2fe;color:#075985}
    .inv-scope label{display:block;font-weight:600;font-size:.86rem;margin:0 0 5px}
    .inv-scope input[type=text],.inv-scope input[type=number],.inv-scope input[type=url],.inv-scope input[type=datetime-local],.inv-scope select,.inv-scope textarea,.inv-scope input[type=file]{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:9px;font:inherit;background:#fff}
    .inv-scope textarea{min-height:90px;resize:vertical}
    .inv-scope .field{margin-bottom:16px}
    .inv-scope .hint{color:var(--mute);font-size:.8rem;margin-top:4px}
    .inv-scope .err{color:var(--bad);font-size:.82rem;margin-top:4px}
    .inv-scope .checks{display:flex;flex-wrap:wrap;gap:8px 18px}
    .inv-scope .checks label{font-weight:500;display:flex;gap:6px;align-items:center;margin:0}
    .inv-scope .meta{color:var(--mute);font-size:.84rem}
    .inv-scope .kv{display:grid;grid-template-columns:170px 1fr;gap:8px 14px}
    .inv-scope .kv dt{color:var(--mute);font-weight:600}
    .inv-scope .kv dd{margin:0;white-space:pre-line}
    .inv-scope table{width:100%;border-collapse:collapse}
    .inv-scope th,.inv-scope td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line);vertical-align:top;font-size:.88rem}
    .inv-scope th{color:var(--mute);font-weight:600}
    .inv-scope .row{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
    .inv-scope .filters{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}
    .inv-scope .filters input,.inv-scope .filters select{width:auto;min-width:150px}
    .inv-scope .pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
    .inv-scope .pill{padding:7px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink);text-decoration:none;font-weight:600;font-size:.84rem}
    .inv-scope .pill.active{background:var(--brand);border-color:var(--brand);color:#fff}
    .inv-scope .opp h3{margin:6px 0 4px;font-size:1.05rem}
    .inv-scope .opp .amt{font-weight:700;color:var(--brand);margin:8px 0}
    .inv-scope .empty{text-align:center;color:var(--mute);padding:38px 10px}
    .inv-scope details.inline{margin-top:8px}
    .inv-scope details.inline summary{cursor:pointer;color:var(--brand);font-weight:600;font-size:.84rem}
    .inv-scope .disclaimer{font-size:.78rem;color:var(--mute);margin-top:18px}
    @media(max-width:640px){.inv-scope .kv{grid-template-columns:1fr}.inv-scope .inv-head h1{font-size:1.3rem}}
    </style>

    {{-- Bootstrap CSS --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Tailwind CSS (loaded ONCE, with the project config right after it) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Plus Jakarta Sans"', 'sans-serif'],
                        body: ['"Inter"', 'sans-serif'],
                    },
                    colors: {
                        ink:     '#12203D',
                        slate2:  '#5B6478',
                        brand:   '#3457D5',
                        brand2:  '#7B8FF7',
                        coral:   '#FF6B4A',
                        surface: '#F5F7FC',
                        line:    '#E8EAF3',
                        mint:    '#16A34A',
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(18,32,61,0.04), 0 8px 24px -12px rgba(18,32,61,0.10)',
                        cardHover: '0 4px 10px rgba(18,32,61,0.06), 0 16px 32px -14px rgba(52,87,213,0.18)',
                    }
                }
            }
        }
    </script>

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

    {{-- Google Fonts (Plus Jakarta Sans was missing before, so headings fell back to a default font) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet"
    >
    
    {{-- Main CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Profile CSS --}}
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">

    {{-- Page-specific styles --}}
    @stack('styles')

    {{-- Global Responsive & Mobile Ergonomics --}}
    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">
</head>

<body>

    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main Content --}}
    @yield('content')

    {{-- Footer --}}
    @include('partials.footer')


    {{-- =====================================================
         JAVASCRIPT
    ====================================================== --}}

    {{-- Navbar JS --}}
    <script src="{{ asset('js/navbar.js') }}"></script>

    {{-- Profile JS --}}
    <script src="{{ asset('js/profile.js') }}"></script>

    {{-- Bootstrap JS --}}
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
    </script>

    {{-- Page-specific JavaScript --}}
    @stack('scripts')

</body>

</html>