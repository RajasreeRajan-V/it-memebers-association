@php
    $prefix      = $routePrefix ?? 'student';
    $regStatus   = $myRegistrations[$event->id] ?? null;
    $registerUrl = \Illuminate\Support\Facades\Route::has($prefix . '.webinars.register')
                    ? route($prefix . '.webinars.register', $event)
                    : null;

    $variant = $regStatus === null ? 'primary' : ($regStatus === 'pending' ? 'warning' : 'success');
    $label   = $regStatus === null ? 'View Details' : ($regStatus === 'pending' ? '⏳ Waitlisted · Details' : '✓ Registered · Details');
@endphp

<button type="button"
        class="evm-btn evm-btn--{{ $variant }} {{ $class ?? '' }}"
        data-event="{{ json_encode($event->modalPayload($regStatus, $registerUrl), JSON_UNESCAPED_UNICODE) }}"
        onclick="evmOpen(this)">
    {{ $label }}
</button>