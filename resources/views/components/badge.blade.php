{{-- File: resources/views/components/badge.blade.php --}}
@props([
    'color'   => 'primary',
    'pill'    => false,
    'outline' => false,
])

@php
    $baseClass = $outline
        ? "badge border border-{$color} text-{$color} bg-transparent"
        : "badge bg-{$color}";
    if ($pill) $baseClass .= ' rounded-pill';
@endphp

<span {{ $attributes->merge(['class' => $baseClass]) }}>
    {{ $slot }}
</span>
