@extends('layouts.app')

@section('title', 'Layanan Hipnoterapis Profesional | P2JAPSI Bekasi')
@section('meta_description', 'Klinik hipnoterapi Bekasi & hypnotherapy Harapan Indah di P2JAPSI. Layanan hipnoterapi terdekat yang aman bersama praktisi bersertifikat PRAHIPTI. Konsultasikan jadwal dan biaya hipnoterapi Bekasi.')
@section('meta_keywords', 'hipnoterapi bekasi, hipnoterapi di bekasi, hipnoterapi harapan indah, hipnoterapi terdekat, hypnotherapy bekasi, hypnotherapy di bekasi, klinik hipnoterapi bekasi, biaya hipnoterapi bekasi')
@section('og_image', asset('assets/images/hipnoterapis-sesi.webp'))
@section('og_image_alt', 'Sesi Hipnoterapi Klinis Profesional di P2JAPSI Harapan Indah, Bekasi')

@section('content')
@php
    $timData = require resource_path('views/partials/tim-data.php');
    $hipno = collect($timData['hypnotherapists'])->firstWhere('slug', 'yusron-afinanto');
    $benefits = [
        [
            'title' => 'Membantu Relaksasi Mendalam',
            'desc' => 'Menuntun tubuh dan pikiran memasuki kondisi tenang yang kondusif untuk meredakan ketegangan sehari-hari.',
            'icon' => 'wind',
            'tone' => 'blue',
        ],
        [
            'title' => 'Mengenali Akar Pola Pikiran',
            'desc' => 'Memfasilitasi eksplorasi pola respons emosional dan kebiasaan yang selama ini menghambat kenyamanan diri.',
            'icon' => 'compass',
            'tone' => 'green',
        ],
        [
            'title' => 'Mendukung Perubahan Kebiasaan Positif',
            'desc' => 'Membantu membangun sugesti positif yang realistis guna mendukung pengelolaan stres, kecemasan ringan, atau kebiasaan baru.',
            'icon' => 'sparkles',
            'tone' => 'orange',
        ],
        [
            'title' => 'Aman &amp; Tetap dalam Kendali Klien',
            'desc' => 'Selama sesi berlangsung, klien tetap sadar sepenuhnya, dapat berkomunikasi, dan memegang kendali penuh atas dirinya.',
            'icon' => 'shield-check',
            'tone' => 'blue',
        ],
    ];

    $stages = [
        [
            'step' => '1',
            'title' => 'Konsultasi Awal &amp; Asesmen Kesesuaian',
            'desc' => 'Sebelum sesi hipnoterapi dimulai, Anda diajak berdiskusi terlebih dahulu untuk memahami keluhan, tujuan, dan menilai apakah pendekatan hipnoterapi sesuai dengan kebutuhan Anda.',
        ],
        [
            'step' => '2',
            'title' => 'Penjelasan Proses &amp; Kesepakatan Tujuan',
            'desc' => 'Terapis menjelaskan bagaimana hipnoterapi bekerja secara ilmiah dan logis agar Anda merasa nyaman, percaya, dan memahami setiap tahapan.',
        ],
        [
            'step' => '3',
            'title' => 'Sesi Induksi Relaksasi Terfokus',
            'desc' => 'Anda dibimbing menuju kondisi relaksasi mendalam yang tenang, lalu diajak menata pola pikir dan respons emosi secara bertahap.',
        ],
        [
            'step' => '4',
            'title' => 'Evaluasi &amp; Rencana Tindak Lanjut',
            'desc' => 'Setelah sesi selesai, terapis membahas hasil pengalaman Anda serta memberikan panduan langkah lanjutan yang praktis.',
        ],
    ];

    $faqs = [
        [
            'q' => 'Apakah saat menjalani hipnoterapi saya akan kehilangan kesadaran?',
            'a' => 'Tidak. Dalam hipnoterapi profesional, Anda tidak tertidur ataupun kehilangan kesadaran. Anda berada dalam kondisi relaksasi terfokus, tetap sadar mendengar arahan terapis, dan dapat menghentikan sesi kapan saja.',
        ],
        [
            'q' => 'Apakah semua masalah langsung cocok ditangani dengan hipnoterapi?',
            'a' => 'Tidak selalu. Oleh karena itu, P2JAPSI menekankan pentingnya berkonsultasi terlebih dahulu. Tim kami akan membantu menilai apakah kebutuhan Anda lebih tepat ditangani melalui konsultasi psikologi, psikoterapi, atau hipnoterapi.',
        ],
        [
            'q' => 'Apa yang perlu dipersiapkan sebelum menghadiri sesi hipnoterapi?',
            'a' => 'Kenakan pakaian yang nyaman, cukup istirahat sebelum datang, hindari konsumsi kafein berlebihan sesaat sebelum sesi, serta datang dengan pikiran terbuka mengenai hal yang ingin Anda capai.',
        ],
        [
            'q' => 'Bagaimana cara menjadwalkan konsultasi hipnoterapi di P2JAPSI?',
            'a' => 'Anda dapat mendaftar melalui halaman Informasi &amp; Pendaftaran atau menghubungi admin kami via WhatsApp di 081901122321 pada jam pelayanan Senin–Sabtu pukul 08.00–19.00 maupun Minggu dengan perjanjian.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Layanan Hipnoterapi Profesional P2JAPSI Bekasi',
    'description' => 'Layanan hipnoterapi klinis di Harapan Indah, Bekasi bersama praktisi bersertifikat PRAHIPTI untuk relaksasi terfokus, pengelolaan stres, kecemasan, dan kebiasaan positif.',
    'serviceType' => 'Hipnoterapi Klinis',
    'image' => asset('assets/images/hipnoterapis-sesi.webp'),
    'audience' => 'Remaja dan Dewasa',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Hipnoterapis'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Pendekatan Pendampingan P2JAPSI</span>
                <h1 class="p2-page-title">Kenali Diri Lebih Dalam Melalui Pendekatan Hipnoterapi Profesional</h1>
                <p class="p2-lead mb-4">
                    Hipnoterapi merupakan metode pendampingan psikologis berbasis relaksasi dan fokus perhatian yang terarah. Dalam kondisi pikiran yang tenang, Anda dibantu memahami respons emosi, kebiasaan, serta membangun perspektif baru yang lebih sehat — secara aman, sadar, dan terukur.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Konsultasi Awal Sekarang</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('layanan.index') }}" class="btn-p2-outline">
                        <span>Lihat Layanan Lainnya</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/hipnoterapis-sesi.webp') }}"
                        alt="Suasana sesi pendampingan psikologi dan hipnoterapi yang tenang di P2JAPSI"
                        width="1200"
                        height="900"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Gambaran Umum & Pentingnya Konsultasi Awal -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag mb-3">Memahami Hipnoterapi Secara Tepat</span>
                <h2 class="p2-section-title">Bagaimana Sesi Hipnoterapi Dilakukan di P2JAPSI?</h2>
                <p class="mb-3">
                    Berbeda dari gambaran hiburan di panggung, hipnoterapi klinis dilakukan dalam ruang konsultasi yang tenang, privat, dan penuh rasa hormat. Anda tidak pernah dipaksa melakukan hal di luar kehendak, karena esensi hipnoterapi adalah kerja sama aktif antara Anda dan terapis.
                </p>
                <p class="mb-4">
                    Setiap sesi selalu diawali dengan <strong>konsultasi awal</strong> untuk memahami riwayat keluhan, harapan, serta kesesuaian pendekatan. Apabila ditemukan kebutuhan yang lebih tepat ditangani melalui konseling psikologis atau psikoterapi, tim kami akan menyampaikannya secara transparan demi kepentingan terbaik Anda.
                </p>
                <div class="p-4 rounded-4" style="background-color: var(--p2-blue-soft);">
                    <p class="mb-0 fw-semibold text-dark p2-word-highlight" data-word-highlight>
                        &ldquo;Layanan Psikologi Terbaik dengan Psikolog dan Hipnoterapis Terbaik — memastikan Anda percaya, nyaman, dan terbuka atas proses pendampingan yang dijalani.&rdquo;
                    </p>
                </div>
            </div>

            <div class="col-lg-6 reveal-up">
                <div class="row g-3">
                    @foreach ($benefits as $item)
                        <div class="col-sm-6">
                            <div class="p2-card">
                                <div class="p2-icon-box p2-icon-box--{{ $item['tone'] }}">
                                    <i data-lucide="{{ $item['icon'] }}" width="22" height="22" aria-hidden="true"></i>
                                </div>
                                <h3 class="h6 fw-bold mb-2">{!! $item['title'] !!}</h3>
                                <p class="small mb-0">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tahapan & Persiapan -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Alur Layanan</span>
                <h2 class="p2-section-title mb-4">Tahapan Konsultasi Hipnoterapi</h2>
                <div class="d-flex flex-column gap-3 p2-timeline-stack" data-timeline-stack>
                    <span class="p2-timeline-line" data-timeline-line aria-hidden="true"></span>
                    @foreach ($stages as $stage)
                        <div class="p2-card p-4 d-flex align-items-start gap-3 p2-timeline-step">
                            <div class="p2-step-badge">{{ $stage['step'] }}</div>
                            <div>
                                <h3 class="h5 fw-bold mb-1">{!! $stage['title'] !!}</h3>
                                <p class="mb-0">{{ $stage['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-5 reveal-up">
                <div class="d-flex flex-column gap-4">
                    <div class="p2-card">
                        <span class="p2-pill-tag p2-pill-tag--green mb-3">Persiapan Sesi</span>
                        <h3 class="h4 fw-bold mb-3">Yang Perlu Dipersiapkan Sebelum Sesi</h3>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Kenakan pakaian yang rapi namun nyaman agar tubuh mudah rileks saat duduk.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Datang dalam kondisi cukup istirahat serta tidak sedang terburu-buru.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Siapkan gambaran hal atau kebiasaan yang ingin Anda diskusikan dalam konsultasi awal.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Lakukan konfirmasi janji temu terlebih dahulu melalui admin resmi P2JAPSI.</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Informasi Tim Hipnoterapis P2JAPSI -->
                    <div class="p2-card" style="background-color: var(--p2-white);">
                        <span class="p2-pill-tag mb-2">Praktisi Resmi P2JAPSI</span>
                        <h3 class="h5 fw-bold mb-2">Ditangani oleh Praktisi Bersertifikat</h3>
                        <p class="small mb-3">
                            Sesi hipnoterapi didampingi oleh Hipnoterapis dan Psikolog bersertifikat resmi (PRAHIPTI / CH / CHt / CPHt) sesuai kebutuhan asesmen awal Anda.
                        </p>
                        <a href="#tim-hipnoterapis" class="btn-p2-outline w-100">
                            <span>Lihat Profil Tim Hipnoterapis</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Hipnoterapis Resmi P2JAPSI -->
<section class="p2-section p2-surface-white" id="tim-hipnoterapis">
    <div class="container">
        <div class="row justify-content-between align-items-end g-3 mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--green mb-2">Tim Hipnoterapis P2JAPSI</span>
                <h2 class="p2-section-title mb-2">Kenali Praktisi Hipnoterapi Kami</h2>
                <p class="mb-0">
                    Pendampingan hipnoterapi klinis bersama praktisi berpengalaman di bawah naungan P2JAPSI Bekasi.
                </p>
            </div>
        </div>

        @if ($hipno)
            <article class="p2-card p2-card--hover p-4 p-lg-5 reveal-up" style="background: linear-gradient(135deg, #FFFFFF 0%, #F7FBF3 100%);">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-md-5 col-lg-4">
                        <a href="{{ $hipno['detail_url'] }}" class="d-block">
                            <div class="p2-portrait-frame p2-portrait-frame--photo">
                                <img
                                    src="{{ $hipno['image'] }}"
                                    alt="{{ $hipno['image_alt'] }}"
                                    class="p2-portrait-cutout">
                            </div>
                        </a>
                    </div>
                    <div class="col-md-7 col-lg-8 d-flex flex-column">
                        <span class="p2-pill-tag p2-pill-tag--{{ $hipno['tone'] }} align-self-start mb-3">{{ $hipno['role_badge'] }}</span>
                        <h3 class="h2 fw-bold mb-2">
                            <a href="{{ $hipno['detail_url'] }}" class="text-dark text-decoration-none">{{ $hipno['name'] }}</a>
                        </h3>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill text-bg-light border text-dark fw-semibold" style="font-size: 0.78rem;">{{ $hipno['licenses'][0] }}</span>
                            @if (!empty($hipno['experience']))
                                <span class="badge rounded-pill fw-semibold" style="font-size: 0.78rem; background: var(--p2-orange-soft); color: var(--p2-orange-dark);">{{ $hipno['experience'] }}</span>
                            @endif
                        </div>

                        <p class="mb-3">{{ $hipno['summary'] }}</p>

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($hipno['cases'] as $caseItem)
                                <span class="p2-case-chip">{{ $caseItem }}</span>
                            @endforeach
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ $hipno['detail_url'] }}" class="btn-p2-primary">
                                <span>Lihat Profil Lengkap</span>
                                <i data-lucide="user" width="17" height="17" aria-hidden="true"></i>
                            </a>
                            <a
                                href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan jadwal sesi hipnoterapi bersama ' . $hipno['name'] . '.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-p2-outline">
                                <i data-lucide="message-circle" width="17" height="17" aria-hidden="true"></i>
                                <span>Tanya Jadwal Sesi</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endif
    </div>
</section>

<!-- FAQ Hipnoterapi -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal-up">
                <div class="text-center mb-5">
                    <span class="p2-pill-tag mb-3">Pertanyaan Umum</span>
                    <h2 class="p2-section-title">FAQ Layanan Hipnoterapi</h2>
                </div>

                <div class="accordion p2-accordion" id="faqHipnoterapi">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqHipno{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqHipno{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div
                                id="faqHipno{{ $idx }}"
                                class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}"
                                data-bs-parent="#faqHipnoterapi">
                                <div class="accordion-body">
                                    {!! $faq['a'] !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta-banner', [
    'title' => 'Siap Memulai Konsultasi Awal Layanan Hipnoterapi?',
    'text' => 'Diskusikan kebutuhan Anda terlebih dahulu bersama tim P2JAPSI untuk mendapatkan rekomendasi sesi yang paling sesuai.',
])
@endsection
