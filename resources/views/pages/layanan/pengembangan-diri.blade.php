@extends('layouts.app')

@section('title', 'Program Pengembangan Diri – Evaforia Academy | P2JAPSI Bekasi')
@section('meta_description', 'Program Pengembangan Diri (Anak, Remaja, Dewasa) Evaforia Academy by P2JAPSI Bekasi: kelas keterampilan sosial, kelas kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, art therapy, dan lainnya.')
@section('meta_keywords', 'evaforia academy, program pengembangan diri bekasi, kelas percaya diri anak bekasi, kelas public speaking bekasi, kontrol kecemasan, kelola amarah, art therapy bekasi')
@section('og_image', asset('assets/images/layanan-pengembangan-diri.webp'))
@section('og_image_alt', 'Program Pengembangan Diri Evaforia Academy by P2JAPSI Bekasi')

@section('content')
@php
    $classes = [
        [
            'title' => 'Kelas Keterampilan Sosial',
            'desc' => 'Melatih kemampuan berkomunikasi, bekerja sama, membangun empati, serta menjalin pertemanan dan relasi yang sehat di sekolah, kampus, maupun lingkungan kerja.',
            'icon' => 'users',
            'tone' => 'blue',
        ],
        [
            'title' => 'Kelas Kepercayaan Diri',
            'desc' => 'Membantu peserta mengenali kekuatan diri, mengatasi rasa minder, dan membangun keberanian untuk tampil serta mengambil keputusan dengan yakin.',
            'icon' => 'sparkles',
            'tone' => 'orange',
        ],
        [
            'title' => 'Kelas Kontrol Kecemasan',
            'desc' => 'Mempelajari teknik regulasi diri, pernapasan terarah, dan pola pikir adaptif untuk menenangkan pikiran saat menghadapi tekanan maupun situasi baru.',
            'icon' => 'shield-check',
            'tone' => 'green',
        ],
        [
            'title' => 'Kelas Public Speaking',
            'desc' => 'Mengasah keterampilan berbicara di depan umum secara terstruktur, artikulatif, dan penuh percaya diri untuk presentasi, diskusi, maupun kepemimpinan.',
            'icon' => 'mic',
            'tone' => 'blue',
        ],
        [
            'title' => 'Kelas Kelola Amarah',
            'desc' => 'Membantu mengenali pemicu emosi marah, menyalurkan emosi secara sehat, serta merespons konflik dengan lebih tenang dan asertif.',
            'icon' => 'heart-pulse',
            'tone' => 'orange',
        ],
        [
            'title' => 'Art Therapy',
            'desc' => 'Pendekatan ekspresif melalui media seni kreatif untuk membantu menyalurkan emosi, meredakan stres, dan menumbuhkan kesadaran diri secara menyenangkan.',
            'icon' => 'palette',
            'tone' => 'green',
        ],
    ];

    $ageGroups = [
        [
            'badge' => 'Kelompok Anak',
            'title' => 'Tumbuh Percaya Diri &amp; Cakap Bersosialisasi',
            'desc' => 'Dirancang dengan metode belajar yang hangat, interaktif, dan berbasis aktivitas bermain maupun seni agar anak nyaman mengekspresikan diri.',
            'tone' => 'blue',
        ],
        [
            'badge' => 'Kelompok Remaja',
            'title' => 'Penguatan Jati Diri, Komunikasi &amp; Regulasi Emosi',
            'desc' => 'Mendampingi remaja mengasah keberanian berbicara di depan umum, mengelola kecemasan akademik/sosial, serta membangun kepercayaan diri positif.',
            'tone' => 'green',
        ],
        [
            'badge' => 'Kelompok Dewasa',
            'title' => 'Kematangan Emosi &amp; Pengembangan Kapasitas Diri',
            'desc' => 'Membantu individu dewasa meningkatkan keterampilan komunikasi, kontrol emosi dan amarah, manajemen kecemasan, serta ketenangan mental dalam karier dan relasi.',
            'tone' => 'orange',
        ],
    ];

    $faqs = [
        [
            'q' => 'Apa itu Evaforia Academy di P2JAPSI?',
            'a' => 'Evaforia Academy adalah wadah Program Pengembangan Diri dari P2JAPSI untuk anak, remaja, dan dewasa yang menghadirkan berbagai kelas terarah seperti keterampilan sosial, kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, art therapy, dan kelas pengembangan diri lainnya.',
        ],
        [
            'q' => 'Siapa saja yang dapat mengikuti kelas Evaforia Academy?',
            'a' => 'Program ini terbuka untuk kelompok usia anak, remaja, maupun dewasa. Materi dan metode pendampingan disesuaikan dengan tahap perkembangan serta kebutuhan masing-masing kelompok peserta.',
        ],
        [
            'q' => 'Apakah tersedia pilihan kelas lainnya selain yang tercantum?',
            'a' => 'Ya. Selain kelas keterampilan sosial, kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, dan art therapy, Evaforia Academy juga menghadirkan topik pengembangan diri lainnya serta program khusus bagi sekolah atau komunitas.',
        ],
        [
            'q' => 'Bagaimana cara mendaftar dan menanyakan jadwal kelas terdekat?',
            'a' => 'Anda dapat mengisi formulir pada halaman Informasi & Pendaftaran atau langsung menghubungi admin P2JAPSI melalui WhatsApp 081901122321 untuk informasi jadwal batch terbaru dan ketentuan pendaftaran.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Program Pengembangan Diri – Evaforia Academy P2JAPSI',
    'description' => 'Kelas keterampilan sosial, kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, dan art therapy untuk anak, remaja, dan dewasa di Bekasi.',
    'serviceType' => 'Program Pengembangan Diri',
    'image' => asset('assets/images/layanan-pengembangan-diri.webp'),
    'audience' => 'Anak, Remaja, dan Dewasa',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Program Pengembangan Diri'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Evaforia Academy &bull; Anak, Remaja, Dewasa</span>
                <h1 class="p2-page-title">Program Pengembangan Diri (Anak, Remaja, Dewasa)</h1>
                <p class="p2-lead mb-4">
                    Melalui <strong>Evaforia Academy</strong>, P2JAPSI menghadirkan beragam kelas pengembangan diri yang hangat, aplikatif, dan terarah: mulai dari kelas keterampilan sosial, kelas kepercayaan diri, kelas kontrol kecemasan, kelas public speaking, kelas kelola amarah, art therapy, dan lainnya.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Daftar Program Sekarang</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a
                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan jadwal Program Pengembangan Diri – Evaforia Academy.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-outline">
                        <span>Tanya Kelas Evaforia Academy</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/layanan-pengembangan-diri.webp') }}"
                        alt="Program Pengembangan Diri Evaforia Academy P2JAPSI untuk anak, remaja, dan dewasa"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Daftar Kelas Evaforia Academy -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag mb-3">Evaforia Academy</span>
                <h2 class="p2-section-title">Pilihan Kelas Pengembangan Diri</h2>
                <p class="mb-0">
                    Setiap kelas dirancang secara praktis bersama fasilitator dan tim psikologi P2JAPSI untuk membantu peserta bertumbuh secara emosional, sosial, dan personal.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($classes as $classItem)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <div class="p2-card p2-card--hover d-flex flex-column">
                        <div class="p2-icon-box p2-icon-box--{{ $classItem['tone'] }}">
                            <i data-lucide="{{ $classItem['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ $classItem['title'] }}</h3>
                        <p class="small mb-0 flex-grow-1">{{ $classItem['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4 reveal-up">
            <p class="small text-muted mb-0">
                Serta beragam kelas pengembangan diri lainnya yang disesuaikan dengan kebutuhan peserta, sekolah, maupun komunitas.
            </p>
        </div>
    </div>
</section>

<!-- Segmen Usia (Anak, Remaja, Dewasa) -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Menjangkau Semua Tahap Usia</span>
                <h2 class="p2-section-title">Pendekatan Sesuai Kelompok Usia Peserta</h2>
                <p class="mb-0">
                    Evaforia Academy mengelompokkan materi dan aktivitas agar sesuai dengan kebutuhan perkembangan anak, remaja, maupun dewasa.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($ageGroups as $group)
                <div class="col-lg-4 reveal-up">
                    <div class="p2-card d-flex flex-column">
                        <span class="p2-pill-tag p2-pill-tag--{{ $group['tone'] }} align-self-start mb-3">{{ $group['badge'] }}</span>
                        <h3 class="h5 fw-bold mb-2">{!! $group['title'] !!}</h3>
                        <p class="small mb-0 flex-grow-1">{{ $group['desc'] }}</p>
                    </div>
                </div>
            @endforeach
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
                    <h2 class="p2-section-title">Pertanyaan Umum Evaforia Academy</h2>
                </div>
                <div class="accordion p2-accordion" id="faqPengembanganDiri">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqPd{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqPd{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqPd{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqPengembanganDiri">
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
    'title' => 'Siap Bertumbuh Bersama Evaforia Academy by P2JAPSI?',
    'text' => 'Konsultasikan kelas pengembangan diri yang paling sesuai untuk anak, remaja, atau diri Anda sendiri bersama admin P2JAPSI.',
])
@endsection
