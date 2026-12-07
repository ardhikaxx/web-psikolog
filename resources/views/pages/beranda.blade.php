@extends('layouts.app')

@section('title', 'P2JAPSI – Layanan Jasa Psikologi | Konsultan Psikologi Bekasi')
@section('meta_description', 'P2JAPSI adalah konsultan dan biro layanan jasa psikologi di Harapan Indah, Bekasi. Layanan konsultasi anak, remaja, dewasa, pasangan, psikologi pendidikan, industri & organisasi, hipnoterapi, psikotes, dan pengembangan diri.')

@section('content')
@php
    $stats = [
        [
            'number' => 5,
            'suffix' => '+',
            'label' => 'Partner Sekolah',
            'icon' => 'school',
            'tone' => 'blue',
        ],
        [
            'number' => 20,
            'suffix' => '+',
            'label' => 'Partner Perusahaan',
            'icon' => 'building-2',
            'tone' => 'green',
        ],
        [
            'number' => 1079,
            'suffix' => '+',
            'label' => 'Klien yang Ditangani',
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
            'url' => route('layanan.dewasa-pasangan'),
        ],
        [
            'title' => 'Pengembangan Diri',
            'desc' => 'Kelas pengembangan diri untuk individu, kalangan psikologi, dan komunitas, termasuk pelatihan Mahir Alat Tes Psikologi.',
            'icon' => 'trending-up',
            'tone' => 'green',
            'url' => route('layanan.index'),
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
@endphp

<!-- 1. Hero Section -->
<section class="p2-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag mb-3">
                    <i data-lucide="map-pin" width="15" height="15" aria-hidden="true"></i>
                    <span>Konsultan &amp; Biro Layanan Jasa Psikologi Bekasi</span>
                </span>
                <h1 class="p2-hero-title">
                    Temukan Ketenangan, Pahami Diri, dan Tumbuh Menjadi Lebih Baik
                </h1>
                <p class="p2-lead mb-4">
                    P2JAPSI hadir di kawasan Harapan Indah, Bekasi sebagai ruang konsultasi psikologi yang hangat dan terpercaya. Bersama psikolog dan hipnoterapis terbaik, kami mendampingi anak, remaja, dewasa, pasangan, sekolah, dan perusahaan — melayani dengan hati dan empati.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Konsultasikan Sekarang</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('layanan.index') }}" class="btn-p2-outline">
                        <span>Kenali Layanan Kami</span>
                        <i data-lucide="compass" width="18" height="18" aria-hidden="true"></i>
                    </a>
                </div>
                <p class="small text-muted mt-4 mb-0">
                    <strong class="text-dark">Jadwal Layanan:</strong> Senin–Jumat 08.00–21.00 WIB &middot; Minggu dengan perjanjian
                </p>
            </div>

            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-media">
                    <div class="p2-hero-photo-frame">
                        <img
                            src="{{ asset('assets/images/hero-konsultasi.webp') }}"
                            alt="Suasana konsultasi psikologi yang hangat dan nyaman bersama psikolog di ruang konseling"
                            width="1200"
                            height="900">
                    </div>
                    <div class="p2-hero-badge-card">
                        <div class="p2-stat-icon" style="background-color: var(--p2-green-soft); color: var(--p2-green-dark);">
                            <i data-lucide="heart-handshake" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div class="font-display fw-bold small text-dark">P2Japsi #melayani dengan hati dan empati</div>
                            <div class="text-muted" style="font-size: 0.78rem;">Layanan Psikologi Terbaik dengan Psikolog &amp; Hipnoterapis Terbaik</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Statistik Pencapaian -->
        <div class="p2-stats-bar mt-5 reveal-up" aria-label="Statistik Pencapaian P2JAPSI">
            <div class="row g-3 divide-stats">
                @foreach ($stats as $stat)
                    <div class="col-md-4">
                        <div class="p2-stat-item">
                            <div class="p2-stat-icon p2-icon-box--{{ $stat['tone'] }}">
                                <i data-lucide="{{ $stat['icon'] }}" width="26" height="26" aria-hidden="true"></i>
                            </div>
                            <div>
                                <div class="p2-stat-number">
                                    <span data-counter="{{ $stat['number'] }}" data-suffix="{{ $stat['suffix'] }}">0{{ $stat['suffix'] }}</span>
                                </div>
                                <div class="p2-stat-label">{{ $stat['label'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- 3. Mengenal Lebih Dekat P2JAPSI -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Profil Perusahaan</span>
                <h2 class="p2-section-title">Mengenal Lebih Dekat P2JAPSI</h2>
                <p class="mb-3">
                    <strong>P2JAPSI – Layanan Jasa Psikologi</strong> adalah konsultan dan biro layanan jasa psikologi yang berlokasi di kawasan Harapan Indah, Kota Bekasi. Kami hadir untuk menjawab kebutuhan pendampingan psikologis masyarakat secara komprehensif, humanis, dan terstruktur.
                </p>
                <p class="mb-4">
                    P2JAPSI menyediakan layanan konsultasi psikologi anak dan remaja, psikolog dewasa dan pasangan, psikologi pendidikan, psikologi industri dan organisasi, hipnoterapi, psikoterapi, psikotes, serta berbagai kelas pengembangan diri bagi individu, kalangan psikologi, dan komunitas.
                </p>

                <div class="p-4 rounded-4" style="background-color: var(--p2-cream); border: 1px solid var(--p2-border);">
                    <div class="d-flex align-items-start gap-3">
                        <div class="p2-icon-box p2-icon-box--orange mb-0 flex-shrink-0">
                            <i data-lucide="target" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-2">Visi P2JAPSI</h3>
                            <p class="mb-0 text-dark">
                                &ldquo;Menjadikan P2Japsi sebagai perusahaan di bidang jasa psikologi yang mengutamakan profesionalisme dan continuous improvement.&rdquo;
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 reveal-up">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p2-card" style="background-color: var(--p2-blue-soft); border-color: transparent;">
                            <div class="p2-icon-box bg-white text-primary">
                                <i data-lucide="user-check" width="24" height="24" aria-hidden="true"></i>
                            </div>
                            <h3 class="h5 fw-bold">Untuk Individu &amp; Keluarga</h3>
                            <p class="mb-0 small">Pendampingan anak, remaja, dewasa, pasangan, serta layanan psikoterapi dan hipnoterapi yang aman dan rahasia.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card" style="background-color: var(--p2-green-soft); border-color: transparent;">
                            <div class="p2-icon-box bg-white" style="color: var(--p2-green-dark);">
                                <i data-lucide="book-open-check" width="24" height="24" aria-hidden="true"></i>
                            </div>
                            <h3 class="h5 fw-bold">Untuk Sekolah &amp; Pendidikan</h3>
                            <p class="mb-0 small">Psikotes kesiapan masuk SD, tes IQ, asesmen minat bakat, dan program kerja sama pendampingan sekolah.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card" style="background-color: var(--p2-orange-soft); border-color: transparent;">
                            <div class="p2-icon-box bg-white" style="color: var(--p2-orange-dark);">
                                <i data-lucide="building" width="24" height="24" aria-hidden="true"></i>
                            </div>
                            <h3 class="h5 fw-bold">Untuk Perusahaan &amp; HRD</h3>
                            <p class="mb-0 small">Psikotes karyawan, asesmen center, layanan head hunter, dan psikoedukasi bagi organisasi dan instansi.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card" style="background-color: var(--p2-cream); border-color: var(--p2-border);">
                            <div class="p2-icon-box bg-white" style="color: var(--p2-blue-dark);">
                                <i data-lucide="award" width="24" height="24" aria-hidden="true"></i>
                            </div>
                            <h3 class="h5 fw-bold">Kelas Pengembangan Diri</h3>
                            <p class="mb-0 small">Program pengembangan diri bagi individu, komunitas, serta kelas Mahir Alat Tes Psikologi bagi kalangan psikologi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Layanan Unggulan -->
<section class="p2-section p2-surface-cream">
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

<!-- 5. Section Khusus Founder -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="p2-card p-4 p-lg-5 reveal-up" style="background: linear-gradient(135deg, #FFFFFF 0%, #F6FAFD 100%);">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-md-5 col-lg-4">
                    {{-- Placeholder foto resmi Founder: ganti blok div ini dengan <img> foto resmi saat tersedia --}}
                    <div class="p2-portrait-frame p2-placeholder-dashed" role="img" aria-label="Placeholder foto profesional Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog">
                        <div class="p2-portrait-initials">SR</div>
                        <div class="font-display fw-bold text-dark mb-1">Foto Resmi Founder</div>
                        <p class="small mb-2 px-2">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</p>
                        <span class="p2-pill-tag" style="font-size: 0.75rem;">Slot Foto Profesional Siap Diperbarui</span>
                    </div>
                </div>
                <div class="col-md-7 col-lg-8">
                    <span class="p2-pill-tag p2-pill-tag--orange mb-3">Founder P2JAPSI</span>
                    <h2 class="p2-section-title mb-2">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</h2>
                    <p class="fw-semibold mb-3" style="color: var(--p2-blue-dark);">
                        Founder P2JAPSI – Layanan Jasa Psikologi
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

<!-- 6. Alasan Memilih P2JAPSI -->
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
                            <div class="p2-stat-number mb-1">5+</div>
                            <h3 class="h5 fw-bold mb-2">Partner Sekolah</h3>
                            <p class="small mb-0">Kolaborasi psikotes kesiapan masuk SD, pemetaan minat bakat siswa, hingga konsultasi pendidikan.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p2-card text-center" style="background-color: var(--p2-green-soft); border-color: transparent;">
                            <div class="p2-icon-box bg-white mx-auto" style="color: var(--p2-green-dark);">
                                <i data-lucide="building-2" width="26" height="26" aria-hidden="true"></i>
                            </div>
                            <div class="p2-stat-number mb-1">20+</div>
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
                    <span class="p2-pill-tag mb-3 align-self-start">Anak, Remaja &amp; Keluarga</span>
                    <h3 class="h5 fw-bold mb-2">Pendampingan Tumbuh Kembang</h3>
                    <p class="mb-4 flex-grow-1">Bantu anak dan remaja mengenali emosi, membangun kepercayaan diri, dan mengatasi tantangan belajar maupun sosial bersama psikolog.</p>
                    <a href="{{ route('layanan.anak-remaja') }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <span>Jelajahi Layanan Anak &amp; Remaja</span>
                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 reveal-up">
                <div class="p2-card d-flex flex-column">
                    <span class="p2-pill-tag p2-pill-tag--orange mb-3 align-self-start">Dewasa &amp; Pasangan</span>
                    <h3 class="h5 fw-bold mb-2">Keseimbangan Diri &amp; Relasi</h3>
                    <p class="mb-4 flex-grow-1">Ruang konseling profesional bagi individu dewasa dan pasangan untuk mengurai stres, memperkuat komunikasi, dan menjaga kesehatan mental.</p>
                    <a href="{{ route('layanan.dewasa-pasangan') }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <span>Jelajahi Layanan Dewasa &amp; Pasangan</span>
                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 reveal-up">
                <div class="p2-card d-flex flex-column">
                    <span class="p2-pill-tag p2-pill-tag--green mb-3 align-self-start">Edukasi &amp; Pendaftaran</span>
                    <h3 class="h5 fw-bold mb-2">Jadwalkan Sesi dengan Mudah</h3>
                    <p class="mb-4 flex-grow-1">Pelajari alur pendaftaran konsultasi, cek jam layanan kami di Harapan Indah Bekasi, atau baca artikel edukasi psikologi terlebih dahulu.</p>
                    <a href="{{ route('pendaftaran') }}" class="font-display fw-bold text-decoration-none d-inline-flex align-items-center gap-2">
                        <span>Lihat Informasi &amp; Pendaftaran</span>
                        <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                    </a>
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
