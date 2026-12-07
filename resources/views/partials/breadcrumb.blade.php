@props(['items' => []])

<nav class="p2-breadcrumb-nav" aria-label="Breadcrumb">
    <ol class="p2-breadcrumb">
        <li class="p2-breadcrumb-item">
            <a href="{{ route('home') }}" class="p2-breadcrumb-link p2-breadcrumb-home">
                <span class="p2-breadcrumb-home-icon" aria-hidden="true">
                    <i data-lucide="home" width="13" height="13"></i>
                </span>
                <span>Beranda</span>
            </a>
        </li>
        @foreach ($items as $item)
            <li class="p2-breadcrumb-item">
                <span class="p2-breadcrumb-sep" aria-hidden="true">
                    <i data-lucide="chevron-right" width="14" height="14"></i>
                </span>
                @if (!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="p2-breadcrumb-link">{{ $item['label'] }}</a>
                @else
                    <span class="p2-breadcrumb-current" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
