@php
    $timData = require resource_path('views/partials/tim-data.php');
    $psychologists = $timData['psychologists'];
    $categories = ['Semua', 'Psikolog Anak - Remaja', 'Psikolog Remaja - Dewasa'];
@endphp

@extends('layouts.app')

@section('title', 'Kenali Psikolog Kami | P2JAPSI – Layanan Jasa Psikologi Bekasi')
@section('meta_description', 'Direktori lengkap 7 psikolog profesional P2JAPSI Bekasi beserta profil keahlian, nomor SIPP resmi, serta bidang penanganan anak, remaja, dewasa, dan keluarga.')

@section('content')
<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Psikolog'],
            ],
        ])
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal-up">
                <span class="p2-pill-tag mb-3">Tim Profesional P2JAPSI</span>
                <h1 class="p2-page-title">Kenali Psikolog Kami</h1>
                <p class="p2-lead mb-0">
                    P2JAPSI menghadirkan 7 psikolog berlisensi resmi (SIPP) dengan latar belakang psikologi klinis maupun pendidikan untuk melayani anak, remaja, dewasa, dan keluarga dengan hati serta empati.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end reveal-up">
                <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                    <span>Jadwalkan Konsultasi</span>
                    <i data-lucide="calendar-check" width="18" height="18" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="p2-section p2-surface-white">
    <div class="container">
        <!-- Filter Spesialisasi -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 reveal-up">
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter spesialisasi psikolog">
                @foreach ($categories as $cat)
                    <button
                        type="button"
                        class="p2-filter-btn {{ $cat === 'Semua' ? 'is-active' : '' }}"
                        data-psikolog-filter="{{ $cat }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
            <p class="small text-muted mb-0" id="p2PsikologCount">Menampilkan {{ count($psychologists) }} psikolog resmi P2JAPSI</p>
        </div>

        <div class="p2-team-grid" id="p2PsikologGrid">
            @foreach ($psychologists as $psikolog)
                @php
                    $topCases = array_slice($psikolog['cases'], 0, 3);
                    $remainingCases = count($psikolog['cases']) - count($topCases);
                @endphp
                <div class="reveal-up" data-psikolog-card data-category="{{ $psikolog['category'] }}">
                    <article class="p2-card p2-card--hover p2-team-card d-flex flex-column">
                        <div class="row g-4 align-items-stretch p2-team-card-row">
                            <div class="col-sm-5 d-flex">
                                <a href="{{ $psikolog['detail_url'] }}" class="d-block w-100 h-100">
                                    <div class="p2-portrait-frame p2-portrait-frame--photo p2-portrait-frame--team">
                                        <img
                                            src="{{ $psikolog['image'] }}"
                                            alt="{{ $psikolog['image_alt'] }}"
                                            class="p2-portrait-cutout">
                                    </div>
                                </a>
                            </div>
                            <div class="col-sm-7 d-flex flex-column">
                                <span class="p2-pill-tag p2-pill-tag--{{ $psikolog['tone'] }} align-self-start mb-2">{{ $psikolog['role_badge'] }}</span>
                                <h2 class="p2-team-name fw-bold mb-2">
                                    <a href="{{ $psikolog['detail_url'] }}" class="text-dark text-decoration-none">{{ $psikolog['name'] }}</a>
                                </h2>

                                <div class="mb-2">
                                    <span class="badge rounded-pill text-bg-light border text-dark fw-semibold" style="font-size: 0.72rem;">{{ $psikolog['licenses'][0] }}</span>
                                </div>

                                <p class="small text-muted p2-team-summary mb-3">{{ $psikolog['summary'] }}</p>

                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    @foreach ($topCases as $caseItem)
                                        <span class="p2-case-chip">{{ $caseItem }}</span>
                                    @endforeach
                                    @if ($remainingCases > 0)
                                        <span class="p2-case-chip" style="background: var(--p2-blue-soft); border-color: transparent; color: var(--p2-blue-dark);">+{{ $remainingCases }} topik lainnya</span>
                                    @endif
                                </div>

                                <div class="d-flex flex-wrap gap-2 mt-auto pt-2">
                                    <a href="{{ $psikolog['detail_url'] }}" class="btn-p2-primary py-2 px-3" style="font-size: 0.85rem;">
                                        <span>Lihat Profil Lengkap</span>
                                    </a>
                                    <a
                                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan jadwal konsultasi bersama ' . $psikolog['name'] . '.') }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn-p2-outline py-2 px-3"
                                        style="font-size: 0.85rem;">
                                        <i data-lucide="message-circle" width="15" height="15" aria-hidden="true"></i>
                                        <span>Konsultasi</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta-banner', [
    'title' => 'Ingin Berkonsultasi dengan Psikolog yang Tepat untuk Kebutuhan Anda?',
    'text' => 'Sampaikan kebutuhan Anda kepada admin P2JAPSI agar kami dapat membantu mencocokkan jadwal dan psikolog yang paling sesuai.',
])
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('[data-psikolog-filter]');
    const cards = document.querySelectorAll('[data-psikolog-card]');
    const countEl = document.getElementById('p2PsikologCount');

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const selected = btn.getAttribute('data-psikolog-filter');
            buttons.forEach((b) => b.classList.remove('is-active'));
            btn.classList.add('is-active');

            let visible = 0;
            cards.forEach((card) => {
                const match = selected === 'Semua' || card.getAttribute('data-category') === selected;
                card.classList.toggle('d-none', !match);
                if (match) visible += 1;
            });

            if (countEl) {
                countEl.textContent = `Menampilkan ${visible} psikolog resmi P2JAPSI`;
            }
        });
    });
});
</script>
@endpush
