@extends('layouts.app')

@section('title', 'Psikolog Pasangan/Keluarga Bekasi | P2JAPSI – Layanan Jasa Psikologi')
@section('meta_description', 'Layanan Psikolog Pasangan/Keluarga di P2JAPSI Harapan Indah, Bekasi untuk konseling pranikah, pernikahan, komunikasi rumah tangga, parenting, dan terapi keluarga.')
@section('meta_keywords', 'konsultasi pasangan bekasi, psikolog keluarga bekasi, konseling pernikahan bekasi, terapi keluarga bekasi, psikolog harapan indah')
@section('og_image', asset('assets/images/layanan-dewasa-pasangan.webp'))
@section('og_image_alt', 'Layanan Psikolog Pasangan dan Keluarga P2JAPSI Harapan Indah, Bekasi')

@section('content')
@php
    $topics = [
        [
            'title' => 'Konseling Pranikah &amp; Pasangan',
            'desc' => 'Ruang dialog yang adil dan netral bagi calon pasangan maupun pasangan untuk menyelaraskan nilai, harapan, dan pola komunikasi sebelum maupun selama menjalani relasi.',
            'icon' => 'heart-handshake',
            'tone' => 'orange',
            'points' => [
                'Kesiapan emosional dan komunikasi sehat pranikah',
                'Menjembatani perbedaan nilai, peran, dan ekspektasi',
                'Membangun kepercayaan serta resolusi konflik yang konstruktif',
            ],
        ],
        [
            'title' => 'Konsultasi Pernikahan &amp; Rumah Tangga',
            'desc' => 'Pendampingan profesional bagi suami-istri dalam mengurai konflik berulang, hambatan komunikasi, luka kepercayaan, hingga dinamika rumah tangga secara objektif.',
            'icon' => 'home',
            'tone' => 'blue',
            'points' => [
                'Memperbaiki pola komunikasi dan saling mendengarkan',
                'Pemulihan kepercayaan dan keharmonisan rumah tangga',
                'Pengambilan keputusan bersama secara tenang dan sehat',
            ],
        ],
        [
            'title' => 'Konseling &amp; Terapi Keluarga',
            'desc' => 'Mendampingi keluarga dalam membangun komunikasi positif antaranggota keluarga, menyelaraskan pola asuh (parenting), dan menghadapi transisi kehidupan bersama.',
            'icon' => 'users',
            'tone' => 'green',
            'points' => [
                'Komunikasi positif antara orang tua, anak, dan keluarga besar',
                'Keselarasan pola asuh (parenting) dalam keluarga',
                'Terapi keluarga terarah dalam suasana aman dan rahasia',
            ],
        ],
    ];

    $faqs = [
        [
            'q' => 'Apakah konsultasi pasangan harus dihadiri oleh kedua belah pihak?',
            'a' => 'Idealnya konsultasi pasangan dihadiri bersama agar kedua sudut pandang dapat didengarkan secara seimbang. Namun jika salah satu pihak ingin berkonsultasi terlebih dahulu untuk memetakan situasi, hal tersebut juga dapat didiskusikan dengan admin kami.',
        ],
        [
            'q' => 'Apakah seluruh cerita dalam sesi konseling pasangan dan keluarga dijaga kerahasiaannya?',
            'a' => 'Ya. Kerahasiaan klien merupakan prinsip etika utama profesi psikolog di P2JAPSI. Ruang konseling dijaga netral, aman, dan penuh rasa hormat bagi setiap pihak.',
        ],
        [
            'q' => 'Kapan pasangan atau keluarga sebaiknya berkonsultasi ke psikolog?',
            'a' => 'Anda dapat berkonsultasi baik secara preventif (seperti persiapan pranikah atau penyelarasan pola asuh) maupun saat menghadapi konflik berulang, kebuntuan komunikasi, atau perubahan besar dalam keluarga.',
        ],
        [
            'q' => 'Kapan waktu pelayanan Psikolog Pasangan/Keluarga di P2JAPSI?',
            'a' => 'Layanan tersedia setiap Senin–Sabtu pukul 08.00–19.00 WIB dan hari Minggu dengan perjanjian terlebih dahulu melalui admin WhatsApp P2JAPSI di 081901122321.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Layanan Psikolog Pasangan & Keluarga P2JAPSI Bekasi',
    'description' => 'Konseling pranikah, konsultasi pernikahan dan rumah tangga, penyelarasan pola asuh, dan terapi keluarga di Harapan Indah, Bekasi.',
    'serviceType' => 'Psikolog Pasangan dan Keluarga',
    'image' => asset('assets/images/layanan-dewasa-pasangan.webp'),
    'audience' => 'Pasangan dan Keluarga',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Psikolog Pasangan/Keluarga'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Layanan Pasangan &amp; Keluarga</span>
                <h1 class="p2-page-title">Merawat Komunikasi, Kepercayaan, dan Keharmonisan Pasangan &amp; Keluarga</h1>
                <p class="p2-lead mb-4">
                    Setiap relasi dan keluarga membutuhkan ruang aman untuk saling mendengar dan bertumbuh bersama. Tim Psikolog Pasangan/Keluarga P2JAPSI mendampingi pasangan pranikah, suami-istri, dan keluarga secara netral, empatik, dan berorientasi solusi.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Jadwalkan Sesi Pasangan/Keluarga</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('psikolog.index') }}" class="btn-p2-outline">
                        <span>Kenali Tim Psikolog Kami</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/layanan-dewasa-pasangan.webp') }}"
                        alt="Suasana konsultasi pasangan dan keluarga yang hangat dan tenang bersama psikolog"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tiga Layanan Utama Pasangan & Keluarga -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag mb-3">Fokus Pendampingan</span>
                <h2 class="p2-section-title">Layanan Konseling Pasangan, Pernikahan &amp; Keluarga</h2>
                <p class="mb-0">
                    Pastikan Anda percaya dan terbuka atas dinamika yang sedang dialami. Psikolog Bekasi P2Japsi #melayani dengan hati dan empati.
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
                        <h3 class="h4 fw-bold mb-2">{!! $item['title'] !!}</h3>
                        <p class="mb-4">{{ $item['desc'] }}</p>
                        <ul class="list-unstyled d-flex flex-column gap-2 mt-auto pt-3 border-top mb-0 small">
                            @foreach ($item['points'] as $pt)
                                <li class="d-flex align-items-start gap-2">
                                    <i data-lucide="check" width="16" height="16" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                                    <span>{{ $pt }}</span>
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
                <h2 class="p2-section-title">Bagaimana Proses Konseling Berlangsung?</h2>
                <p class="mb-0">
                    Setiap pihak diberikan ruang yang setara dan nyaman untuk menyampaikan sudut pandangnya tanpa merasa dihakimi.
                </p>
            </div>
            <div class="col-lg-7 reveal-up">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">1</div>
                            <h3 class="h6 fw-bold mb-1">Pendaftaran &amp; Penentuan Jadwal</h3>
                            <p class="small mb-0">Hubungi admin WhatsApp P2JAPSI atau isi form pendaftaran untuk menentukan jadwal sesi bersama.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">2</div>
                            <h3 class="h6 fw-bold mb-1">Pemetaan Dinamika Relasi</h3>
                            <p class="small mb-0">Psikolog mendengarkan cerita setiap pihak secara netral untuk memahami akar persoalan dan kebutuhan masing-masing.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">3</div>
                            <h3 class="h6 fw-bold mb-1">Latihan Komunikasi &amp; Solusi</h3>
                            <p class="small mb-0">Menyusun strategi komunikasi positif, kesepakatan peran, dan langkah penyelesaian konflik yang realistis.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card p-4">
                            <div class="p2-step-badge mb-3">4</div>
                            <h3 class="h6 fw-bold mb-1">Evaluasi &amp; Pendampingan Lanjutan</h3>
                            <p class="small mb-0">Memantau perkembangan hubungan dan menjaga keberlanjutan kebiasaan sehat dalam keluarga.</p>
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
                    <h2 class="p2-section-title">Pertanyaan Umum Psikolog Pasangan/Keluarga</h2>
                </div>
                <div class="accordion p2-accordion" id="faqPasanganKeluarga">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqPk{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqPk{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqPk{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqPasanganKeluarga">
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
    'title' => 'Bangun Relasi & Keluarga yang Lebih Hangat Bersama P2JAPSI',
    'text' => 'Jadwalkan sesi konsultasi pasangan atau keluarga Anda bersama psikolog profesional P2JAPSI di Harapan Indah, Bekasi.',
])
@endsection
