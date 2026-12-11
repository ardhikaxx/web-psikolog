@php
    $data = require resource_path('views/partials/artikel-data.php');
    $articles = $data['articles'];
    $articleCategories = $data['articleCategories'];
    $featuredArticle = collect($articles)->firstWhere('featured', true) ?? collect($articles)->first();
    $popularArticles = collect($articles)->where('popular', true)->take(4);
@endphp

@extends('layouts.app')

@section('title', 'Artikel Edukasi Psikologi | P2JAPSI Bekasi')
@section('meta_description', 'Pusat artikel dan edukasi psikologi P2JAPSI: psikologi anak, remaja, dewasa, hubungan & keluarga, pendidikan, dunia kerja, pengembangan diri, dan kesehatan mental.')
@section('meta_keywords', 'artikel psikologi, edukasi kesehatan mental, tips parenting anak, psikologi remaja, psikotes kerja, pengembangan diri, psikolog bekasi')
@section('og_image', $featuredArticle['image'])
@section('og_image_alt', $featuredArticle['image_alt'])

@php
    $articleListItems = array_values($articles);
    $artikelListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Artikel Edukasi Psikologi P2JAPSI',
        'url' => url()->current(),
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => count($articleListItems),
            'itemListElement' => array_map(
                static fn (array $item, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'url' => route('artikel.' . $item['slug']),
                    'name' => $item['title'],
                ],
                $articleListItems,
                array_keys($articleListItems)
            ),
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($artikelListSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Artikel'],
            ],
        ])
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-8 reveal-up">
                <span class="p2-pill-tag mb-3">Edukasi Psikologi P2JAPSI</span>
                <h1 class="p2-page-title">Artikel &amp; Wawasan Psikologi</h1>
                <p class="p2-lead mb-0">
                    Kumpulan bacaan edukatif yang ditulis dengan bahasa hangat dan mudah dipahami seputar tumbuh kembang anak, remaja, relasi pasangan, pendidikan, dunia kerja, dan kesehatan mental.
                </p>
            </div>
        </div>

        <!-- Hero Artikel Unggulan -->
        <article class="p2-card p-4 p-lg-5 reveal-up" style="background: var(--p2-white);">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="p2-hero-photo-frame">
                        <img src="{{ $featuredArticle['image'] }}" alt="{{ $featuredArticle['image_alt'] }}">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="p2-pill-tag p2-pill-tag--orange">Artikel Unggulan</span>
                        <span class="p2-pill-tag">{{ $featuredArticle['category'] }}</span>
                        <span class="small fw-semibold" style="color: var(--p2-blue-dark);">Penerbit: {{ $featuredArticle['publisher'] }}</span>
                        <span class="small text-muted">{{ $featuredArticle['date'] }}</span>
                    </div>
                    <h2 class="h2 fw-bold mb-3">{{ $featuredArticle['title'] }}</h2>
                    <p class="mb-4">{{ $featuredArticle['summary'] }}</p>
                    <a href="{{ route('artikel.' . $featuredArticle['slug']) }}" class="btn-p2-primary">
                        <span>Baca Artikel Unggulan</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Eksplorasi Artikel: Search + Filter Kategori + Daftar + Pagination -->
<section class="p2-section p2-surface-white" id="p2ArticleExplorer">
    <div class="container">
        <div class="row g-4 align-items-center justify-content-between mb-4 reveal-up">
            <div class="col-lg-7">
                <h2 class="h3 fw-bold mb-1">Jelajahi Artikel Terbaru</h2>
                <p class="small mb-0" id="p2ArticleCount">Menampilkan {{ count($articles) }} artikel edukasi</p>
            </div>
            <div class="col-lg-5">
                <label for="p2ArticleSearch" class="visually-hidden">Cari artikel psikologi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-4 ps-3" style="border-color: var(--p2-border-strong);">
                        <i data-lucide="search" width="18" height="18" class="text-muted" aria-hidden="true"></i>
                    </span>
                    <input
                        type="search"
                        id="p2ArticleSearch"
                        class="form-control p2-form-control border-start-0 rounded-end-4"
                        placeholder="Cari topik, judul, atau kata kunci...">
                </div>
            </div>
        </div>

        <!-- Filter Kategori -->
        <div class="d-flex flex-wrap gap-2 mb-5 reveal-up" role="group" aria-label="Filter kategori artikel">
            @foreach ($articleCategories as $cat)
                <button
                    type="button"
                    class="p2-filter-btn {{ $cat === 'Semua' ? 'is-active' : '' }}"
                    data-category-filter="{{ $cat }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-4" id="p2ArticleGrid">
                    @foreach ($articles as $item)
                        <div
                            class="col-md-6"
                            data-article-card
                            data-category="{{ $item['category'] }}"
                            data-title="{{ $item['title'] }}"
                            data-summary="{{ $item['publisher'] }} {{ $item['summary'] }}">
                            <article class="p2-media-card">
                                <div class="p2-media-thumb">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['image_alt'] }}" loading="lazy" decoding="async">
                                </div>
                                <div class="p2-media-body">
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                        <span class="p2-pill-tag p2-pill-tag--{{ $item['tone'] }}" style="font-size: 0.75rem;">{{ $item['category'] }}</span>
                                        <span class="small text-muted">{{ $item['date'] }}</span>
                                    </div>
                                    <div class="small fw-semibold mb-1" style="color: var(--p2-blue-dark);">
                                        Penerbit: {{ $item['publisher'] }}
                                    </div>
                                    <h3 class="h5 fw-bold mb-2">{{ $item['title'] }}</h3>
                                    <p class="small mb-4 flex-grow-1">{{ $item['summary'] }}</p>
                                    <a href="{{ route('artikel.' . $item['slug']) }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                                        <span>Baca Selengkapnya</span>
                                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <!-- Empty State -->
                <div class="p2-card text-center py-5 d-none" id="p2ArticleEmpty">
                    <div class="p2-icon-box p2-icon-box--blue mx-auto">
                        <i data-lucide="file-search" width="24" height="24" aria-hidden="true"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2">Artikel Belum Ditemukan</h3>
                    <p class="small mb-3">Tidak ada artikel yang cocok dengan kata kunci atau kategori yang dipilih.</p>
                    <button type="button" class="btn-p2-outline" id="p2ArticleReset">Tampilkan Semua Artikel</button>
                </div>

                <!-- JS Pagination -->
                <nav class="mt-5" aria-label="Navigasi halaman artikel">
                    <ul class="pagination justify-content-center gap-1" id="p2ArticlePagination"></ul>
                </nav>
            </div>

            <!-- Sidebar Artikel Pilihan & Ajakan Konsultasi -->
            <aside class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    <div class="p2-card" style="background-color: var(--p2-cream);">
                        <h3 class="h5 fw-bold mb-3">Artikel Pilihan</h3>
                        <div class="d-flex flex-column gap-3">
                            @foreach ($popularArticles as $pop)
                                <a href="{{ route('artikel.' . $pop['slug']) }}" class="text-decoration-none d-block pb-3 border-bottom">
                                    <span class="small fw-semibold d-block mb-1" style="color: var(--p2-blue-dark);">{{ $pop['category'] }} &bull; {{ $pop['publisher'] }}</span>
                                    <span class="font-display fw-bold text-dark d-block mb-1" style="font-size: 0.95rem; line-height: 1.4;">{{ $pop['title'] }}</span>
                                    <span class="small text-muted d-block">{{ $pop['date'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="p2-card" style="background-color: var(--p2-blue-soft); border-color: transparent;">
                        <h3 class="h5 fw-bold mb-2">Butuh Konsultasi Langsung?</h3>
                        <p class="small text-dark mb-3">
                            Artikel edukasi membantu menambah pemahaman, namun setiap situasi pribadi sering memerlukan pendampingan khusus bersama psikolog.
                        </p>
                        <a href="{{ route('pendaftaran') }}" class="btn-p2-primary w-100">
                            <span>Jadwalkan Konsultasi</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
