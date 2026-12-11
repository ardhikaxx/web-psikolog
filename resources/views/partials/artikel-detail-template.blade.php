@php
    $data = require resource_path('views/partials/artikel-data.php');
    $articles = $data['articles'];
    $article = $articles[$slug];
    $relatedArticles = collect($articles)
        ->reject(fn ($item) => $item['slug'] === $slug)
        ->take(3);
@endphp

@extends('layouts.app')

@section('title', $article['title'] . ' | Artikel Edukasi P2JAPSI')
@section('meta_description', $article['summary'])
@section('meta_keywords', implode(', ', [strtolower($article['category']), 'artikel psikologi', 'edukasi psikologi bekasi', 'psikolog bekasi', 'p2japsi']))
@section('meta_author', $article['author'])
@section('og_type', 'article')
@section('og_image', $article['image'])
@section('og_image_alt', $article['image_alt'])

@push('meta')
<meta property="article:published_time" content="{{ $article['date_iso'] }}">
<meta property="article:section" content="{{ $article['category'] }}">
@endpush

@php
    $articleSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article['title'],
        'description' => $article['summary'],
        'image' => $article['image'],
        'datePublished' => $article['date_iso'],
        'inLanguage' => 'id-ID',
        'articleSection' => $article['category'],
        'isBasedOn' => $article['source_url'],
        'author' => [
            '@type' => 'Person',
            'name' => $article['author'],
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => $article['publisher'],
        ],
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => url()->current(),
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<section class="p2-page-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal-up">
                @include('partials.breadcrumb', [
                    'items' => [
                        ['label' => 'Artikel', 'url' => route('artikel.index')],
                        ['label' => $article['title']],
                    ],
                ])
                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                    <span class="p2-pill-tag p2-pill-tag--{{ $article['tone'] }}">{{ $article['category'] }}</span>
                    <span class="small fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--p2-blue-dark);">
                        <i data-lucide="building-2" width="15" height="15" aria-hidden="true"></i>
                        <span>Penerbit: {{ $article['publisher'] }}</span>
                    </span>
                    <span class="small text-muted d-inline-flex align-items-center gap-1">
                        <i data-lucide="calendar" width="15" height="15" aria-hidden="true"></i>
                        <span>{{ $article['date'] }}</span>
                    </span>
                    <span class="small text-muted d-inline-flex align-items-center gap-1">
                        <i data-lucide="clock" width="15" height="15" aria-hidden="true"></i>
                        <span>{{ $article['read_time'] }}</span>
                    </span>
                </div>
                <h1 class="p2-page-title mb-3">{{ $article['title'] }}</h1>
                <p class="p2-lead mb-0">{{ $article['summary'] }}</p>
            </div>
        </div>
    </div>
</section>

<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="p2-hero-photo-frame mb-5 reveal-fade" style="aspect-ratio: 16 / 9;">
                    <img src="{{ $article['image'] }}" alt="{{ $article['image_alt'] }}">
                </div>

                <article class="p2-article-prose mx-auto reveal-up">
                    @foreach ($article['sections'] as $sec)
                        @if (!empty($sec['heading']))
                            <h2>{{ $sec['heading'] }}</h2>
                        @endif
                        @foreach ($sec['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                        @if (!empty($sec['bullets']))
                            <ul>
                                @foreach ($sec['bullets'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @endforeach
                </article>

                <!-- Referensi & Sumber Artikel Asli -->
                <div class="p2-card p-4 mt-5 reveal-up" style="background-color: var(--p2-blue-soft); border-color: transparent;">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div>
                            <span class="small fw-bold text-uppercase d-block mb-1" style="color: var(--p2-blue-dark); letter-spacing: 0.04em;">Sumber Artikel Asli Indonesia</span>
                            <p class="small text-dark mb-1">
                                Ringkasan edukasi ini disusun mengacu pada artikel terbitan <strong>{{ $article['publisher'] }}</strong> ({{ $article['author'] }}) pada <strong>{{ $article['date'] }}</strong>.
                            </p>
                        </div>
                        <a href="{{ $article['source_url'] }}" target="_blank" rel="noopener noreferrer" class="btn-p2-outline bg-white flex-shrink-0">
                            <span>Buka Artikel {{ $article['publisher'] }}</span>
                            <i data-lucide="external-link" width="16" height="16" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- Ajakan Mengenal Layanan P2JAPSI -->
                <div class="p2-card p-4 p-lg-5 mt-4 reveal-up" style="background-color: var(--p2-cream);">
                    <div class="row align-items-center g-4">
                        <div class="col-md-8">
                            <span class="p2-pill-tag mb-2">Edukasi &amp; Pendampingan P2JAPSI</span>
                            <h2 class="h4 fw-bold mb-2">Ingin Berdiskusi Lebih Lanjut Seputar Topik Ini?</h2>
                            <p class="mb-0">
                                P2JAPSI melayani dengan hati dan empati untuk mendampingi kebutuhan psikologis Anda dan keluarga di Harapan Indah, Bekasi.
                            </p>
                        </div>
                        <div class="col-md-4 d-flex flex-column gap-2">
                            <a href="{{ $article['service_url'] }}" class="btn-p2-primary">
                                <span>{{ $article['service_title'] }}</span>
                            </a>
                            <a href="{{ route('pendaftaran') }}" class="btn-p2-outline bg-white">
                                <span>Daftar Konsultasi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Artikel Terkait -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 reveal-up">
            <div>
                <span class="p2-pill-tag p2-pill-tag--green mb-2">Bacaan Lainnya</span>
                <h2 class="p2-section-title mb-0">Artikel Edukasi Terkait</h2>
            </div>
            <a href="{{ route('artikel.index') }}" class="btn-p2-outline bg-white">
                <span>Semua Artikel</span>
                <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($relatedArticles as $rel)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <article class="p2-media-card">
                        <div class="p2-media-thumb">
                            <img src="{{ $rel['image'] }}" alt="{{ $rel['image_alt'] }}">
                        </div>
                        <div class="p2-media-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="p2-pill-tag p2-pill-tag--{{ $rel['tone'] }}" style="font-size: 0.75rem;">{{ $rel['category'] }}</span>
                                <span class="small text-muted">{{ $rel['date'] }}</span>
                            </div>
                            <div class="small fw-semibold mb-1" style="color: var(--p2-blue-dark);">
                                Penerbit: {{ $rel['publisher'] }}
                            </div>
                            <h3 class="h5 fw-bold mb-2">{{ $rel['title'] }}</h3>
                            <p class="small mb-4 flex-grow-1">{{ $rel['summary'] }}</p>
                            <a href="{{ route('artikel.' . $rel['slug']) }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                                <span>Baca Selengkapnya</span>
                                <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
