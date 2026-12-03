@props([
    'title' => null,
    'description' => null,
    'columns' => 2,
])

<div {{ $attributes->merge(['class' => 'tln-form-card']) }}>
    @if ($title || $description)
        <div class="tln-form-card-head">
            @if ($title)
                <h2 class="tln-form-card-title">{{ $title }}</h2>
            @endif
            @if ($description)
                <p class="tln-form-card-desc">{{ $description }}</p>
            @endif
        </div>
    @endif

    <div class="{{ $columns === 2 ? 'tln-form-grid' : '' }}">
        {{ $slot }}
    </div>
</div>
