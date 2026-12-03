@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'id' => null,
    'required' => false,
    'full' => false,
    'hint' => null,
    'bag' => 'default',
])

@php
    $inputId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $hasError = $errors->getBag($bag)->has($name);
    $resolvedValue = $type === 'password' ? '' : old($name, $value);
@endphp

<div class="tln-field {{ $full ? 'tln-col-full' : '' }}">
    @if ($label)
        <label for="{{ $inputId }}" class="tln-label">
            {{ $label }}@if ($required)<span class="tln-req">*</span>@endif
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        type="{{ $type }}"
        name="{{ $name }}"
        value="{{ $resolvedValue }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'tln-control' . ($hasError ? ' is-invalid' : '')]) }}
    >

    @if ($hint)
        <small class="tln-hint">{{ $hint }}</small>
    @endif

    <x-form.error :name="$name" :bag="$bag" />
</div>
