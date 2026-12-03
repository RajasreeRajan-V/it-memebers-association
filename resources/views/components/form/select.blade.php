@props([
    'name',
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'id' => null,
    'required' => false,
    'full' => false,
    'hint' => null,
    'bag' => 'default',
])

@php
    $selectId = $id ?? str_replace(['[', ']'], ['_', ''], $name);
    $hasError = $errors->getBag($bag)->has($name);
    $selected = old($name, $value);
@endphp

<div class="tln-field {{ $full ? 'tln-col-full' : '' }}">
    @if ($label)
        <label for="{{ $selectId }}" class="tln-label">
            {{ $label }}@if ($required)<span class="tln-req">*</span>@endif
        </label>
    @endif

    <select
        id="{{ $selectId }}"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'tln-control' . ($hasError ? ' is-invalid' : '')]) }}
    >
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach ($options as $optKey => $optLabel)
            @php $optVal = is_int($optKey) ? $optLabel : $optKey; @endphp
            <option value="{{ $optVal }}" @selected((string) $selected === (string) $optVal)>
                {{ $optLabel }}
            </option>
        @endforeach

        {{ $slot }}
    </select>

    @if ($hint)
        <small class="tln-hint">{{ $hint }}</small>
    @endif

    <x-form.error :name="$name" :bag="$bag" />
</div>
