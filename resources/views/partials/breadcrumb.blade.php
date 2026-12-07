@props(['items' => []])

<nav class="p2-breadcrumb-nav" aria-label="Breadcrumb">
    <ol class="p2-breadcrumb">
        <li>
            <a href="{{ route('home') }}">Beranda</a>
        </li>
        @foreach ($items as $item)
            <li class="p2-breadcrumb-sep" aria-hidden="true">
                <i data-lucide="chevron-right" width="14" height="14"></i>
            </li>
            <li>
                @if (!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
