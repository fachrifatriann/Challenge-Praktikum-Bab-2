{{-- File: resources/views/components/alert.blade.php --}}
@props([
    'type' => 'info',
    'title' => '',
    'dismissible' => true,
])

@php
    $config = [
        'success' => ['icon' => 'bi-check-circle-fill', 'class' => 'alert-success'],
        'danger'  => ['icon' => 'bi-x-circle-fill',     'class' => 'alert-danger'],
        'warning' => ['icon' => 'bi-exclamation-triangle-fill', 'class' => 'alert-warning'],
        'info'    => ['icon' => 'bi-info-circle-fill',  'class' => 'alert-info'],
    ];
    $icon  = $config[$type]['icon'] ?? $config['info']['icon'];
    $class = $config[$type]['class'] ?? $config['info']['class'];
@endphp

<div {{ $attributes->merge(['class' => "alert $class " . ($dismissible ? 'alert-dismissible fade show' : '')]) }} role="alert">
    <i class="bi {{ $icon }} me-2"></i>
    @if ($title)
        <strong>{{ $title }}</strong>
    @endif
    {{ $slot }}
    @if ($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    @endif
</div>
