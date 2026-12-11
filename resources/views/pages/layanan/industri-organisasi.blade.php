@extends('layouts.app')

@section('title', 'Psikologi Industri & Organisasi | P2JAPSI Bekasi')
@section('meta_description', 'Layanan psikologi industri dan organisasi P2JAPSI untuk perusahaan, HRD, dan instansi: psikotes karyawan, asesmen center, head hunter, asesmen kompetensi, dan psikoedukasi.')
@section('meta_keywords', 'psikologi industri organisasi bekasi, psikotes karyawan bekasi, asesmen center bekasi, jasa head hunter bekasi, rekrutmen sdm bekasi, konsultan hrd bekasi')
@section('og_image', asset('assets/images/layanan-industri-organisasi.webp'))
@section('og_image_alt', 'Layanan Psikologi Industri dan Organisasi P2JAPSI untuk Perusahaan & HRD')

@section('content')
@php
    $corporateServices = [
        [
            'title' => 'Psikotes Karyawan',
            'desc' => 'Pemeriksaan psikologis terstandar untuk seleksi calon karyawan, pemetaan potensi staf, maupun evaluasi promosi jabatan.',
            'icon' => 'clipboard-check',
            'tone' => 'blue',
        ],
        [
            'title' => 'Asesmen Center',
            'desc' => 'Evaluasi mendalam berbasis simulasi perilaku dan multi-asesor guna memetakan kesiapan manajerial dan kepemimpinan.',
            'icon' => 'layers',
            'tone' => 'green',
        ],
        [
            'title' => 'Head Hunter',
            'desc' => 'Pendampingan pencarian dan penyaringan kandidat strategis yang selaras dengan kompetensi teknis serta budaya perusahaan.',
            'icon' => 'user-search',
            'tone' => 'orange',
        ],
        [
            'title' => 'Asesmen Kompetensi &amp; Pengembangan SDM',
            'desc' => 'Identifikasi kesenjangan kompetensi karyawan untuk merancang program pelatihan dan jalur pengembangan karier yang tepat.',
            'icon' => 'trending-up',
            'tone' => 'blue',
        ],
        [
            'title' => 'Psikoedukasi Lingkungan Kerja',
            'desc' => 'Workshop dan sesi edukasi kesehatan mental kerja, manajemen stres, komunikasi tim, dan resiliensi organisasi.',
            'icon' => 'presentation',
            'tone' => 'green',
        ],
    ];

    $faqs = [
        [
            'q' => 'Apakah jenis alat tes dalam psikotes karyawan disesuaikan dengan posisi jabatan?',
            'a' => 'Ya. Tim psikologi industri &amp; organisasi P2JAPSI akan berkoordinasi dengan HRD atau manajemen terlebih dahulu untuk menyesuaikan baterai tes dengan level jabatan serta kompetensi yang dibutuhkan perusahaan.',
        ],
        [
            'q' => 'Apakah P2JAPSI dapat menangani proyek rekrutmen maupun asesmen untuk perusahaan berskala kecil hingga besar?',
            'a' => 'Tentu. P2JAPSI telah bermitra dengan 30+ partner perusahaan dari berbagai sektor dan siap menyesuaikan skala layanan sesuai kebutuhan organisasi Anda.',
        ],
        [
            'q' => 'Bagaimana format laporan hasil asesmen untuk HRD?',
            'a' => 'Laporan disusun secara profesional, sistematis, dan mudah dibaca oleh tim HRD maupun user, mencakup profil kemampuan, dinamika kerja, kekuatan, area pengembangan, serta rekomendasi penempatan.',
        ],
        [
            'q' => 'Bagaimana cara berdiskusi mengenai penawaran kerja sama perusahaan?',
            'a' => 'Silakan klik tombol &ldquo;Diskusikan Kebutuhan Perusahaan Anda&rdquo; untuk terhubung langsung dengan admin resmi P2JAPSI melalui WhatsApp 081901122321.',
        ],
    ];

    $waCorporate = 'https://wa.me/6281901122321?text=' . urlencode('Halo P2JAPSI, kami dari perusahaan/instansi ingin mendiskusikan kebutuhan layanan Psikologi Industri & Organisasi.');
@endphp

@include('partials.service-schema', [
    'name' => 'Layanan Psikologi Industri & Organisasi P2JAPSI Bekasi',
    'description' => 'Psikotes karyawan, asesmen center, head hunter, asesmen kompetensi SDM, dan psikoedukasi lingkungan kerja untuk perusahaan dan instansi.',
    'serviceType' => 'Psikologi Industri dan Organisasi',
    'image' => asset('assets/images/layanan-industri-organisasi.webp'),
    'audience' => 'Perusahaan, Tim HRD, dan Instansi',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Psikologi Industri & Organisasi'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag mb-3">Solusi HRD &amp; Korporasi &middot; 30+ Partner Perusahaan</span>
                <h1 class="p2-page-title">Mitra Strategis Asesmen SDM, Rekrutmen, dan Pengembangan Organisasi</h1>
                <p class="p2-lead mb-4">
                    Dirancang khusus bagi perusahaan, organisasi, tim HRD, instansi, dan pelaku bisnis untuk membantu proses rekrutmen yang akurat, pemetaan potensi talenta, serta penguatan kinerja dan kesejahteraan karyawan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $waCorporate }}" target="_blank" rel="noopener noreferrer" class="btn-p2-primary">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                        <span>Diskusikan Kebutuhan Perusahaan Anda</span>
                    </a>
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-outline">
                        <span>Form Pendaftaran</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/layanan-industri-organisasi.webp') }}"
                        alt="Diskusi asesmen kompetensi dan pengembangan sumber daya manusia bersama tim HRD"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Industri & Organisasi -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Portofolio Layanan Korporasi</span>
                <h2 class="p2-section-title">Layanan Psikologi Industri &amp; Organisasi P2JAPSI</h2>
                <p class="mb-0">Mendukung ketepatan keputusan SDM dari tahap seleksi awal hingga pengembangan kepemimpinan dan budaya kerja sehat.</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($corporateServices as $item)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <div class="p2-card p2-card--hover">
                        <div class="p2-icon-box p2-icon-box--{{ $item['tone'] }}">
                            <i data-lucide="{{ $item['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{!! $item['title'] !!}</h3>
                        <p class="mb-0">{!! $item['desc'] !!}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Bagaimana Layanan Mendukung Organisasi -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Nilai Tambah bagi Organisasi</span>
                <h2 class="p2-section-title">Keputusan SDM yang Lebih Tepat Sasaran dan Berkelanjutan</h2>
                <p class="mb-3">
                    Kesalahan penempatan kandidat atau kurangnya pemetaan kompetensi dapat berdampak langsung pada produktivitas dan retensi tim. Pendekatan psikologi industri dan organisasi P2JAPSI memberikan dasar objektif bagi manajemen maupun HRD.
                </p>
                <p class="mb-4">
                    Bersama pengalaman melayani <strong>30+ partner perusahaan</strong>, kami memastikan proses asesmen berjalan tertib, etis, tepat waktu, dan menghasilkan rekomendasi yang aplikatif.
                </p>
                <a href="{{ $waCorporate }}" target="_blank" rel="noopener noreferrer" class="btn-p2-warm">
                    <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                    <span>Diskusikan Kebutuhan Perusahaan Anda</span>
                </a>
            </div>
            <div class="col-lg-6 reveal-up">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p2-card">
                            <h3 class="h6 fw-bold mb-2">Rekrutmen Lebih Akurat</h3>
                            <p class="small mb-0">Menyaring kesesuaian intelektual, karakter kerja, serta ketahanan kandidat sebelum bergabung.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card">
                            <h3 class="h6 fw-bold mb-2">Pemetaan Potensi &amp; Promosi</h3>
                            <p class="small mb-0">Membantu manajemen menyiapkan suksesi kepemimpinan secara objektif berbasis kompetensi.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card">
                            <h3 class="h6 fw-bold mb-2">Pengembangan Karyawan</h3>
                            <p class="small mb-0">Menemukan area pelatihan prioritas agar investasi pengembangan SDM memberi dampak maksimal.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card">
                            <h3 class="h6 fw-bold mb-2">Kesejahteraan Mental Kerja</h3>
                            <p class="small mb-0">Membangun iklim kerja yang sehat dan suportif melalui psikoedukasi terstruktur.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal-up">
                <div class="text-center mb-5">
                    <span class="p2-pill-tag mb-3">FAQ</span>
                    <h2 class="p2-section-title">Pertanyaan Umum Layanan Perusahaan &amp; HRD</h2>
                </div>
                <div class="accordion p2-accordion" id="faqIndustri">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqInd{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqInd{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqInd{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqIndustri">
                                <div class="accordion-body">{!! $faq['a'] !!}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta-banner', [
    'title' => 'Siap Berkolaborasi untuk Kebutuhan SDM Perusahaan Anda?',
    'text' => 'Diskusikan kebutuhan psikotes karyawan, asesmen center, head hunter, atau psikoedukasi tim langsung bersama admin P2JAPSI.',
    'primaryText' => 'Diskusikan Kebutuhan Perusahaan Anda',
    'primaryUrl' => $waCorporate,
])
@endsection
