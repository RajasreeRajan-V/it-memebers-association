@props([
    'name',
    'label',
    'value' => '1',
    'checked' => false,
    'id' => null,
    'required' => false,
    'full' => true,
    'bag' => 'default',
])

@php
    $checkId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $isChecked = old($name) !== null ? (bool) old($name) : (bool) $checked;
@endphp

<div class="tln-field {{ $full ? 'tln-col-full' : '' }}">
    <label for="{{ $checkId }}" class="tln-check-wrap">
        <input
            id="{{ $checkId }}"
            type="checkbox"
            name="{{ $name }}"
            value="{{ $value }}"
            @checked($isChecked)
            {{ $required ? 'required' : '' }}
            {{ $attributes }}
        >
        <span>{{ $label }}@if ($required)<span class="tln-req">*</span>@endif</span>
    </label>

    <x-form.error :name="$name" :bag="$bag" />
</div>
