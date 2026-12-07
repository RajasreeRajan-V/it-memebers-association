@props([
    'user' => null,
    'name' => null,
    'avatarUrl' => null,
    'sizeClass' => 'w-8 h-8 text-xs',
])

@php
    $displayName = $name ?? ($user?->name ?? 'Member');
    $initial = strtoupper(mb_substr(trim($displayName), 0, 1) ?: 'M');
    $resolvedUrl = $avatarUrl ?? ($user && method_exists($user, 'profilePhotoUrl') ? $user->profilePhotoUrl() : null);
@endphp

<span class="inline-flex items-center justify-center rounded-full overflow-hidden shrink-0 bg-blue-100 text-blue-700 font-bold select-none {{ $sizeClass }}"
      style="border-radius: 9999px;">
    @if ($resolvedUrl)
        <img
            src="{{ $resolvedUrl }}"
            alt="{{ $displayName }}"
            class="w-full h-full object-cover rounded-full"
            style="width:100%;height:100%;object-fit:cover;border-radius:9999px;"
            onerror="this.style.display='none'; if(this.nextElementSibling){this.nextElementSibling.style.display='inline-flex';}"
        >
        <span style="display:none;align-items:center;justify-content:center;width:100%;height:100%;">{{ $initial }}</span>
    @else
        <span>{{ $initial }}</span>
    @endif
</span>
