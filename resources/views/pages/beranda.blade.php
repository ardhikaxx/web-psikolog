@extends('layouts.app')

@section('title', 'P2JAPSI – Layanan Jasa Psikologi | Konsultan Psikologi Bekasi')
@section('meta_description', 'P2JAPSI adalah klinik psikologi dan praktek psikolog Bekasi di Harapan Indah. Layanan konsultasi psikolog anak, keluarga, pasangan, tes IQ Bekasi, tes minat bakat, psikotes, hipnoterapi Bekasi, dan Evaforia Academy.')
@section('meta_keywords', 'psikolog bekasi, psikolog harapan indah, konsultasi psikolog di bekasi, klinik psikologi di bekasi, praktek psikolog terdekat, hipnoterapi bekasi, psikotes bekasi')
@section('og_image', asset('assets/images/hero-konsultasi.webp'))
@section('og_image_alt', 'Konsultasi Psikolog Profesional di P2JAPSI Harapan Indah, Bekasi')

@section('content')
@php
    $timData = require resource_path('views/partials/tim-data.php');
    $psychologistSlugs = collect($timData['psychologists'])->pluck('slug')->all();
    $additionalHypnotherapists = collect($timData['hypnotherapists'])
        ->reject(fn (array $h): bool => in_array($h['slug'], $psychologistSlugs, true));
    $homePsychologists = collect($timData['psychologists'])
        ->reject(fn (array $p): bool => $p['is_founder'])
        ->concat($additionalHypnotherapists)
        ->values();
    $stats = [
        [
            'number' => 8,
            'suffix' => '+',
            'label' => 'Partner Sekolah',
            'sub' => 'Asesmen &amp; Psikoedukasi Sekolah',
            'icon' => 'school',
            'tone' => 'blue',
        ],
        [
            'number' => 30,
            'suffix' => '+',
            'label' => 'Partner Perusahaan',
            'sub' => 'Rekrutmen &amp; Pengembangan SDM',
            'icon' => 'building-2',
            'tone' => 'green',
        ],
        [
            'number' => 3007,
            'suffix' => '+',
            'label' => 'Klien yang Ditangani',
            'sub' => 'Individu, Anak, Remaja &amp; Pasangan',
            'icon' => 'users',
            'tone' => 'orange',
        ],
    ];

    $featuredServices = [
        [
            'title' => 'Konsultasi Psikologi',
            'desc' => 'Pendampingan psikologis individu untuk anak, remaja, dewasa, serta konsultasi pasangan dalam suasana aman dan penuh empati.',
            'icon' => 'message-circle-heart',
            'tone' => 'blue',
            'url' => route('layanan.index'),
        ],
        [
            'title' => 'Hipnoterapi',
            'desc' => 'Pendekatan relaksasi terfokus yang membantu mengelola beban emosi, kebiasaan, dan ketenangan diri secara profesional.',
            'icon' => 'sparkles',
            'tone' => 'green',
            'url' => route('hipnoterapis'),
        ],
        [
            'title' => 'Psikotes',
            'desc' => 'Pemeriksaan psikologis meliputi tes inteligensi/IQ, kesiapan masuk SD, minat dan bakat, hingga pemetaan kepribadian.',
            'icon' => 'clipboard-check',
            'tone' => 'orange',
            'url' => route('layanan.pendidikan'),
        ],
        [
            'title' => 'Psikoterapi',
            'desc' => 'Intervensi psikologis terstruktur sesuai kebutuhan klinis untuk membantu pemulihan dan keseimbangan kesehatan mental.',
            'icon' => 'heart-pulse',
            'tone' => 'blue',
            'url' => route('layanan.remaja-dewasa'),
        ],
        [
            'title' => 'Program Pengembangan Diri',
            'desc' => 'Evaforia Academy (Anak, Remaja, Dewasa): kelas keterampilan sosial, kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, art therapy, dan lainnya.',
            'icon' => 'trending-up',
            'tone' => 'green',
            'url' => route('layanan.pengembangan-diri'),
        ],
        [
            'title' => 'Psikologi Industri & Organisasi',
            'desc' => 'Layanan asesmen center, psikotes karyawan, head hunter, dan psikoedukasi untuk mendukung pengembangan SDM perusahaan.',
            'icon' => 'briefcase',
            'tone' => 'orange',
            'url' => route('layanan.industri-organisasi'),
        ],
    ];

    $reasons = [
        [
            'title' => 'Pendekatan Profesional & Beretika',
            'desc' => 'Setiap layanan dijalankan berlandaskan standar keilmuan psikologi, kerahasiaan klien, serta komitmen pada continuous improvement.',
            'icon' => 'shield-check',
            'tone' => 'blue',
        ],
        [
            'title' => 'Melayani dengan Hati dan Empati',
            'desc' => 'Kami menciptakan ruang aman agar Anda merasa dipercaya, didengarkan tanpa dihakimi, dan terbuka atas tantangan yang sedang dihadapi.',
            'icon' => 'heart-handshake',
            'tone' => 'orange',
        ],
        [
            'title' => 'Pilihan Layanan yang Beragam',
            'desc' => 'Mulai dari konsultasi individu dan pasangan, psikotes, hipnoterapi, psikoterapi, hingga layanan asesmen sekolah dan korporasi.',
            'icon' => 'layers',
            'tone' => 'green',
        ],
        [
            'title' => 'Menjangkau Berbagai Kelompok Usia',
            'desc' => 'Layanan dirancang sesuai tahap perkembangan anak, remaja, dewasa, pasangan, keluarga, tenaga pendidik, hingga profesional.',
            'icon' => 'users-round',
            'tone' => 'blue',
        ],
        [
            'title' => 'Pendekatan Sesuai Kebutuhan Klien',
            'desc' => 'Setiap individu dan organisasi memiliki konteks yang unik. Metode pendampingan selalu disesuaikan dengan kebutuhan spesifik klien.',
            'icon' => 'compass',
            'tone' => 'green',
        ],
    ];

    $artikelData = require resource_path('views/partials/artikel-data.php');
    $homeArticles = collect($artikelData['articles'])->take(3);

    $homeFaqs = [
        [
            'q' => 'Di mana alamat praktek psikolog & klinik psikologi P2JAPSI di Bekasi?',
            'a' => 'P2JAPSI berlokasi di kawasan Harapan Indah, tepatnya di dekat Growing Tree Daycare & Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17211, melayani klien dari Harapan Indah, Kota Bekasi, Kabupaten Bekasi, hingga Jakarta Timur.',
        ],
        [
            'q' => 'Apa saja layanan psikolog, psikotes, dan hipnoterapi yang tersedia di P2JAPSI?',
            'a' => 'Tersedia layanan konsultasi Psikolog Anak, Psikolog Remaja dan Dewasa, Psikolog Pasangan/Keluarga, Psikologi Pendidikan (Psikotes kesiapan masuk SD, tes IQ, tes minat dan bakat), Psikologi Industri & Organisasi (psikotes karyawan, asesmen center, head hunter), Hipnoterapi klinis, Psikoterapi, Program Pengembangan Diri Evaforia Academy, dan Holiday Camp anak usia 4–15 tahun.',
        ],
        [
            'q' => 'Bagaimana cara mendaftar dan menanyakan biaya konsultasi psikolog atau hipnoterapi di Bekasi?',
            'a' => 'Anda dapat mengisi formulir pada halaman Informasi & Pendaftaran atau menghubungi admin resmi P2JAPSI via telepon/WhatsApp 081901122321 (serta No Admin (2) 081299984321). Admin akan menyampaikan ketersediaan jadwal dan rincian ketentuan administrasi/biaya layanan secara transparan sesuai kebutuhan sesi Anda.',
        ],
        [
            'q' => 'Kapan jam operasional layanan P2JAPSI Bekasi?',
            'a' => 'Jam pelayanan reguler P2JAPSI buka setiap hari Senin hingga Sabtu pukul 08.00 – 19.00 WIB, serta hari Minggu dengan perjanjian terlebih dahulu.',
        ],
        [
            'q' => 'Apakah psikolog dan hipnoterapis di P2JAPSI memiliki izin praktik resmi?',
            'a' => 'Ya. Seluruh psikolog P2JAPSI memiliki izin praktik resmi (SIPP dan STR.PK aktif), dan praktisi hipnoterapi kami tersertifikasi resmi oleh PRAHIPTI sehingga pendampingan berlangsung aman, etis, dan profesional.',
        ],
    ];
@endphp

@include('partials.faq-schema', ['faqs' => $homeFaqs])

<!-- 1. Hero Section (Two-Side Organic Split Layout) -->
<section class="p2-hero">
    <div class="p2-hero-aura" aria-hidden="true">
        <span class="p2-aura-orb p2-aura-orb--blue"></span>
        <span class="p2-aura-orb p2-aura-orb--green"></span>
    </div>

    {{-- Delicate left-side orbital curves to balance right visual --}}
    <svg class="p2-hero-left-orbit d-none d-lg-block" viewBox="0 0 720 640" fill="none" preserveAspectRatio="xMinYMid slice" aria-hidden="true">
        <circle cx="95" cy="520" r="250" stroke="rgba(30, 127, 195, 0.12)" stroke-width="1.4"/>
        <ellipse cx="165" cy="230" rx="290" ry="150" transform="rotate(-18 165 230)" stroke="rgba(124, 193, 66, 0.18)" stroke-width="1.3"/>
    </svg>

    {{-- SVG clipPath for organic sweeping curved left border on desktop --}}
    <svg width="0" height="0" style="position: absolute;" aria-hidden="true">
        <defs>
            <clipPath id="p2HeroOrganicCurve" clipPathUnits="objectBoundingBox">
                <path d="M 0.34,0 L 1,0 L 1,1 L 0.14,1 C 0.04,1 0,0.92 0,0.79 L 0,0.39 C 0,0.22 0.07,0.14 0.17,0.13 C 0.26,0.12 0.30,0.06 0.34,0 Z" />
            </clipPath>
        </defs>
    </svg>

    <div class="p2-hero-split">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 p2-hero-top-pad reveal-up">
                    <h1 class="p2-hero-title">
                        Temukan Ketenangan, Pahami Diri, dan Tumbuh
                        <span class="p2-hero-accent">
                            Menjadi Lebih Baik
                            <svg class="p2-hero-swoosh" viewBox="0 0 240 16" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M3 11.5C68 3.5 162 2.5 237 9.5" stroke="#7CC142" stroke-width="4" stroke-linecap="round"/>
                            </svg>
                        </span>
                    </h1>
                    <p class="p2-lead mb-4">
                        P2JAPSI hadir di kawasan Harapan Indah, Bekasi sebagai ruang konsultasi psikologi yang hangat dan terpercaya untuk anak, remaja, dewasa, pasangan, sekolah, dan perusahaan.
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-4">
                        <a href="{{ route('pendaftaran') }}" class="btn-p2-warm">
                            <span>Konsultasikan Sekarang</span>
                            <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('layanan.index') }}" class="p2-hero-circle-cta">
                            <span class="p2-hero-circle-icon" aria-hidden="true">
                                <i data-lucide="compass" width="20" height="20"></i>
                            </span>
                            <span>Kenali Layanan<br>Kami</span>
                        </a>
                    </div>

                    <div class="p2-hero-meta-strip">
                        <div class="p2-hero-meta-card">
                            <span class="p2-hero-meta-icon" aria-hidden="true">
                                <i data-lucide="clock" width="17" height="17"></i>
                            </span>
                            <div class="small">
                                <div class="fw-bold text-dark">Senin – Sabtu, 08.00–19.00 WIB</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Minggu dengan perjanjian</div>
                            </div>
                        </div>
                        <div class="p2-hero-meta-card">
                            <span class="p2-hero-meta-icon" aria-hidden="true">
                                <i data-lucide="shield-check" width="17" height="17"></i>
                            </span>
                            <div class="small">
                                <div class="fw-bold text-dark">Psikolog &amp; Hipnoterapis</div>
                                <div class="text-muted" style="font-size: 0.78rem;">Harapan Indah, Kota Bekasi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side Organic Curved Visual Panel -->
        <div class="container d-lg-none">
            <div class="p2-hero-visual-panel">
                <img
                    src="{{ asset('assets/images/hero-konsultasi.webp') }}"
                    alt="Suasana konsultasi psikologi yang hangat dan nyaman bersama psikolog di ruang konseling"
                    class="p2-hero-visual-img"
                    width="1200"
                    height="900">
                <div class="p2-hero-visual-scrim"></div>
                <a href="{{ route('layanan.index') }}" class="p2-hero-glass-card p2-hero-card-empathy-mobile">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <span class="p2-stat-icon" style="width: 30px; height: 30px; border-radius: 9px; background-color: var(--p2-green-soft); color: var(--p2-green-dark);">
                                <i data-lucide="heart-handshake" width="16" height="16" aria-hidden="true"></i>
                            </span>
                            <span class="font-display fw-bold text-dark lh-sm" style="font-size: 0.85rem;">Melayani dengan Empati</span>
                        </div>
                        <i data-lucide="arrow-right" width="15" height="15" class="text-muted flex-shrink-0" aria-hidden="true"></i>
                    </div>
                    <p class="mb-0 text-muted" style="font-size: 0.76rem; line-height: 1.4;">
                        Layanan Psikologi Terbaik dengan Psikolog dan Hipnoterapis Terbaik.
                    </p>
                </a>
            </div>
        </div>

        <div class="p2-hero-visual-panel d-none d-lg-block">
            <img
                src="{{ asset('assets/images/hero-konsultasi.webp') }}"
                alt="Suasana konsultasi psikologi yang hangat dan nyaman bersama psikolog di ruang konseling"
                class="p2-hero-visual-img"
                width="1200"
                height="900"
                fetchpriority="high"
                decoding="async">
            <div class="p2-hero-visual-scrim"></div>

            <!-- Delicate orbital lines matching reference -->
            <svg class="p2-hero-orbit" viewBox="0 0 800 620" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <ellipse cx="420" cy="310" rx="340" ry="155" transform="rotate(-22 420 310)" stroke="rgba(255,255,255,0.45)" stroke-width="1.2"/>
                <circle cx="530" cy="180" r="190" stroke="rgba(255,255,255,0.28)" stroke-width="1"/>
            </svg>

            <!-- Bottom floating glass card -->
            <div class="p2-hero-bottom-dock">
                <a href="{{ route('layanan.index') }}" class="p2-hero-glass-card p2-hero-card-empathy">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="p2-stat-icon" style="width: 34px; height: 34px; border-radius: 10px; background-color: var(--p2-green-soft); color: var(--p2-green-dark);">
                                <i data-lucide="heart-handshake" width="18" height="18" aria-hidden="true"></i>
                            </span>
                            <span class="font-display fw-bold small text-dark lh-sm">Melayani dengan Empati</span>
                        </div>
                        <i data-lucide="arrow-right" width="16" height="16" class="text-muted flex-shrink-0" aria-hidden="true"></i>
                    </div>
                    <p class="mb-0 text-muted" style="font-size: 0.78rem; line-height: 1.45;">
                        Layanan Psikologi Terbaik dengan Psikolog dan Hipnoterapis Terbaik.
                    </p>
                </a>
            </div>

            <div class="p2-hero-visual-dots" aria-hidden="true">
                <span style="background-color: var(--p2-blue);"></span>
                <span style="background-color: var(--p2-orange);"></span>
                <span style="background-color: var(--p2-green);"></span>
            </div>
        </div>
    </div>

    <div class="container position-relative" style="z-index: 3;">
        <!-- 2. Statistik Pencapaian -->
        <div class="p2-stats-bar mt-4 mt-lg-5 reveal-up" aria-label="Statistik Pencapaian P2JAPSI">
            <svg class="p2-stats-orbit" viewBox="0 0 1200 180" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M840 -40C950 65 1060 95 1230 55" stroke="rgba(30, 127, 195, 0.14)" stroke-width="1.5"/>
                <path d="M900 210C1020 115 1110 95 1240 135" stroke="rgba(124, 193, 66, 0.16)" stroke-width="1.5"/>
            </svg>
            <div class="row g-2 g-md-0 align-items-stretch position-relative" style="z-index: 1;">
                @foreach ($stats as $stat)
                    <div class="col-md-4 p2-stat-col">
                        <div class="p2-stat-item p2-stat-item--{{ $stat['tone'] }}">
                            <div class="p2-stat-icon p2-icon-box--{{ $stat['tone'] }}">
                                <i data-lucide="{{ $stat['icon'] }}" width="26" height="26" aria-hidden="true"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="p2-stat-number">
                                    <span data-counter="{{ $stat['number'] }}" data-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</span>
                                </div>
                                <div class="p2-stat-label">{{ $stat['label'] }}</div>
                                <div class="p2-stat-sub">{!! $stat['sub'] !!}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 2b. P2Japsi's Clients -->
@include('partials.clients-marquee')

<!-- Pita Topik Keahlian (Redesigned Interactive Capsule Marquee) -->
@php
    $marqueeTopics = [
        ['label' => 'Psikolog Anak', 'icon' => 'smile', 'tone' => 'blue', 'url' => route('layanan.psikolog-anak')],
        ['label' => 'Psikolog Remaja dan Dewasa', 'icon' => 'user-check', 'tone' => 'green', 'url' => route('layanan.remaja-dewasa')],
        ['label' => 'Psikolog Pasangan/Keluarga', 'icon' => 'heart-handshake', 'tone' => 'orange', 'url' => route('layanan.pasangan-keluarga')],
        ['label' => 'Hipnoterapi Klinis', 'icon' => 'sparkles', 'tone' => 'blue', 'url' => route('hipnoterapis')],
        ['label' => 'Asesmen Minat & Bakat', 'icon' => 'compass', 'tone' => 'green', 'url' => route('layanan.pendidikan')],
        ['label' => 'Psikotes SDM & Perusahaan', 'icon' => 'briefcase', 'tone' => 'orange', 'url' => route('layanan.industri-organisasi')],
        ['label' => 'Cognitive Behavior Therapy', 'icon' => 'brain', 'tone' => 'blue', 'url' => route('layanan.remaja-dewasa')],
        ['label' => 'Parenting & Tumbuh Kembang', 'icon' => 'users', 'tone' => 'green', 'url' => route('layanan.psikolog-anak')],
        ['label' => 'Kelas Pengembangan Diri', 'icon' => 'trending-up', 'tone' => 'orange', 'url' => route('layanan.pengembangan-diri')],
        ['label' => 'Holiday Camp (4–15 Tahun)', 'icon' => 'sun', 'tone' => 'blue', 'url' => route('layanan.holiday-camp')],
    ];
@endphp
<section class="p2-marquee-strip" aria-label="Spektrum Layanan Psikologi P2JAPSI" data-marquee data-marquee-duration="34">
    <div class="p2-marquee-viewport">
        <div class="p2-marquee-track" data-marquee-track>
            @foreach ([1, 2] as $loopCopy)
                <div class="p2-marquee-group" @if($loopCopy === 2) aria-hidden="true" @endif>
                    @foreach ($marqueeTopics as $topic)
                        <a
                            href="{{ $topic['url'] }}"
                            class="p2-marquee-pill p2-marquee-pill--{{ $topic['tone'] }}"
                            @if($loopCopy === 2) tabindex="-1" @endif>
                            <span class="p2-marquee-pill-icon" aria-hidden="true">
                                <i data-lucide="{{ $topic['icon'] }}" width="15" height="15"></i>
                            </span>
                            <span class="p2-marquee-pill-text">{{ $topic['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 2c. Video Pembuka P2JAPSI (9:16) -->
@include('partials.video-pembuka')

<!-- 3. Mengenal Lebih Dekat P2JAPSI (Pinned Split-Scroll Storytelling) -->
<section class="p2-section p2-surface-white pb-5" id="mengenal-p2japsi">
    <div class="container">
        <div class="row g-5 align-items-start" data-pin-container>
            <div class="col-lg-5" data-pin-content>
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Profil Perusahaan</span>
                <h2 class="p2-section-title">Mengenal Lebih Dekat P2JAPSI</h2>
                <p class="mb-3">
                    <strong>P2JAPSI – Layanan Jasa Psikologi</strong> adalah konsultan dan biro layanan jasa psikologi yang berlokasi di kawasan Harapan Indah, Kota Bekasi. Kami hadir untuk menjawab kebutuhan pendampingan psikologis masyarakat secara komprehensif, humanis, dan terstruktur.
                </p>
                <p class="mb-4">
                    P2JAPSI menyediakan layanan Psikolog Anak, Psikolog Remaja dan Dewasa, Psikolog Pasangan/Keluarga, psikologi pendidikan, psikologi industri dan organisasi, hipnoterapi, psikoterapi, psikotes, serta berbagai kelas pengembangan diri bagi individu, kalangan psikologi, dan komunitas.
                </p>

                <div class="p-4 rounded-4" style="background-color: var(--p2-cream); border: 1px solid var(--p2-border);">
                    <div class="d-flex align-items-start gap-3">
                        <div class="p2-icon-box p2-icon-box--orange mb-0 flex-shrink-0">
                            <i data-lucide="target" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-2">Visi P2JAPSI</h3>
                            <p class="mb-0 text-dark p2-word-highlight" data-word-highlight>
                                &ldquo;Menjadikan P2Japsi sebagai perusahaan di bidang jasa psikologi yang mengutamakan profesionalisme dan continuous improvement.&rdquo;
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="d-flex flex-column gap-4">
                    <div class="p2-card p2-card--hover d-flex align-items-start gap-4" style="background-color: var(--p2-blue-soft); border-color: transparent;">
                        <div class="p2-icon-box bg-white text-primary flex-shrink-0 mb-0">
                            <i data-lucide="user-check" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Untuk Individu &amp; Keluarga</h3>
                            <p class="mb-0 small">Pendampingan anak, remaja, dewasa, pasangan, serta layanan psikoterapi dan hipnoterapi yang aman dan rahasia dengan pendekatan penuh empati.</p>
                        </div>
                    </div>

                    <div class="p2-card p2-card--hover d-flex align-items-start gap-4" style="background-color: var(--p2-green-soft); border-color: transparent;">
                        <div class="p2-icon-box bg-white flex-shrink-0 mb-0" style="color: var(--p2-green-dark);">
                            <i data-lucide="book-open-check" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Untuk Sekolah &amp; Pendidikan</h3>
                            <p class="mb-0 small">Psikotes kesiapan masuk SD, tes IQ, asesmen minat bakat siswa, pemetaan gaya belajar, hingga program kerja sama pendampingan sekolah.</p>
                        </div>
                    </div>

                    <div class="p2-card p2-card--hover d-flex align-items-start gap-4" style="background-color: var(--p2-orange-soft); border-color: transparent;">
                        <div class="p2-icon-box bg-white flex-shrink-0 mb-0" style="color: var(--p2-orange-dark);">
                            <i data-lucide="building" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Untuk Perusahaan &amp; HRD</h3>
                            <p class="mb-0 small">Psikotes karyawan, asesmen center kompetensi, layanan head hunter, dan psikoedukasi bagi organisasi serta instansi.</p>
                        </div>
                    </div>

                    <div class="p2-card p2-card--hover d-flex align-items-start gap-4" style="background-color: var(--p2-cream); border-color: var(--p2-border);">
                        <div class="p2-icon-box bg-white flex-shrink-0 mb-0" style="color: var(--p2-blue-dark);">
                            <i data-lucide="award" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Kelas Pengembangan Diri</h3>
                            <p class="mb-0 small">Program pengembangan diri bagi individu dan komunitas, serta kelas Mahir Alat Tes Psikologi khusus bagi kalangan psikologi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA WhatsApp sebelum Layanan Unggulan -->
@include('partials.cta-whatsapp', [
    'id' => 'cta-wa-layanan',
    'surface' => 'white',
    'tone' => 'green',
    'title' => 'Butuh Saran Layanan Psikologi yang Paling Tepat?',
    'text' => 'Ceritakan kebutuhan Anda atau keluarga secara singkat. Admin P2JAPSI siap membantu mengarahkan layanan serta jadwal konsultasi yang paling sesuai.',
    'buttonText' => 'Chat WhatsApp Sekarang',
    'waMessage' => 'Halo Admin P2JAPSI, saya ingin berkonsultasi untuk memilih layanan psikologi yang sesuai dengan kebutuhan saya.',
])

<!-- Dynamic Wave Transition White -> Cream -->
<div class="p2-wave-divider p2-wave-divider--to-cream" data-wave-divider aria-hidden="true">
    <svg viewBox="0 0 1440 56" preserveAspectRatio="none">
        <path d="M0,24 C320,62 640,-8 960,28 C1180,50 1340,34 1440,18 L1440,56 L0,56 Z"/>
    </svg>
</div>

<!-- 4. Layanan Unggulan -->
<section class="p2-section p2-surface-cream pb-5">
    <div class="container">
        <div class="row justify-content-between align-items-end g-3 mb-5 reveal-up">
            <div class="col-lg-7">
                <span class="p2-pill-tag mb-3">Layanan Psikologi P2JAPSI</span>
                <h2 class="p2-section-title mb-2">Layanan Unggulan untuk Setiap Kebutuhan</h2>
                <p class="mb-0">
                    P2JAPSI menghadirkan layanan psikologi terintegrasi bagi individu, pasangan, pelajar, sekolah, maupun perusahaan dengan pendekatan yang disesuaikan kebutuhan Anda.
                </p>
            </div>
            <div class="col-lg-auto">
                <a href="{{ route('layanan.index') }}" class="btn-p2-outline">
                    <span>Semua Layanan</span>
                    <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($featuredServices as $service)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <div class="p2-card p2-card--hover d-flex flex-column">
                        <div class="p2-icon-box p2-icon-box--{{ $service['tone'] }}">
                            <i data-lucide="{{ $service['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ $service['title'] }}</h3>
                        <p class="mb-4 flex-grow-1">{{ $service['desc'] }}</p>
                        <div>
                            <a href="{{ $service['url'] }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                                <span>Pelajari Selengkapnya</span>
                                <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA WhatsApp sebelum Founder P2JAPSI -->
@include('partials.cta-whatsapp', [
    'id' => 'cta-wa-founder',
    'surface' => 'cream',
    'tone' => 'blue',
    'title' => 'Ingin Tanya Jadwal & Biaya Layanan P2JAPSI?',
    'text' => 'Dapatkan informasi ketersediaan jadwal konsultasi, psikotes, hipnoterapi, hingga kelas pengembangan diri langsung bersama admin resmi kami.',
    'buttonText' => 'Tanya via WhatsApp',
    'waMessage' => 'Halo Admin P2JAPSI, saya ingin menanyakan informasi jadwal dan biaya layanan psikologi di P2JAPSI.',
])

<!-- 5. Section Khusus Founder -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="p2-card p-4 p-lg-5 p2-founder-spotlight reveal-up" style="background: linear-gradient(135deg, #FFFFFF 0%, #F6FAFD 100%);">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-md-5 col-lg-4">
                    <div class="p2-portrait-frame p2-portrait-frame--photo">
                        <img
                            src="{{ asset('assets/images/tim/sitti-rahmah-marsidi.webp') }}"
                            alt="Foto profesional Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog – Founder P2JAPSI"
                            class="p2-portrait-cutout"
                            width="405"
                            height="580"
                            loading="lazy"
                            decoding="async">
                    </div>
                </div>
                <div class="col-md-7 col-lg-8">
                    <span class="p2-pill-tag p2-pill-tag--orange mb-3">Founder P2JAPSI &bull; Psikolog Remaja dan Dewasa &bull; Pasangan/Keluarga</span>
                    <h2 class="p2-section-title mb-2">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</h2>
                    <p class="fw-semibold mb-1" style="color: var(--p2-blue-dark);">
                        Founder P2JAPSI – Layanan Jasa Psikologi
                    </p>
                    <p class="small text-muted mb-3">
                        SIPP: 20150132-2025-04-2002 &bull; STR.PK: PA00002069839687 &bull; <strong class="text-dark">Pengalaman praktek ± 14 Tahun</strong>
                    </p>
                    <p class="mb-3">
                        Sebagai Founder P2JAPSI, Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog membangun dan mengarahkan P2JAPSI sebagai biro layanan jasa psikologi di kawasan Harapan Indah, Bekasi yang berpegang teguh pada standar profesionalisme dan pembelajaran berkelanjutan (<em>continuous improvement</em>).
                    </p>
                    <p class="mb-4">
                        Dengan semangat <strong>&ldquo;P2Japsi #melayani dengan hati dan empati&rdquo;</strong>, beliau memastikan setiap layanan — mulai dari konsultasi individu, anak dan remaja, pasangan, pendidikan, hingga industri dan organisasi — berjalan dengan hangat, etis, dan berfokus pada solusi yang tepat bagi klien.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('psikolog.show.sitti-rahmah-marsidi') }}" class="btn-p2-primary">
                            <span>Lihat Profil Lengkap</span>
                            <i data-lucide="user" width="17" height="17" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('psikolog.index') }}" class="btn-p2-outline">
                            <span>Direktori Psikolog</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Tim Psikolog P2JAPSI -->
<section class="p2-section p2-surface-cream pb-5" id="tim-psikolog-beranda">
    <div class="container">
        <div class="row justify-content-between align-items-end g-3 mb-5 reveal-up">
            <div class="col-lg-7">
                <span class="p2-pill-tag mb-3">Tim Psikolog P2JAPSI</span>
                <h2 class="p2-section-title mb-2">Didampingi Psikolog Profesional &amp; Berlisensi</h2>
                <p class="mb-0">
                    Kenali tim psikolog anak, remaja, dewasa, serta keluarga yang siap mendampingi Anda dan orang tercinta dengan hangat dan empati.
                </p>
            </div>
            <div class="col-lg-auto d-flex align-items-center gap-2">
                <button type="button" class="p2-carousel-btn" data-team-prev aria-label="Geser daftar psikolog ke kiri">
                    <i data-lucide="chevron-left" width="20" height="20" aria-hidden="true"></i>
                </button>
                <button type="button" class="p2-carousel-btn" data-team-next aria-label="Geser daftar psikolog ke kanan">
                    <i data-lucide="chevron-right" width="20" height="20" aria-hidden="true"></i>
                </button>
                <a href="{{ route('psikolog.index') }}" class="btn-p2-outline bg-white ms-1">
                    <span>Semua Psikolog</span>
                    <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="p2-team-carousel" data-team-carousel tabindex="0" aria-label="Slider Tim Psikolog P2JAPSI">
            @foreach ($homePsychologists as $psikolog)
                <div class="p2-team-slide reveal-up">
                    <article class="p2-card p2-card--hover d-flex flex-column">
                        <a href="{{ $psikolog['detail_url'] }}" class="d-block">
                            <div class="p2-portrait-frame p2-portrait-frame--photo p2-portrait-frame--sm mb-3">
                                <img
                                    src="{{ $psikolog['image'] }}"
                                    alt="{{ $psikolog['image_alt'] }}"
                                    class="p2-portrait-cutout"
                                    loading="lazy"
                                    decoding="async">
                            </div>
                        </a>
                        <span class="p2-pill-tag p2-pill-tag--{{ $psikolog['tone'] }} align-self-start mb-2" style="font-size: 0.75rem;">{{ $psikolog['role_badge'] }}</span>
                        <h3 class="h5 fw-bold mb-1">
                            <a href="{{ $psikolog['detail_url'] }}" class="text-dark text-decoration-none">{{ $psikolog['name'] }}</a>
                        </h3>
                        <p class="small text-muted mb-2">
                            {{ $psikolog['licenses'][0] }}
                            @if (!empty($psikolog['experience']))
                                &bull; <strong class="text-dark">{{ $psikolog['experience'] }}</strong>
                            @endif
                        </p>
                        <p class="small text-muted p2-team-summary mb-3">{{ $psikolog['summary'] }}</p>
                        <a href="{{ $psikolog['detail_url'] }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2 mt-auto pt-2">
                            <span>Lihat Profil Lengkap</span>
                            <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                        </a>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA WhatsApp sebelum Mengapa P2JAPSI -->
@include('partials.cta-whatsapp', [
    'id' => 'cta-wa-mengapa',
    'surface' => 'cream',
    'tone' => 'warm',
    'title' => 'Sudah Menemukan Psikolog atau Hipnoterapis Pilihan Anda?',
    'text' => 'Hubungi admin P2JAPSI melalui WhatsApp untuk mengecek jadwal praktik psikolog pilihan Anda dan mengatur sesi konsultasi.',
    'buttonText' => 'Jadwalkan via WhatsApp',
    'waMessage' => 'Halo Admin P2JAPSI, saya ingin menanyakan jadwal praktik psikolog atau hipnoterapis untuk sesi konsultasi.',
])

<!-- Dynamic Wave Transition Cream -> Soft Blue -->
<div class="p2-wave-divider p2-wave-divider--cream-to-blue" data-wave-divider aria-hidden="true">
    <svg viewBox="0 0 1440 56" preserveAspectRatio="none">
        <path d="M0,18 C360,58 760,-6 1120,34 C1280,50 1380,32 1440,22 L1440,56 L0,56 Z"/>
    </svg>
</div>

<!-- 7. Alasan Memilih P2JAPSI -->
<section class="p2-section p2-surface-soft-blue">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Mengapa P2JAPSI</span>
                <h2 class="p2-section-title">Pendekatan Profesional yang Mengutamakan Empati</h2>
                <p class="mb-0">
                    Psikolog Bekasi P2JAPSI berusaha memberikan layanan terbaik untuk Anda. Pastikan Anda percaya dan terbuka atas masalah yang Anda alami.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($reasons as $reason)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <div class="p2-card">
                        <div class="p2-icon-box p2-icon-box--{{ $reason['tone'] }}">
                            <i data-lucide="{{ $reason['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{{ $reason['title'] }}</h3>
                        <p class="mb-0">{{ $reason['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 7. Partner Sekolah & Perusahaan -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag mb-3">Kemitraan Institusi</span>
                <h2 class="p2-section-title">Dipercaya Sekolah &amp; Perusahaan di Berbagai Sektor</h2>
                <p class="mb-4">
                    Selain melayani klien individu dan keluarga, P2JAPSI aktif bermitra dengan institusi pendidikan dan dunia usaha untuk menghadirkan asesmen psikologi, psikoedukasi, serta pengembangan sumber daya manusia yang tepat sasaran.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('layanan.pendidikan') }}" class="btn-p2-outline">
                        <span>Kerja Sama Sekolah</span>
                    </a>
                    <a href="{{ route('layanan.industri-organisasi') }}" class="btn-p2-primary">
                        <span>Layanan Perusahaan</span>
                        <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-up">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="p2-card text-center" style="background-color: var(--p2-blue-soft); border-color: transparent;">
                            <div class="p2-icon-box bg-white mx-auto" style="color: var(--p2-blue-dark);">
                                <i data-lucide="school" width="26" height="26" aria-hidden="true"></i>
                            </div>
                            <div class="p2-stat-number mb-1">8+</div>
                            <h3 class="h5 fw-bold mb-2">Partner Sekolah</h3>
                            <p class="small mb-0">Kolaborasi psikotes kesiapan masuk SD, pemetaan minat bakat siswa, hingga konsultasi pendidikan.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card text-center" style="background-color: var(--p2-green-soft); border-color: transparent;">
                            <div class="p2-icon-box bg-white mx-auto" style="color: var(--p2-green-dark);">
                                <i data-lucide="building-2" width="26" height="26" aria-hidden="true"></i>
                            </div>
                            <div class="p2-stat-number mb-1">30+</div>
                            <h3 class="h5 fw-bold mb-2">Partner Perusahaan</h3>
                            <p class="small mb-0">Mendukung rekrutmen, psikotes karyawan, asesmen center, head hunter, dan psikoedukasi SDM.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Ajakan Mengenal Layanan P2JAPSI Lebih Lanjut -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Langkah Awal Pendampingan</span>
                <h2 class="p2-section-title">Temukan Layanan yang Tepat Sesuai Kondisi Anda</h2>
                <p class="mb-0">
                    Pastikan Anda percaya dan terbuka atas masalah yang Anda alami. Psikolog Bekasi P2Japsi #melayani dengan hati dan empati.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 reveal-up">
                <div class="p2-card d-flex flex-column">
                    <span class="p2-pill-tag mb-3 align-self-start">Psikolog Anak</span>
                    <h3 class="h5 fw-bold mb-2">Pendampingan Tumbuh Kembang Anak</h3>
                    <p class="mb-4 flex-grow-1">Bantu anak mengenali emosi, membangun kepercayaan diri, menangani kesulitan belajar maupun ABK, serta pendampingan pola asuh orang tua.</p>
                    <a href="{{ route('layanan.psikolog-anak') }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <span>Jelajahi Psikolog Anak</span>
                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 reveal-up">
                <div class="p2-card d-flex flex-column">
                    <span class="p2-pill-tag p2-pill-tag--green mb-3 align-self-start">Psikolog Remaja dan Dewasa</span>
                    <h3 class="h5 fw-bold mb-2">Keseimbangan Emosi &amp; Kesehatan Mental</h3>
                    <p class="mb-4 flex-grow-1">Ruang konseling profesional bagi remaja dan individu dewasa untuk mengurai stres, kecemasan, trauma, pencarian jati diri, hingga pengembangan karier.</p>
                    <a href="{{ route('layanan.remaja-dewasa') }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <span>Jelajahi Remaja &amp; Dewasa</span>
                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 reveal-up">
                <div class="p2-card d-flex flex-column">
                    <span class="p2-pill-tag p2-pill-tag--orange mb-3 align-self-start">Psikolog Pasangan/Keluarga</span>
                    <h3 class="h5 fw-bold mb-2">Harmoni Relasi &amp; Rumah Tangga</h3>
                    <p class="mb-4 flex-grow-1">Pendampingan netral untuk pasangan pranikah, suami-istri, dan keluarga dalam memperbaiki komunikasi positif serta menyelesaikan konflik relasi.</p>
                    <a href="{{ route('layanan.pasangan-keluarga') }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <span>Jelajahi Pasangan/Keluarga</span>
                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8b. Artikel & Edukasi Psikologi Terbaru -->
<section class="p2-section p2-surface-white" id="artikel-terbaru">
    <div class="container">
        <div class="row justify-content-between align-items-end g-3 mb-5 reveal-up">
            <div class="col-lg-7">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Edukasi Kesehatan Mental</span>
                <h2 class="p2-section-title mb-2">Artikel &amp; Wawasan Psikologi Terbaru</h2>
                <p class="mb-0">
                    Baca panduan tepercaya seputar pengasuhan emosi anak, kesehatan mental remaja dan dewasa, kepercayaan diri, hingga kesiapan karier.
                </p>
            </div>
            <div class="col-lg-auto">
                <a href="{{ route('artikel.index') }}" class="btn-p2-outline">
                    <span>Semua Artikel Edukasi</span>
                    <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($homeArticles as $article)
                <div class="col-md-6 col-lg-4 reveal-up">
                    <article class="p2-media-card">
                        <div class="p2-media-thumb">
                            <img src="{{ $article['image'] }}" alt="{{ $article['image_alt'] }}" loading="lazy" decoding="async">
                        </div>
                        <div class="p2-media-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="p2-pill-tag p2-pill-tag--{{ $article['tone'] }}" style="font-size: 0.75rem;">{{ $article['category'] }}</span>
                                <span class="small text-muted">{{ $article['date'] }}</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="{{ route('artikel.' . $article['slug']) }}" class="text-dark text-decoration-none">{{ $article['title'] }}</a>
                            </h3>
                            <p class="small mb-4 flex-grow-1">{{ $article['summary'] }}</p>
                            <a href="{{ route('artikel.' . $article['slug']) }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                                <span>Baca Selengkapnya</span>
                                <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 8c. Pertanyaan Umum & Area Layanan Bekasi (FAQ) -->
<section class="p2-section p2-surface-soft-blue" id="faq-p2japsi">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal-up">
                <div class="text-center mb-5">
                    <span class="p2-pill-tag mb-3">Pertanyaan Umum (FAQ)</span>
                    <h2 class="p2-section-title mb-2">Informasi Layanan Psikolog &amp; Hipnoterapi di Bekasi</h2>
                    <p class="mb-0">
                        Temukan jawaban cepat seputar lokasi praktik di Harapan Indah, pilihan layanan psikotes, jadwal, serta cara pendaftaran konsultasi di P2JAPSI.
                    </p>
                </div>

                <div class="accordion p2-accordion" id="faqBerandaP2japsi">
                    @foreach ($homeFaqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqBeranda{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqBeranda{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqBeranda{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqBerandaP2japsi">
                                <div class="accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. CTA Penutup -->
@include('partials.cta-banner', [
    'title' => 'Setiap Langkah Menuju Lebih Baik Dimulai dari Kepedulian terhadap Diri Sendiri',
    'text' => 'Tim P2JAPSI di Harapan Indah, Bekasi siap mendampingi Anda dengan profesionalisme dan empati. Mulai konsultasi Anda hari ini.',
    'primaryText' => 'Daftar Konsultasi Sekarang',
    'primaryUrl' => route('pendaftaran'),
])
@endsection
