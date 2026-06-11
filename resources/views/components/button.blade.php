{{-- File: resources/views/components/button.blade.php --}}
@props([
    'variant' => 'primary',
    'size'    => '',
    'icon'    => '',
    'href'    => '',
    'type'    => 'button',
])

@php
    $class = match($variant) {
        'secondary' => 'btn btn-secondary',
        'outline'   => 'btn btn-outline-primary',
        'danger'    => 'btn btn-danger',
        'success'   => 'btn btn-success',
        'light'     => 'btn btn-light',
        default     => 'btn btn-primary',
    };

    if ($size === 'sm') $class .= ' btn-sm';
    if ($size === 'lg') $class .= ' btn-lg';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>
        @if ($icon)<i class="bi {{ $icon }} me-1"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>
        @if ($icon)<i class="bi {{ $icon }} me-1"></i>@endif
        {{ $slot }}
    </button>
@endif
