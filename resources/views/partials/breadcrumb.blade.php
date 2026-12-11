@props(['items' => []])

@php
    $breadcrumbSchemaItems = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Beranda',
            'item' => route('home'),
        ],
    ];

    foreach ($items as $index => $item) {
        $entry = [
            '@type' => 'ListItem',
            'position' => $index + 2,
            'name' => html_entity_decode(strip_tags((string) $item['label']), ENT_QUOTES, 'UTF-8'),
        ];

        if (! empty($item['url'])) {
            $entry['item'] = $item['url'];
        } elseif ($index === count($items) - 1) {
            $entry['item'] = url()->current();
        }

        $breadcrumbSchemaItems[] = $entry;
    }

    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbSchemaItems,
    ];
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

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
