@php
    $timData = require resource_path('views/partials/tim-data.php');
    $allMembers = collect($timData['psychologists'])
        ->merge(collect($timData['hypnotherapists'])->where('slug', 'yusron-afinanto'))
        ->values();

    $member = $allMembers->firstWhere('slug', $slug);
    $otherMembers = $allMembers
        ->reject(fn (array $item): bool => $item['slug'] === $slug)
        ->take(3);
@endphp

@extends('layouts.app')

@section('title', $member['name'] . ' | ' . $member['parent_label'] . ' P2JAPSI Bekasi')
@section('meta_description', $member['summary'])
@section('meta_keywords', implode(', ', array_merge([$member['name'], strtolower($member['role_badge']), 'psikolog bekasi', 'psikolog harapan indah'], array_slice($member['cases'], 0, 5))))
@section('og_type', 'profile')
@section('og_image', $member['image'])
@section('og_image_alt', $member['image_alt'])

@php
    $knowsAbout = array_values(array_unique(array_merge($member['cases'] ?? [], $member['skills'] ?? [])));
    $personSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        '@id' => url()->current() . '#person',
        'name' => $member['name'],
        'jobTitle' => $member['role_badge'],
        'description' => $member['summary'],
        'image' => $member['image'],
        'url' => url()->current(),
        'worksFor' => [
            '@type' => 'MedicalBusiness',
            '@id' => url('/') . '#organization',
            'name' => 'P2JAPSI – Layanan Jasa Psikologi',
        ],
    ];

    if (! empty($member['education'])) {
        $personSchema['alumniOf'] = array_map(
            static fn (string $edu): array => ['@type' => 'EducationalOrganization', 'name' => $edu],
            $member['education']
        );
    }

    if (! empty($knowsAbout)) {
        $personSchema['knowsAbout'] = $knowsAbout;
    }

    if (! empty($member['licenses'])) {
        $personSchema['identifier'] = $member['licenses'];
    }
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($personSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => $member['parent_label'], 'url' => $member['parent_url']],
                ['label' => $member['name']],
            ],
        ])
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-md-5 col-lg-4 reveal-up">
                <div class="p2-portrait-frame p2-portrait-frame--photo">
                    <img
                        src="{{ $member['image'] }}"
                        alt="{{ $member['image_alt'] }}"
                        class="p2-portrait-cutout">
                </div>
            </div>
            <div class="col-md-7 col-lg-8 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--{{ $member['tone'] }} mb-3">{{ $member['role_badge'] }}</span>
                <h1 class="p2-page-title mb-2">{{ $member['name'] }}</h1>
                <p class="fs-5 fw-semibold mb-3" style="color: var(--p2-blue-dark);">
                    {{ $member['headline'] }}
                </p>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach ($member['licenses'] as $lic)
                        <span class="badge rounded-pill text-bg-light border fw-semibold text-dark px-3 py-2">{{ $lic }}</span>
                    @endforeach
                    @if (!empty($member['experience']))
                        <span class="badge rounded-pill border fw-semibold px-3 py-2" style="background: var(--p2-orange-soft); color: var(--p2-orange-dark); border-color: transparent;">{{ $member['experience'] }}</span>
                    @endif
                </div>
                <p class="p2-lead mb-4">{{ $member['summary'] }}</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Daftar Konsultasi</span>
                        <i data-lucide="calendar-check" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a
                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan jadwal konsultasi bersama ' . $member['name'] . '.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-outline">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                        <span>Tanya Jadwal via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8 reveal-up">
                <h2 class="h3 fw-bold mb-3">Profil &amp; Fokus Pendampingan</h2>
                @foreach ($member['bio'] as $paragraph)
                    <p class="mb-3">{{ $paragraph }}</p>
                @endforeach

                @if (!empty($member['education']))
                    <h2 class="h3 fw-bold mb-3 mt-4">Latar Belakang Pendidikan</h2>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-4">
                        @foreach ($member['education'] as $edu)
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="graduation-cap" width="18" height="18" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>{{ $edu }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <h2 class="h3 fw-bold mb-3 mt-4">Case yang Ditangani</h2>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($member['cases'] as $caseItem)
                        <span class="p2-case-chip">{{ $caseItem }}</span>
                    @endforeach
                </div>

                @if (!empty($member['skills']))
                    <h2 class="h3 fw-bold mb-3 mt-4">Keahlian Pendekatan Terapi</h2>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($member['skills'] as $skill)
                            <span class="p2-case-chip" style="background: var(--p2-blue-soft); border-color: transparent; color: var(--p2-blue-dark);">{{ $skill }}</span>
                        @endforeach
                    </div>
                @endif

                <h2 class="h3 fw-bold mb-3 mt-4">Layanan Terkait di P2JAPSI</h2>
                <div class="row g-3">
                    @foreach ($member['service_links'] as $svc)
                        <div class="col-sm-6">
                            <a href="{{ $svc['url'] }}" class="text-decoration-none d-block p-3 rounded-4 border bg-light bg-opacity-50 h-100 p2-card--hover">
                                <h3 class="h6 fw-bold text-dark mb-1">{{ $svc['title'] }}</h3>
                                <p class="small text-muted mb-2">{{ $svc['desc'] }}</p>
                                <span class="small fw-semibold d-inline-flex align-items-center gap-1" style="color: var(--p2-blue-dark);">
                                    <span>Pelajari Layanan</span>
                                    <i data-lucide="arrow-right" width="14" height="14" aria-hidden="true"></i>
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 reveal-up">
                <div class="d-flex flex-column gap-4">
                    <div class="p2-card p2-card--fit" style="background-color: var(--p2-cream);">
                        <h3 class="h5 fw-bold mb-3">Informasi Pelayanan</h3>
                        <ul class="list-unstyled mb-4 d-flex flex-column gap-3 small">
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="badge-check" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                                <div>
                                    <strong class="d-block text-dark">Nomor Izin Praktik Resmi</strong>
                                    @foreach ($member['licenses'] as $lic)
                                        <span class="d-block">{{ $lic }}</span>
                                    @endforeach
                                </div>
                            </li>
                            @if (!empty($member['experience']))
                                <li class="d-flex align-items-start gap-2">
                                    <i data-lucide="award" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                                    <div>
                                        <strong class="d-block text-dark">Pengalaman Praktik</strong>
                                        <span>{{ $member['experience'] }}</span>
                                    </div>
                                </li>
                            @endif
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="clock" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                                <div>
                                    <strong class="d-block text-dark">Jam Operasional P2JAPSI</strong>
                                    Senin – Sabtu: 08.00–19.00 WIB<br>
                                    Minggu: Dengan perjanjian
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="map-pin" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                                <div>
                                    <strong class="d-block text-dark">Lokasi Praktik</strong>
                                    Dekat Growing Tree Daycare &amp; Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya, Kab. Bekasi, Jawa Barat 17211
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="phone" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                                <div>
                                    <strong class="d-block text-dark">Kontak Resmi</strong>
                                    Telp: <a href="tel:+6281901122321">081901122321</a><br>
                                    WhatsApp: <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer">081901122321</a><br>
                                    No Admin (2): <a href="tel:+6281299984321">081299984321</a>
                                </div>
                            </li>
                        </ul>
                        <a href="{{ route('pendaftaran') }}" class="btn-p2-primary w-100">
                            <span>Isi Form Pendaftaran</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Profesional Lainnya -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4 reveal-up">
            <div>
                <span class="p2-pill-tag mb-2">Tim P2JAPSI Bekasi</span>
                <h2 class="p2-section-title mb-0">Kenali Praktisi Lainnya</h2>
            </div>
            <a href="{{ $member['parent_url'] }}" class="btn-p2-outline bg-white">
                <span>Lihat Semua {{ $member['parent_label'] }}</span>
                <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($otherMembers as $other)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <article class="p2-card p2-card--hover d-flex flex-column h-100">
                        <div class="p2-portrait-frame p2-portrait-frame--photo p2-portrait-frame--sm mb-3">
                            <img
                                src="{{ $other['image'] }}"
                                alt="{{ $other['image_alt'] }}"
                                class="p2-portrait-cutout">
                        </div>
                        <span class="p2-pill-tag p2-pill-tag--{{ $other['tone'] }} align-self-start mb-2" style="font-size: 0.75rem;">{{ $other['role_badge'] }}</span>
                        <h3 class="h5 fw-bold mb-1">{{ $other['name'] }}</h3>
                        <p class="small text-muted mb-3">{{ implode(' • ', $other['licenses']) }}</p>
                        <a href="{{ $other['detail_url'] }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2 mt-auto">
                            <span>Lihat Profil Lengkap</span>
                            <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                        </a>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
