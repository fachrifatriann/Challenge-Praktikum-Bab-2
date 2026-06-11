{{-- File: resources/views/components/card.blade.php --}}
@props([
    'title'  => '',
    'shadow' => false,
    'border' => true,
])

<div {{ $attributes->merge(['class' => 'card' . ($shadow ? ' shadow' : '') . (!$border ? ' border-0' : '')]) }}>

    @if ($title)
    <div class="card-header fw-semibold">
        {{ $title }}
    </div>
    @endif

    @isset($header)
    <div class="card-header">
        {{ $header }}
    </div>
    @endisset

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
    <div class="card-footer text-muted">
        {{ $footer }}
    </div>
    @endisset

</div>
