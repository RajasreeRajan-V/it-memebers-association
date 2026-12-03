@props([
    'name',
    'bag' => 'default',
])

@error($name, $bag)
    <span class="tln-error" role="alert">{{ $message }}</span>
@enderror
