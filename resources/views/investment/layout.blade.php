<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Investment') | Tech Leaders Network</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root{--brand:#3364d7;--brand-dark:#2f57c9;--soft:#eef3ff;--ink:#111827;--mute:#6b7280;--line:#e5e7eb;--ok:#15803d;--warn:#b45309;--bad:#b91c1c}
        *{box-sizing:border-box}
        body{margin:0;background:#f7f9ff;color:var(--ink);font-family:"Inter","Segoe UI",system-ui,sans-serif;font-size:15px;line-height:1.5;display:flex;flex-direction:column;min-height:100vh}
        .inv-wrap{width:100%;flex:1 0 auto;max-width:1180px;margin:0 auto;padding:28px 20px 60px}
        .inv-head{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-bottom:22px}
        .inv-head h1{margin:0;font-size:1.55rem}
        .inv-head p{margin:4px 0 0;color:var(--mute)}
        .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:20px;box-shadow:0 2px 10px rgba(17,24,39,.04)}
        .card + .card{margin-top:18px}
        .card h2{margin:0 0 12px;font-size:1.05rem}
        .grid{display:grid;gap:18px}
        .grid-3{grid-template-columns:repeat(auto-fill,minmax(min(300px,100%),1fr))}
        .grid-2{grid-template-columns:repeat(auto-fit,minmax(min(280px,100%),1fr))}
        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 16px;border-radius:9px;border:1px solid var(--brand);background:var(--brand);color:#fff;font:inherit;font-weight:600;font-size:.88rem;cursor:pointer;text-decoration:none}
        .btn:hover{background:var(--brand-dark)}
        .btn-ghost{background:#fff;color:var(--brand)}
        .btn-ghost:hover{background:var(--soft)}
        .btn-danger{background:#fff;color:var(--bad);border-color:#fecaca}
        .btn-danger:hover{background:#fef2f2}
        .btn-ok{background:var(--ok);border-color:var(--ok)}
        .btn-sm{padding:6px 11px;font-size:.8rem}
        .badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.74rem;font-weight:700;background:#e5e7eb;color:#374151}
        .b-draft{background:#e5e7eb;color:#374151}.b-pending,.b-requested,.b-interested{background:#fef3c7;color:var(--warn)}
        .b-approved,.b-accepted,.b-confirmed{background:#dcfce7;color:var(--ok)}.b-rejected,.b-declined,.b-denied{background:#fee2e2;color:var(--bad)}
        .b-closed{background:#e0e7ff;color:#3730a3}.b-match{background:#dbeafe;color:#1d4ed8}
        .alert{padding:12px 16px;border-radius:10px;margin-bottom:18px;font-weight:500}
        .alert-success{background:#dcfce7;color:#166534}.alert-error{background:#fee2e2;color:#991b1b}
        .alert-info{background:#e0f2fe;color:#075985}
        label{display:block;font-weight:600;font-size:.86rem;margin:0 0 5px}
        input[type=text],input[type=number],input[type=url],input[type=datetime-local],select,textarea,input[type=file]{width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:9px;font:inherit;background:#fff}
        textarea{min-height:90px;resize:vertical}
        .field{margin-bottom:16px}.hint{color:var(--mute);font-size:.8rem;margin-top:4px}
        .err{color:var(--bad);font-size:.82rem;margin-top:4px}
        .checks{display:flex;flex-wrap:wrap;gap:8px 18px}.checks label{font-weight:500;display:flex;gap:6px;align-items:center;margin:0}
        .meta{color:var(--mute);font-size:.84rem}
        .kv{display:grid;grid-template-columns:170px 1fr;gap:8px 14px}.kv dt{color:var(--mute);font-weight:600}.kv dd{margin:0;white-space:pre-line}
        table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--line);vertical-align:top;font-size:.88rem}th{color:var(--mute);font-weight:600}
        .row{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
        .filters{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:18px}.filters input,.filters select{width:auto;min-width:150px}
        .pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
        .pill{padding:7px 14px;border-radius:999px;border:1px solid var(--line);background:#fff;color:var(--ink);text-decoration:none;font-weight:600;font-size:.84rem}
        .pill.active{background:var(--brand);border-color:var(--brand);color:#fff}
        .opp h3{margin:6px 0 4px;font-size:1.05rem}.opp .amt{font-weight:700;color:var(--brand);margin:8px 0}
        .empty{text-align:center;color:var(--mute);padding:38px 10px}
        details.inline{margin-top:8px}details.inline summary{cursor:pointer;color:var(--brand);font-weight:600;font-size:.84rem}
        .disclaimer{font-size:.78rem;color:var(--mute);margin-top:18px}
        @media(max-width:640px){.kv{grid-template-columns:1fr}.inv-head h1{font-size:1.3rem}.filters input,.filters select{width:100%;min-width:0}}
    </style>
    @stack('head')
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">
</head>
<body>
@php
    $hr = $headerRole ?? ($role ?? 'investor');
    $hdr = config("investment.headers.$hr");
@endphp
@if($hdr && view()->exists($hdr))
    @include($hdr)
@else
    @include('investment.partials.fallback-header', ['hr' => $hr])
@endif

<main class="inv-wrap">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">Please fix the highlighted problems and try again.</div>@endif

    @yield('content')
</main>

{{-- Footer --}}
@include('partials.footer')

@stack('scripts')
</body>
</html>