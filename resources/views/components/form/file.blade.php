@props([
    'name',
    'label' => null,
    'id' => null,
    'accept' => null,
    'required' => false,
    'full' => false,
    'hint' => null,
    'bag' => 'default',
])

@php
    $fileId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $hasError = $errors->getBag($bag)->has($name);
@endphp

<div class="tln-field {{ $full ? 'tln-col-full' : '' }}">
    @if ($label)
        <label for="{{ $fileId }}" class="tln-label">
            {{ $label }}@if ($required)<span class="tln-req">*</span>@endif
        </label>
    @endif

    <input
        id="{{ $fileId }}"
        type="file"
        name="{{ $name }}"
        @if ($accept) accept="{{ $accept }}" @endif
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'tln-control' . ($hasError ? ' is-invalid' : '')]) }}
    >

    @if ($hint)
        <small class="tln-hint">{{ $hint }}</small>
    @endif

    <x-form.error :name="$name" :bag="$bag" />
</div>
