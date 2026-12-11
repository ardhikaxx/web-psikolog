@extends('layouts.app')

@section('title', 'Psikolog Remaja dan Dewasa Bekasi | P2JAPSI – Layanan Jasa Psikologi')
@section('meta_description', 'Layanan Psikolog Remaja dan Dewasa di P2JAPSI Harapan Indah, Bekasi untuk pengelolaan stres, kecemasan, depresi, trauma, pengembangan diri, dan psikoterapi profesional.')
@section('meta_keywords', 'psikolog remaja bekasi, psikolog dewasa bekasi, konseling psikologi terdekat, konsultasi psikolog bekasi, psikolog di bekasi')
@section('og_image', asset('assets/images/hero-konsultasi.webp'))
@section('og_image_alt', 'Konsultasi Psikolog Remaja dan Dewasa P2JAPSI Harapan Indah, Bekasi')

@section('content')
@php
    $topics = [
        [
            'title' => 'Konsultasi Psikologi Remaja',
            'desc' => 'Ruang dialog aman tanpa menghakimi bagi remaja untuk menghadapi tekanan akademik, pencarian jati diri, pergaulan sebaya, serta regulasi emosi.',
            'icon' => 'compass',
            'tone' => 'blue',
            'points' => [
                'Kepercayaan diri &amp; pencarian jati diri remaja',
                'Tekanan akademik, pertemanan, dan media sosial',
                'Pengelolaan emosi dan komunikasi dengan orang tua',
            ],
        ],
        [
            'title' => 'Konsultasi Individu Dewasa',
            'desc' => 'Pendampingan bagi individu dewasa dalam mengelola stres kerja maupun hidup, kecemasan, kelelahan emosional, pengambilan keputusan, hingga pengembangan karier.',
            'icon' => 'user-check',
            'tone' => 'orange',
            'points' => [
                'Pengelolaan stres, kecemasan, dan burnout',
                'Pemulihan emosi, trauma, dan gangguan mood',
                'Pengembangan diri, karier, dan keseimbangan hidup',
            ],
        ],
        [
            'title' => 'Psikoterapi Profesional',
            'desc' => 'Intervensi psikologis terstruktur seperti CBT, ACT, maupun relaksasi sesuai kebutuhan klinis untuk mendukung pemulihan dan kesehatan mental yang berkelanjutan.',
            'icon' => 'heart-pulse',
            'tone' => 'green',
            'points' => [
                'Disesuaikan dengan asesmen kondisi dan kesiapan klien',
                'Berlangsung bertahap dengan pendekatan ilmiah dan beretika',
                'Menjaga kerahasiaan penuh dalam ruang konsultasi aman',
            ],
        ],
    ];

    $faqs = [
        [
            'q' => 'Apakah seluruh cerita dalam sesi konsultasi remaja dan dewasa dijamin kerahasiaannya?',
            'a' => 'Ya. Kerahasiaan klien merupakan prinsip etika utama profesi psikolog di P2JAPSI. Anda dapat berbicara secara terbuka dan aman tanpa khawatir informasi pribadi tersebar.',
        ],
        [
            'q' => 'Apakah remaja bisa berkonsultasi secara privat dengan psikolog?',
            'a' => 'Ya. Privasi remaja dijaga selama sesi konseling agar mereka merasa nyaman bercerita, sementara orang tua tetap dilibatkan secara proporsional demi mendukung pemulihan dan perkembangan remaja.',
        ],
        [
            'q' => 'Apa perbedaan konsultasi psikologi biasa dengan psikoterapi?',
            'a' => 'Konsultasi berfokus pada pemetaan masalah, penguatan wawasan diri, dan strategi penanganan praktis. Sementara psikoterapi merupakan proses intervensi yang lebih terstruktur dan berkelanjutan apabila ditemukan pola hambatan emosional atau psikologis yang membutuhkan pendampingan lebih mendalam.',
        ],
        [
            'q' => 'Kapan waktu pelayanan konsultasi Psikolog Remaja dan Dewasa di P2JAPSI?',
            'a' => 'Layanan tersedia setiap Senin–Sabtu pukul 08.00–19.00 WIB dan hari Minggu dengan perjanjian terlebih dahulu melalui admin WhatsApp P2JAPSI di 081901122321.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Layanan Psikolog Remaja dan Dewasa P2JAPSI Bekasi',
    'description' => 'Konseling remaja dan dewasa, pengelolaan stres, kecemasan, depresi, burnout, trauma, serta psikoterapi CBT dan ACT di Harapan Indah, Bekasi.',
    'serviceType' => 'Psikolog Remaja dan Dewasa',
    'image' => asset('assets/images/hero-konsultasi.webp'),
    'audience' => 'Remaja dan Dewasa',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Psikolog Remaja dan Dewasa'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Layanan Remaja &amp; Dewasa</span>
                <h1 class="p2-page-title">Ruang Aman untuk Memahami Diri, Mengelola Emosi, dan Bertumbuh</h1>
                <p class="p2-lead mb-4">
                    Baik di fase pencarian jati diri remaja maupun tantangan kehidupan dewasa, Anda tidak harus memikul setiap beban sendirian. P2JAPSI menghadirkan layanan Psikolog Remaja dan Dewasa serta psikoterapi dalam suasana yang tenang, hangat, dan bebas penilaian.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Jadwalkan Sesi Konsultasi</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('hipnoterapis') }}" class="btn-p2-outline">
                        <span>Kenali Layanan Hipnoterapi</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/hero-konsultasi.webp') }}"
                        alt="Suasana konsultasi psikolog remaja dan dewasa yang hangat dan nyaman di P2JAPSI"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tiga Layanan Utama Remaja & Dewasa -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag mb-3">Fokus Pendampingan</span>
                <h2 class="p2-section-title">Layanan Konsultasi Remaja, Dewasa &amp; Psikoterapi</h2>
                <p class="mb-0">
                    Pastikan Anda percaya dan terbuka atas masalah yang Anda alami. Psikolog Bekasi P2Japsi #melayani dengan hati dan empati.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($topics as $item)
                <div class="col-lg-4 reveal-up">
                    <div class="p2-card p2-card--hover d-flex flex-column">
                        <div class="p2-icon-box p2-icon-box--{{ $item['tone'] }}">
                            <i data-lucide="{{ $item['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-2">{{ $item['title'] }}</h3>
                        <p class="mb-4">{{ $item['desc'] }}</p>
                        <ul class="list-unstyled d-flex flex-column gap-2 mt-auto pt-3 border-top mb-0 small">
                            @foreach ($item['points'] as $pt)
                                <li class="d-flex align-items-start gap-2">
                                    <i data-lucide="check" width="16" height="16" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                                    <span>{!! $pt !!}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Proses Konsultasi -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Alur Sesi</span>
                <h2 class="p2-section-title">Bagaimana Proses Konsultasi Berlangsung?</h2>
                <p class="mb-0">
                    Kami merancang alur konsultasi yang jelas dan tidak terburu-buru agar Anda merasa nyaman sejak kontak pertama dengan admin hingga sesi berlangsung.
                </p>
            </div>
            <div class="col-lg-7 reveal-up">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">1</div>
                            <h3 class="h6 fw-bold mb-1">Pendaftaran &amp; Pemilihan Jadwal</h3>
                            <p class="small mb-0">Isi form pendaftaran atau hubungi WhatsApp P2JAPSI untuk menentukan jadwal sesi remaja atau dewasa.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">2</div>
                            <h3 class="h6 fw-bold mb-1">Eksplorasi Kebutuhan</h3>
                            <p class="small mb-0">Psikolog mendengarkan cerita dan dinamika yang sedang Anda hadapi secara utuh dan objektif.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">3</div>
                            <h3 class="h6 fw-bold mb-1">Pemetaan &amp; Pendekatan Terarah</h3>
                            <p class="small mb-0">Menentukan fokus konseling, strategi pengelolaan emosi, atau langkah psikoterapi sesuai kebutuhan profesional.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">4</div>
                            <h3 class="h6 fw-bold mb-1">Evaluasi &amp; Keberlanjutan</h3>
                            <p class="small mb-0">Menyusun langkah lanjutan yang realistis agar perubahan positif terasa dalam keseharian Anda.</p>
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
                    <h2 class="p2-section-title">Pertanyaan Umum Psikolog Remaja dan Dewasa</h2>
                </div>
                <div class="accordion p2-accordion" id="faqRemajaDewasa">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqRd{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqRd{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqRd{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqRemajaDewasa">
                                <div class="accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta-banner', [
    'title' => 'Berikan Ruang bagi Diri Anda untuk Pulih dan Bertumbuh',
    'text' => 'Mulai langkah pertama Anda hari ini bersama Psikolog Remaja dan Dewasa P2JAPSI di Harapan Indah, Bekasi.',
])
@endsection
