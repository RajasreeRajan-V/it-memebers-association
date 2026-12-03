{{-- Simple header used when a portal has no header configured in config/investment.php --}}
@php
    $links = [];
    if (array_key_exists($hr, config('investment.owner_roles'))) {
        $links[] = [route($hr . '.investments.index'), config("investment.owner_roles.$hr.section"), 'fa-seedling'];
    } elseif ($hr === 'admin') {
        $links[] = [route('admin.investments.index'), 'Investment Review', 'fa-clipboard-check'];
    }
@endphp
<style>
    .fb-head{background:linear-gradient(90deg,#2f57c9,#3364d7);color:#fff;position:sticky;top:0;z-index:50}
    .fb-in{max-width:1180px;margin:0 auto;padding:12px 20px;display:flex;flex-wrap:wrap;gap:14px;align-items:center}
    .fb-in a{color:#fff;text-decoration:none;font-weight:600;font-size:.9rem;padding:6px 12px;border-radius:8px}
    .fb-in a:hover{background:rgba(255,255,255,.15)}
    .fb-logo{margin-right:auto;display:flex;align-items:center}
    .fb-logo img{height:44px;background:#fff;border-radius:8px;padding:3px 8px}
</style>
<header class="fb-head">
    <div class="fb-in">
        <a class="fb-logo" href="{{ route('dashboard') }}"><img src="{{ asset('assets/img/logo1.webp') }}" alt="Tech Leaders Network"></a>
        <a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        @foreach($links as [$url, $label, $icon])
            <a href="{{ $url }}"><i class="fa-solid {{ $icon }}"></i> {{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('membership-logout') }}" style="margin:0">
            @csrf
            <button type="submit" style="background:none;border:0;color:#fff;font-weight:600;cursor:pointer;font-size:.9rem"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </div>
</header>
