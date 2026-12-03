@props([
    'name',
    'label' => null,
    'value' => null,
    'rows' => 4,
    'id' => null,
    'required' => false,
    'full' => true,
    'hint' => null,
    'bag' => 'default',
])

@php
    $textareaId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $hasError = $errors->getBag($bag)->has($name);
@endphp

<div class="tln-field {{ $full ? 'tln-col-full' : '' }}">
    @if ($label)
        <label for="{{ $textareaId }}" class="tln-label">
            {{ $label }}@if ($required)<span class="tln-req">*</span>@endif
        </label>
    @endif

    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'tln-control' . ($hasError ? ' is-invalid' : '')]) }}
    >{{ old($name, $value) }}</textarea>

    @if ($hint)
        <small class="tln-hint">{{ $hint }}</small>
    @endif

    <x-form.error :name="$name" :bag="$bag" />
</div>
