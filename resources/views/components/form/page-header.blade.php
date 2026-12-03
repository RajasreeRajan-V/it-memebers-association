@props([
    'title',
    'subtitle' => null,
    'backUrl' => null,
    'backLabel' => 'Back',
])

@once
    <link rel="stylesheet" href="{{ asset('css/tln-forms.css') }}">
@endonce

<div class="tln-form-header">
    <div>
        @if ($backUrl)
            <a href="{{ $backUrl }}" class="tln-form-back">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>{{ $backLabel }}</span>
            </a>
        @endif
        <h1 class="tln-form-title">{{ $title }}</h1>
        @if ($subtitle)
            <p class="tln-form-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div>{{ $actions }}</div>
    @endisset
</div>
