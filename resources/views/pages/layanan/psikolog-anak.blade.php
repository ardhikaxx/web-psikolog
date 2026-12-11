@extends('layouts.app')

@section('title', 'Psikolog Anak Bekasi | P2JAPSI – Layanan Jasa Psikologi')
@section('meta_description', 'Layanan Psikolog Anak di P2JAPSI Harapan Indah, Bekasi. Mendampingi tumbuh kembang anak, emosi, perilaku, kesulitan belajar, anak berkebutuhan khusus, dan pola asuh orang tua.')
@section('meta_keywords', 'psikolog anak bekasi, konsultasi psikolog anak, tumbuh kembang anak bekasi, psikolog harapan indah, praktek psikolog terdekat')
@section('og_image', asset('assets/images/layanan-anak-remaja.webp'))
@section('og_image_alt', 'Layanan Konsultasi Psikolog Anak P2JAPSI Harapan Indah, Bekasi')

@section('content')
@php
    $issues = [
        'Pengelolaan emosi anak seperti mudah marah, tantrum, cemas, atau menarik diri',
        'Perubahan perilaku dan kesulitan beradaptasi di lingkungan rumah maupun sekolah',
        'Kesulitan belajar, konsentrasi, serta pemetaan kesiapan sekolah anak',
        'Pendampingan anak berkebutuhan khusus (ABK) secara hangat dan terarah',
        'Dinamika pola asuh (parenting) antara orang tua dan anak dalam keseharian',
        'Pemantauan tahap tumbuh kembang serta keterampilan sosial sesuai usia anak',
    ];

    $services = [
        [
            'title' => 'Konsultasi Psikologi Anak',
            'desc' => 'Sesi hangat untuk memahami kondisi emosional, perilaku, serta pola komunikasi anak melalui pendekatan ramah anak.',
            'icon' => 'smile',
            'tone' => 'blue',
        ],
        [
            'title' => 'Pendampingan Tumbuh Kembang &amp; ABK',
            'desc' => 'Evaluasi dan pendampingan khusus bagi anak yang membutuhkan stimulasi tumbuh kembang maupun penanganan kebutuhan khusus.',
            'icon' => 'sparkles',
            'tone' => 'green',
        ],
        [
            'title' => 'Asesmen &amp; Psikotes Anak',
            'desc' => 'Pemetaan objektif mengenai profil kognitif, kesiapan masuk SD, inteligensi/IQ, serta potensi minat dan bakat anak.',
            'icon' => 'clipboard-list',
            'tone' => 'orange',
        ],
        [
            'title' => 'Konsultasi Pola Asuh Orang Tua',
            'desc' => 'Sesi umpan balik dan strategi pengasuhan praktis agar orang tua dapat mendukung tumbuh kembang anak secara konsisten di rumah.',
            'icon' => 'users',
            'tone' => 'blue',
        ],
    ];

    $faqs = [
        [
            'q' => 'Kapan orang tua sebaiknya membawa anak berkonsultasi ke Psikolog Anak?',
            'a' => 'Konsultasi tidak harus menunggu masalah menjadi berat. Orang tua dapat berkonsultasi ketika melihat perubahan perilaku yang menetap, anak tampak kesulitan mengelola emosi, mengalami hambatan belajar, atau ketika orang tua membutuhkan panduan pola asuh yang sesuai tahap usia anak.',
        ],
        [
            'q' => 'Apakah orang tua ikut mendampingi saat sesi konsultasi anak?',
            'a' => 'Pada sesi awal, psikolog umumnya berdiskusi dengan orang tua untuk memahami riwayat tumbuh kembang anak, lalu berinteraksi dengan anak secara nyaman dan ramah anak agar anak merasa aman.',
        ],
        [
            'q' => 'Apakah tersedia psikotes atau asesmen untuk anak di layanan ini?',
            'a' => 'Ya. P2JAPSI menyediakan layanan asesmen psikologi dan psikotes seperti kesiapan masuk SD, pemeriksaan inteligensi/IQ, serta pemetaan minat bakat sesuai kebutuhan anak.',
        ],
        [
            'q' => 'Bagaimana cara mendaftar konsultasi Psikolog Anak di P2JAPSI?',
            'a' => 'Anda dapat mengisi formulir pada halaman Informasi &amp; Pendaftaran atau langsung menghubungi WhatsApp resmi P2JAPSI di 081901122321 pada jam pelayanan Senin–Sabtu pukul 08.00–19.00 WIB atau Minggu dengan perjanjian.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Layanan Psikolog Anak P2JAPSI Bekasi',
    'description' => 'Konsultasi psikologi anak, tumbuh kembang, pendampingan ABK, asesmen kesiapan sekolah, dan pola asuh orang tua di Harapan Indah, Bekasi.',
    'serviceType' => 'Psikolog Anak',
    'image' => asset('assets/images/layanan-anak-remaja.webp'),
    'audience' => 'Anak dan Orang Tua',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Psikolog Anak'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag mb-3">Layanan Psikolog Anak</span>
                <h1 class="p2-page-title">Mendampingi Tumbuh Kembang Emosi, Perilaku, dan Potensi Anak</h1>
                <p class="p2-lead mb-4">
                    Setiap tahap tumbuh kembang anak membawa dinamika yang unik. Di P2JAPSI Bekasi, tim Psikolog Anak kami mendampingi buah hati dan orang tua dengan pendekatan penuh empati agar anak tumbuh percaya diri, ceria, dan sehat secara psikologis.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Konsultasi Psikolog Anak</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('layanan.pendidikan') }}" class="btn-p2-outline">
                        <span>Lihat Psikologi Pendidikan</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/layanan-anak-remaja.webp') }}"
                        alt="Psikolog Anak berinteraksi hangat bersama anak dan orang tua dalam ruang konsultasi yang nyaman"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pentingnya Memahami Kebutuhan Psikologis Anak -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Tahapan Perkembangan Anak</span>
                <h2 class="p2-section-title">Memahami Kebutuhan Psikologis Anak Secara Tepat</h2>
                <p class="mb-3">
                    Perilaku anak sering kali menjadi cara mereka menyampaikan kebutuhan yang belum mampu diungkapkan secara verbal. Memahami tantangan buah hati melalui sudut pandang tahapan perkembangan membantu orang tua merespons dengan lebih tenang dan suportif.
                </p>
                <p class="mb-0">
                    Psikolog Anak P2JAPSI membantu mengurai faktor emosional, kognitif, kesiapan belajar, maupun pola asuh di rumah sehingga solusi yang diberikan terasa nyata dan mudah diterapkan oleh orang tua.
                </p>
            </div>
            <div class="col-lg-6 reveal-up">
                <div class="p2-card" style="background-color: var(--p2-cream);">
                    <h3 class="h5 fw-bold mb-3">Topik yang Sering Dikonsultasikan</h3>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        @foreach ($issues as $issue)
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check-circle-2" width="18" height="18" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>{{ $issue }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan yang Tersedia -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Pilihan Layanan</span>
                <h2 class="p2-section-title">Bentuk Pendampingan Psikolog Anak di P2JAPSI</h2>
            </div>
        </div>
        <div class="row g-4">
            @foreach ($services as $srv)
                <div class="col-md-6 col-lg-3 reveal-up">
                    <div class="p2-card">
                        <div class="p2-icon-box p2-icon-box--{{ $srv['tone'] }}">
                            <i data-lucide="{{ $srv['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{!! $srv['title'] !!}</h3>
                        <p class="small mb-0">{{ $srv['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Manfaat & Alur Layanan -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag mb-3">Manfaat Konsultasi</span>
                <h2 class="p2-section-title mb-4">Dampak Positif Pendampingan Sejak Dini</h2>
                <div class="d-flex flex-column gap-3">
                    <div class="p-3 rounded-4 border">
                        <h3 class="h6 fw-bold mb-1">Anak Merasa Aman &amp; Didengarkan</h3>
                        <p class="small mb-0">Membantu anak mengenali perasaannya dengan sehat serta melatih cara mengekspresikan emosi secara konstruktif.</p>
                    </div>
                    <div class="p-3 rounded-4 border">
                        <h3 class="h6 fw-bold mb-1">Orang Tua Memperoleh Strategi Pengasuhan Nyata</h3>
                        <p class="small mb-0">Orang tua mendapat pemahaman objektif mengenai karakter anak dan langkah pendampingan yang selaras di rumah maupun sekolah.</p>
                    </div>
                    <div class="p-3 rounded-4 border">
                        <h3 class="h6 fw-bold mb-1">Kejelasan dalam Pengambilan Keputusan Pendidikan</h3>
                        <p class="small mb-0">Didukung asesmen atau psikotes bila dibutuhkan untuk melihat kesiapan belajar dan potensi anak secara lebih menyeluruh.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Alur Layanan</span>
                <h2 class="p2-section-title mb-4">Tahapan Konsultasi Psikolog Anak</h2>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="p2-step-badge">1</div>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Pendaftaran &amp; Gambaran Awal</h3>
                            <p class="small mb-0">Orang tua mengisi formulir pendaftaran atau menghubungi admin P2JAPSI untuk memilih jadwal yang sesuai.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="p2-step-badge">2</div>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Wawancara Orang Tua &amp; Observasi Anak</h3>
                            <p class="small mb-0">Psikolog menggali riwayat perkembangan dan berinteraksi dengan anak dalam suasana yang ramah dan tenang.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="p2-step-badge">3</div>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Asesmen Tambahan (Jika Diperlukan)</h3>
                            <p class="small mb-0">Apabila diperlukan pemeriksaan lebih mendalam, psikolog merekomendasikan asesmen atau psikotes yang relevan.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="p2-step-badge">4</div>
                        <div>
                            <h3 class="h6 fw-bold mb-1">Umpan Balik &amp; Rencana Pendampingan</h3>
                            <p class="small mb-0">Orang tua dan psikolog menyusun rencana tindak lanjut yang praktis dan dapat dipantau perkembangannya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="p2-section p2-surface-soft-blue">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal-up">
                <div class="text-center mb-5">
                    <span class="p2-pill-tag mb-3">FAQ</span>
                    <h2 class="p2-section-title">Pertanyaan Seputar Psikolog Anak</h2>
                </div>
                <div class="accordion p2-accordion" id="faqPsikologAnak">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqAnak{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqAnak{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqAnak{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqPsikologAnak">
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
    'title' => 'Dampingi Tumbuh Kembang Anak Bersama Psikolog P2JAPSI',
    'text' => 'Jadwalkan sesi konsultasi awal dengan mudah untuk memahami kebutuhan psikologis buah hati Anda.',
])
@endsection
