@extends('layouts.app')

@section('title', 'Layanan Psikologi Lengkap | P2JAPSI Bekasi')
@section('meta_description', 'Daftar lengkap layanan P2JAPSI: Psikolog Anak, Psikolog Remaja dan Dewasa, Psikolog Pasangan/Keluarga, Psikologi Pendidikan, Industri & Organisasi, Hipnoterapi, Psikotes, Evaforia Academy, dan Holiday Camp.')
@section('meta_keywords', 'layanan psikologi bekasi, psikolog anak bekasi, psikolog remaja dewasa bekasi, konseling keluarga bekasi, psikotes bekasi, hipnoterapi bekasi, evaforia academy, holiday camp bekasi')
@section('og_image_alt', 'Daftar Layanan Psikologi Terpadu P2JAPSI Harapan Indah, Bekasi')

@php
    $serviceListSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Layanan Psikologi Lengkap P2JAPSI Bekasi',
        'url' => url()->current(),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Psikolog Anak', 'url' => route('layanan.psikolog-anak')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Psikolog Remaja dan Dewasa', 'url' => route('layanan.remaja-dewasa')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Psikolog Pasangan/Keluarga', 'url' => route('layanan.pasangan-keluarga')],
                ['@type' => 'ListItem', 'position' => 4, 'name' => 'Psikologi Pendidikan', 'url' => route('layanan.pendidikan')],
                ['@type' => 'ListItem', 'position' => 5, 'name' => 'Psikologi Industri & Organisasi', 'url' => route('layanan.industri-organisasi')],
                ['@type' => 'ListItem', 'position' => 6, 'name' => 'Program Pengembangan Diri (Evaforia Academy)', 'url' => route('layanan.pengembangan-diri')],
                ['@type' => 'ListItem', 'position' => 7, 'name' => 'Holiday Camp (Usia 4–15 Tahun)', 'url' => route('layanan.holiday-camp')],
            ],
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">{!! json_encode($serviceListSchema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $otherServices = [
        [
            'title' => 'Konsultasi Psikologi Individu',
            'desc' => 'Sesi tatap muka maupun konsultasi terjadwal untuk anak, remaja, dan dewasa sesuai tantangan pribadi yang dialami.',
            'icon' => 'user',
            'tone' => 'blue',
        ],
        [
            'title' => 'Konsultasi Psikologi Pasangan',
            'desc' => 'Ruang diskusi netral bagi pasangan untuk memperbaiki komunikasi, menumbuhkan saling pengertian, dan mengurai konflik.',
            'icon' => 'heart-handshake',
            'tone' => 'orange',
        ],
        [
            'title' => 'Hipnoterapi',
            'desc' => 'Pendampingan berbasis relaksasi terfokus untuk membantu mengelola beban emosional dan membangun kebiasaan positif.',
            'icon' => 'sparkles',
            'tone' => 'green',
        ],
        [
            'title' => 'Psikoterapi',
            'desc' => 'Intervensi psikologis profesional yang disesuaikan dengan kondisi dan kebutuhan pemulihan kesehatan mental klien.',
            'icon' => 'heart-pulse',
            'tone' => 'blue',
        ],
        [
            'title' => 'Psikotes Lengkap',
            'desc' => 'Pemeriksaan Inteligensi/IQ, Kesiapan Masuk SD, Minat dan Bakat, Kepribadian, hingga psikotes seleksi karyawan.',
            'icon' => 'clipboard-check',
            'tone' => 'orange',
        ],
        [
            'title' => 'Pengembangan Diri &amp; Evaforia Academy',
            'desc' => 'Kelas keterampilan sosial, kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, art therapy, hingga pelatihan Mahir Alat Tes Psikologi.',
            'icon' => 'graduation-cap',
            'tone' => 'green',
        ],
        [
            'title' => 'Asesmen Center &amp; Head Hunter',
            'desc' => 'Pemetaan kompetensi, evaluasi potensi kandidat, dan rekrutmen strategis untuk kebutuhan perusahaan dan instansi.',
            'icon' => 'briefcase',
            'tone' => 'blue',
        ],
        [
            'title' => 'Psikoedukasi',
            'desc' => 'Program edukasi kesehatan mental, parenting, dan pengembangan SDM untuk sekolah, komunitas, maupun dunia kerja.',
            'icon' => 'megaphone',
            'tone' => 'orange',
        ],
    ];
@endphp

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi'],
            ],
        ])
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal-up">
                <span class="p2-pill-tag mb-3">Layanan Terpadu P2JAPSI</span>
                <h1 class="p2-page-title">Solusi Layanan Psikologi untuk Individu, Keluarga, Sekolah, dan Perusahaan</h1>
                <p class="p2-lead mb-0">
                    P2JAPSI menghadirkan layanan psikologi yang menyeluruh di kawasan Harapan Indah, Bekasi. Setiap layanan dirancang agar Anda mendapatkan pendampingan yang hangat, objektif, dan berorientasi pada solusi.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end reveal-up">
                <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                    <span>Jadwalkan Konsultasi</span>
                    <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Tujuh Pilar Layanan Utama (Varied Split Editorial Layout) -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Tujuh Bidang Layanan Utama</span>
                <h2 class="p2-section-title">Pilih Kategori Layanan Sesuai Kebutuhan Anda</h2>
                <p class="mb-0">Pelajari ruang lingkup, manfaat, serta alur konsultasi pada masing-masing bidang layanan P2JAPSI.</p>
            </div>
        </div>

        <div class="d-flex flex-column gap-5">
            <!-- 1. Psikolog Anak -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: #F8FBFE;">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/layanan-anak-remaja.webp') }}" alt="Sesi konsultasi Psikolog Anak bersama orang tua" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag mb-3">Bidang 01 &middot; Tumbuh Kembang Anak</span>
                        <h3 class="h2 fw-bold mb-3">Psikolog Anak</h3>
                        <p class="mb-3">
                            Mendampingi anak menghadapi dinamika emosi, perilaku, kesulitan belajar, kebutuhan khusus (ABK), serta membantu orang tua menata pola asuh (parenting) sesuai tahapan perkembangan anak.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Konsultasi Psikologi Anak &middot; Tumbuh Kembang &middot; Anak Berkebutuhan Khusus &middot; Asesmen &amp; Psikotes &middot; Pendampingan Orang Tua
                        </p>
                        <a href="{{ route('layanan.psikolog-anak') }}" class="btn-p2-primary">
                            <span>Pelajari Psikolog Anak</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- 2. Psikolog Remaja dan Dewasa -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: #F6FBF2;">
                <div class="row align-items-center g-4 g-lg-5 flex-lg-row-reverse">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/hero-konsultasi.webp') }}" alt="Konsultasi Psikolog Remaja dan Dewasa di P2JAPSI" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag p2-pill-tag--green mb-3">Bidang 02 &middot; Individu Remaja &amp; Dewasa</span>
                        <h3 class="h2 fw-bold mb-3">Psikolog Remaja dan Dewasa</h3>
                        <p class="mb-3">
                            Ruang konseling aman bagi remaja dan individu dewasa untuk mengelola stres, kecemasan, depresi, trauma, tekanan akademik maupun kerja, pencarian jati diri, hingga pengembangan karier.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Konsultasi Remaja &middot; Konsultasi Individu Dewasa &middot; Psikoterapi (CBT, ACT) &middot; Pengelolaan Stres &amp; Emosi
                        </p>
                        <a href="{{ route('layanan.remaja-dewasa') }}" class="btn-p2-green">
                            <span>Pelajari Remaja &amp; Dewasa</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- 3. Psikolog Pasangan/Keluarga -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: var(--p2-cream);">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/layanan-dewasa-pasangan.webp') }}" alt="Konsultasi Psikolog Pasangan dan Keluarga di P2JAPSI" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag p2-pill-tag--orange mb-3">Bidang 03 &middot; Relasi &amp; Keharmonisan</span>
                        <h3 class="h2 fw-bold mb-3">Psikolog Pasangan/Keluarga</h3>
                        <p class="mb-3">
                            Ruang dialog yang netral dan penuh empati bagi pasangan pranikah, suami-istri, dan keluarga untuk memperbaiki komunikasi positif, mengurai konflik rumah tangga, dan menyelaraskan pola asuh.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Konseling Pranikah &middot; Couple Counseling &middot; Konsultasi Pernikahan/Rumah Tangga &middot; Terapi Keluarga
                        </p>
                        <a href="{{ route('layanan.pasangan-keluarga') }}" class="btn-p2-warm">
                            <span>Pelajari Pasangan/Keluarga</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- 4. Psikologi Pendidikan -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: #F6FBF2;">
                <div class="row align-items-center g-4 g-lg-5 flex-lg-row-reverse">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/layanan-pendidikan.webp') }}" alt="Layanan asesmen dan konsultasi psikologi pendidikan" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag p2-pill-tag--green mb-3">Bidang 04 &middot; Akademik &amp; Sekolah</span>
                        <h3 class="h2 fw-bold mb-3">Psikologi Pendidikan</h3>
                        <p class="mb-3">
                            Mendukung orang tua, siswa, mahasiswa, guru, dan institusi sekolah dalam memetakan potensi belajar, kesiapan masuk SD, inteligensi/IQ, minat bakat, dan program pendampingan pendidikan.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Psikotes Kesiapan Masuk SD &middot; Tes IQ &middot; Minat &amp; Bakat &middot; Konsultasi Pendidikan &middot; Kerja Sama Sekolah
                        </p>
                        <a href="{{ route('layanan.pendidikan') }}" class="btn-p2-green">
                            <span>Pelajari Psikologi Pendidikan</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- 5. Psikologi Industri & Organisasi -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: #F8FBFE;">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/layanan-industri-organisasi.webp') }}" alt="Konsultasi psikologi industri dan organisasi bersama tim perusahaan" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag mb-3">Bidang 05 &middot; Korporasi &amp; SDM</span>
                        <h3 class="h2 fw-bold mb-3">Psikologi Industri &amp; Organisasi</h3>
                        <p class="mb-3">
                            Mitra strategis bagi perusahaan, HRD, instansi, dan pelaku usaha untuk memperkuat kualitas talenta melalui rekrutmen berbasis asesmen, pemetaan potensi karyawan, dan psikoedukasi kerja.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Psikotes Karyawan &middot; Asesmen Center &middot; Head Hunter &middot; Asesmen Kompetensi &middot; Psikoedukasi Kerja
                        </p>
                        <a href="{{ route('layanan.industri-organisasi') }}" class="btn-p2-primary">
                            <span>Pelajari Industri &amp; Organisasi</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- 6. Program Pengembangan Diri (Evaforia Academy) -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: #F6FBF2;">
                <div class="row align-items-center g-4 g-lg-5 flex-lg-row-reverse">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/layanan-pengembangan-diri.webp') }}" alt="Program Pengembangan Diri Evaforia Academy untuk anak, remaja, dan dewasa" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag p2-pill-tag--green mb-3">Bidang 06 &middot; Evaforia Academy</span>
                        <h3 class="h2 fw-bold mb-3">Program Pengembangan Diri (Anak, Remaja, Dewasa)</h3>
                        <p class="mb-3">
                            <strong>Evaforia Academy</strong> menghadirkan kelas pengembangan diri yang interaktif dan aplikatif untuk membantu anak, remaja, maupun dewasa membangun rasa percaya diri, ketenangan emosi, dan kemampuan komunikasi yang kuat.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Kelas Keterampilan Sosial &middot; Kelas Kepercayaan Diri &middot; Kelas Kontrol Kecemasan &middot; Kelas Public Speaking &middot; Kelas Kelola Amarah &middot; Art Therapy &middot; dan lainnya
                        </p>
                        <a href="{{ route('layanan.pengembangan-diri') }}" class="btn-p2-green">
                            <span>Pelajari Evaforia Academy</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- 7. Holiday Camp (Anak Usia 4–15 Tahun) -->
            <article class="p2-card p-4 p-lg-5 reveal-up" style="background: #FFF9F2;">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="p2-media-thumb rounded-4">
                            <img src="{{ asset('assets/images/layanan-holiday-camp.webp') }}" alt="Kegiatan Holiday Camp P2JAPSI yang ceria untuk anak usia 4 hingga 15 tahun" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="p2-pill-tag p2-pill-tag--orange mb-3">Bidang 07 &middot; Usia 4–15 Tahun</span>
                        <h3 class="h2 fw-bold mb-3">Holiday Camp</h3>
                        <p class="mb-3">
                            Kegiatan liburan sekolah yang seru, kreatif, dan edukatif untuk anak mulai usia <strong>4–15 tahun</strong>. Dirancang bersama tim psikologi P2JAPSI untuk melatih kemandirian, keterampilan sosial, pengelolaan emosi, dan kepercayaan diri melalui aktivitas bermain yang bermakna.
                        </p>
                        <p class="small text-muted mb-4">
                            Mencakup: Permainan Kolaboratif &middot; Art &amp; Craft &middot; Latihan Kepercayaan Diri &middot; Regulasi Emosi &middot; Eksperimen Seru &middot; Kelompok Usia 4–6, 7–11, &amp; 12–15 Tahun
                        </p>
                        <a href="{{ route('layanan.holiday-camp') }}" class="btn-p2-warm">
                            <span>Pelajari Holiday Camp</span>
                            <i data-lucide="arrow-right" width="17" height="17" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Ringkasan Seluruh Daftar Layanan Resmi -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Daftar Lengkap Layanan</span>
                <h2 class="p2-section-title">Ragam Program &amp; Jasa Psikologi P2JAPSI</h2>
                <p class="mb-0">Seluruh layanan di bawah ini dapat dikonsultasikan langsung bersama admin kami untuk penjadwalan individu maupun institusi.</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($otherServices as $item)
                <div class="col-md-6 col-lg-3 reveal-up">
                    <div class="p2-card p-4">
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
</section>

@include('partials.cta-banner', [
    'title' => 'Belum Yakin Layanan Mana yang Paling Sesuai?',
    'text' => 'Ceritakan kebutuhan Anda secara singkat kepada admin P2JAPSI. Kami siap membantu merekomendasikan layanan yang paling tepat.',
])
@endsection
