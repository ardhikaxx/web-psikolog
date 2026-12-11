@extends('layouts.app')

@section('title', 'Holiday Camp Anak & Remaja (Usia 4–15 Tahun) | P2JAPSI Bekasi')
@section('meta_description', 'Holiday Camp P2JAPSI Bekasi: kegiatan liburan edukatif, kreatif, dan penuh keceriaan untuk anak usia 4–15 tahun. Melatih kemandirian, keterampilan sosial, kreativitas, dan kepercayaan diri.')
@section('meta_keywords', 'holiday camp bekasi, holiday camp anak, kegiatan liburan anak bekasi, kelas liburan anak 4-15 tahun, program liburan psikologi anak')
@section('og_image', asset('assets/images/layanan-holiday-camp.webp'))
@section('og_image_alt', 'Kegiatan Holiday Camp Anak Usia 4–15 Tahun P2JAPSI Bekasi')

@section('content')
@php
    $activities = [
        [
            'title' => 'Permainan Kolaboratif & Sosial',
            'desc' => 'Aktivitas kelompok yang seru untuk melatih kerja sama, empati, berbagi peran, dan membangun pertemanan baru secara sehat.',
            'icon' => 'users',
            'tone' => 'blue',
        ],
        [
            'title' => 'Eksplorasi Seni & Kreativitas',
            'desc' => 'Kegiatan art & craft, menggambar ekspresif, dan proyek kreatif yang merangsang imajinasi serta motorik halus anak.',
            'icon' => 'palette',
            'tone' => 'orange',
        ],
        [
            'title' => 'Kepercayaan Diri & Berani Tampil',
            'desc' => 'Latihan bercerita, presentasi ringan, dan permainan peran yang menumbuhkan keberanian mengekspresikan ide di depan teman.',
            'icon' => 'sparkles',
            'tone' => 'green',
        ],
        [
            'title' => 'Kenali Emosi & Regulasi Diri',
            'desc' => 'Belajar mengenali perasaan senang, kesal, atau cemas melalui media permainan sehingga anak mampu menenangkan diri dengan positif.',
            'icon' => 'smile',
            'tone' => 'blue',
        ],
        [
            'title' => 'Eksperimen Seru & Problem Solving',
            'desc' => 'Tantangan logika dan eksperimen ringan berbasis bermain untuk mengasah rasa ingin tahu, fokus, serta kemampuan memecahkan masalah.',
            'icon' => 'lightbulb',
            'tone' => 'orange',
        ],
        [
            'title' => 'Kemandirian & Tanggung Jawab',
            'desc' => 'Pembiasaan rutinitas positif yang melatih anak mengambil keputusan sederhana, merapikan karya sendiri, dan saling menghargai.',
            'icon' => 'compass',
            'tone' => 'green',
        ],
    ];

    $ageGroups = [
        [
            'badge' => 'Usia 4–6 Tahun',
            'title' => 'Eksplorasi Sensori, Motorik &amp; Berani Bersosialisasi',
            'desc' => 'Dirancang melalui permainan edukatif yang hangat dan ramah anak untuk melatih motorik, keberanian berinteraksi, serta kemandirian dasar.',
            'tone' => 'blue',
        ],
        [
            'badge' => 'Usia 7–11 Tahun',
            'title' => 'Kreativitas, Kerja Sama Tim &amp; Pengelolaan Emosi',
            'desc' => 'Mengajak anak usia sekolah dasar aktif berkarya, berkolaborasi dalam proyek kelompok, dan melatih komunikasi yang positif bersama teman sebaya.',
            'tone' => 'green',
        ],
        [
            'badge' => 'Usia 12–15 Tahun',
            'title' => 'Kepercayaan Diri, Kepemimpinan &amp; Problem Solving',
            'desc' => 'Membantu pra-remaja dan remaja mengasah keberanian berbicara, kerja tim, pemecahan masalah kreatif, serta pengenalan potensi diri selama liburan.',
            'tone' => 'orange',
        ],
    ];

    $faqs = [
        [
            'q' => 'Siapa saja yang dapat mengikuti Holiday Camp P2JAPSI?',
            'a' => 'Holiday Camp terbuka untuk anak dan pra-remaja mulai usia 4 hingga 15 tahun. Peserta akan dikelompokkan sesuai rentang usianya agar aktivitas dan materi tetap nyaman, aman, serta sesuai tahap perkembangan.',
        ],
        [
            'q' => 'Kegiatan apa saja yang dilakukan selama Holiday Camp?',
            'a' => 'Peserta akan mengikuti beragam aktivitas edukatif dan menyenangkan seperti permainan kolaboratif, art & craft, latihan kepercayaan diri, pengenalan emosi, eksperimen seru, hingga mini showcase karya di akhir sesi.',
        ],
        [
            'q' => 'Apakah kegiatan Holiday Camp didampingi oleh tim psikologi?',
            'a' => 'Ya. Seluruh rangkaian aktivitas Holiday Camp dirancang dan didampingi bersama tim psikologi serta fasilitator P2JAPSI yang berpengalaman mendampingi anak dan remaja secara hangat dan suportif.',
        ],
        [
            'q' => 'Bagaimana cara mendaftar dan mengetahui jadwal Holiday Camp terdekat?',
            'a' => 'Orang tua dapat mengisi formulir pada halaman Informasi & Pendaftaran atau langsung menghubungi admin P2JAPSI melalui WhatsApp 081901122321 untuk informasi tema, jadwal liburan terdekat, dan kuota peserta.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Holiday Camp Anak & Remaja (Usia 4–15 Tahun) P2JAPSI Bekasi',
    'description' => 'Kegiatan liburan sekolah edukatif dan kreatif untuk anak usia 4–15 tahun di Bekasi guna melatih kemandirian, keterampilan sosial, regulasi emosi, dan kepercayaan diri.',
    'serviceType' => 'Holiday Camp Anak',
    'image' => asset('assets/images/layanan-holiday-camp.webp'),
    'audience' => 'Anak dan Remaja Usia 4–15 Tahun',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Holiday Camp'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Kegiatan Liburan Anak &bull; Usia 4–15 Tahun</span>
                <h1 class="p2-page-title">Holiday Camp (Usia 4–15 Tahun)</h1>
                <p class="p2-lead mb-4">
                    Isi masa liburan sekolah dengan pengalaman yang seru, bermakna, dan bebas gawai berlebih! <strong>Holiday Camp P2JAPSI</strong> menghadirkan kegiatan liburan terarah untuk anak mulai usia <strong>4–15 tahun</strong> guna mengasah kreativitas, kemandirian, keterampilan sosial, dan kepercayaan diri.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Daftar Holiday Camp</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a
                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan jadwal dan informasi Holiday Camp untuk anak usia 4-15 tahun.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-outline">
                        <span>Tanya Jadwal Holiday Camp</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/layanan-holiday-camp.webp') }}"
                        alt="Kegiatan Holiday Camp P2JAPSI yang ceria untuk anak usia 4 hingga 15 tahun"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ragam Aktivitas Holiday Camp -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Seru &amp; Bermakna</span>
                <h2 class="p2-section-title">Ragam Aktivitas Holiday Camp</h2>
                <p class="mb-0">
                    Setiap sesi memadukan keceriaan bermain dengan stimulasi psikologis positif agar anak pulang membawa pengalaman berkesan dan keterampilan baru.
                </p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($activities as $activity)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <div class="p2-card p2-card--hover d-flex flex-column">
                        <div class="p2-icon-box p2-icon-box--{{ $activity['tone'] }}">
                            <i data-lucide="{{ $activity['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ $activity['title'] }}</h3>
                        <p class="small mb-0 flex-grow-1">{{ $activity['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pengelompokan Usia (4-15 Tahun) -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Disesuaikan Tahap Tumbuh Kembang</span>
                <h2 class="p2-section-title">Kelompok Usia Peserta 4–15 Tahun</h2>
                <p class="mb-0">
                    Agar setiap anak merasa nyaman dan tertantang secara tepat, kegiatan Holiday Camp dikelompokkan berdasarkan rentang usia peserta.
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
                    <h2 class="p2-section-title">Pertanyaan Umum Holiday Camp</h2>
                </div>
                <div class="accordion p2-accordion" id="faqHolidayCamp">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqHc{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqHc{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqHc{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqHolidayCamp">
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
    'title' => 'Yuk, Buat Liburan Anak Lebih Ceria & Bermakna!',
    'text' => 'Daftarkan putra-putri Anda usia 4–15 tahun pada Holiday Camp P2JAPSI dan tanyakan jadwal terdekat bersama admin kami.',
])
@endsection
