{{-- File: resources/views/components/breadcrumb.blade.php --}}
{{--
    $items = [
        ['label' => 'Beranda', 'url' => '/'],
        ['label' => 'Blog',    'url' => '/blog'],
        ['label' => 'Artikel', 'url' => ''],   // url kosong = item aktif
    ]
--}}
@props(['items' => []])

@if (count($items))
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        @foreach ($items as $item)
            @if (!empty($item['url']))
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}" class="text-decoration-none text-danger">
                        {{ $item['label'] }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
