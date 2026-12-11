@extends('layouts.app')

@section('title', 'Informasi & Pendaftaran Konsultasi | P2JAPSI Bekasi')
@section('meta_description', 'Info pendaftaran, jadwal, dan biaya psikolog Bekasi, biaya konsultasi psikolog, psikotes, serta biaya hipnoterapi Bekasi di P2JAPSI Harapan Indah. Daftar mudah via WhatsApp.')
@section('meta_keywords', 'biaya psikolog bekasi, biaya konsultasi psikolog di bekasi, harga psikolog di bekasi, biaya hipnoterapi bekasi, info psikolog terdekat, konsul psikolog terdekat')
@section('og_image_alt', 'Informasi Pendaftaran Konsultasi Psikolog dan Hipnoterapi P2JAPSI Bekasi')

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebPage',
    'name' => 'Informasi & Pendaftaran Konsultasi P2JAPSI Bekasi',
    'url' => url()->current(),
    'about' => [
        '@id' => url('/') . '#organization',
    ],
    'potentialAction' => [
        '@type' => 'ReserveAction',
        'target' => [
            '@type' => 'EntryPoint',
            'urlTemplate' => 'https://wa.me/6281901122321',
        ],
        'result' => [
            '@type' => 'Reservation',
            'name' => 'Janji Temu Konsultasi Psikologi P2JAPSI',
        ],
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
@php
    $steps = [
        [
            'num' => '1',
            'title' => 'Pilih Layanan',
            'desc' => 'Tentukan kategori layanan yang paling sesuai dengan kebutuhan Anda, anak, pasangan, sekolah, atau perusahaan.',
        ],
        [
            'num' => '2',
            'title' => 'Hubungi Admin P2JAPSI',
            'desc' => 'Kirimkan ringkasan pendaftaran melalui formulir di bawah ini atau langsung melalui WhatsApp resmi 081901122321.',
        ],
        [
            'num' => '3',
            'title' => 'Sampaikan Kebutuhan',
            'desc' => 'Ceritakan kebutuhan konsultasi secara umum agar admin dapat mengarahkan jenis sesi yang tepat.',
        ],
        [
            'num' => '4',
            'title' => 'Informasi Jadwal',
            'desc' => 'Admin P2JAPSI akan menginformasikan ketersediaan jadwal sesi serta ketentuan administrasi layanan.',
        ],
        [
            'num' => '5',
            'title' => 'Konfirmasi Janji Temu',
            'desc' => 'Setelah jadwal disepakati, Anda menerima konfirmasi janji temu untuk hadir sesuai waktu yang ditentukan.',
        ],
    ];

    $serviceChoices = [
        'Psikolog Anak',
        'Psikolog Remaja dan Dewasa',
        'Psikolog Pasangan/Keluarga',
        'Psikologi Pendidikan & Psikotes (IQ / Kesiapan SD / Minat Bakat)',
        'Hipnoterapi',
        'Psikoterapi',
        'Program Pengembangan Diri – Evaforia Academy (Anak, Remaja, Dewasa)',
        'Holiday Camp (Kegiatan Liburan Anak Usia 4–15 Tahun)',
        'Kelas Mahir Alat Tes Psikologi',
        'Psikologi Industri & Organisasi (Perusahaan / HRD)',
    ];

    $registrationFaqs = [
        [
            'q' => 'Bagaimana cara mengetahui biaya konsultasi psikolog, psikotes, dan hipnoterapi di P2JAPSI Bekasi?',
            'a' => 'Informasi rincian biaya konsultasi psikolog Bekasi, psikotes (IQ, kesiapan masuk SD, minat bakat), maupun biaya hipnoterapi di P2JAPSI disesuaikan dengan jenis layanan dan kebutuhan sesi. Admin kami akan menginformasikan ketentuan administrasi secara jelas dan transparan melalui WhatsApp 081901122321 sebelum konfirmasi janji temu.',
        ],
        [
            'q' => 'Apakah perlu membuat janji temu terlebih dahulu sebelum datang ke P2JAPSI?',
            'a' => 'Ya, penjadwalan konsultasi dan psikotes dilakukan melalui konfirmasi terlebih dahulu agar psikolog atau hipnoterapis dapat menyiapkan waktu sesi yang nyaman dan privat untuk Anda. Layanan reguler buka Senin – Sabtu pukul 08.00 – 19.00 WIB, serta Minggu dengan perjanjian.',
        ],
        [
            'q' => 'Apakah kerahasiaan data dan keluhan saat mendaftar dijamin aman?',
            'a' => 'Tentu. Formulir persiapan pendaftaran di halaman ini hanya menyusun pesan ke WhatsApp resmi P2JAPSI tanpa menyimpan data pribadi di situs web, dan seluruh isi sesi konsultasi dilindungi kode etik profesi psikologi.',
        ],
        [
            'q' => 'Apakah P2JAPSI melayani pendaftaran kolektif untuk sekolah dan perusahaan?',
            'a' => 'Ya. Sekolah maupun tim HRD perusahaan dapat mendaftarkan layanan psikotes massal, asesmen center, head hunter, atau program psikoedukasi dengan menghubungi admin P2JAPSI melalui formulir ini maupun WhatsApp 081901122321.',
        ],
    ];
@endphp

@include('partials.faq-schema', ['faqs' => $registrationFaqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Informasi & Pendaftaran'],
            ],
        ])
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal-up">
                <span class="p2-pill-tag mb-3">Pusat Informasi &amp; Penjadwalan</span>
                <h1 class="p2-page-title">Informasi &amp; Pendaftaran Konsultasi P2JAPSI</h1>
                <p class="p2-lead mb-0">
                    Memulai langkah pendampingan psikologis kini lebih mudah. Pelajari pilihan layanan, alur pendaftaran, dan jam pelayanan kami di kawasan Harapan Indah, Bekasi.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end reveal-up">
                <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer" class="btn-p2-primary">
                    <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                    <span>Chat WhatsApp 081901122321</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Alur Pendaftaran Visual (5 Tahap) -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Alur Pendaftaran</span>
                <h2 class="p2-section-title">Lima Langkah Mudah Menjadwalkan Sesi Anda</h2>
                <p class="mb-0">Seluruh proses konfirmasi janji temu ditangani secara personal dan ramah oleh admin P2JAPSI.</p>
            </div>
        </div>

        <div class="row g-3 row-cols-1 row-cols-md-3 row-cols-lg-5">
            @foreach ($steps as $step)
                <div class="col reveal-up">
                    <div class="p2-card p-4 text-center h-100">
                        <div class="p2-step-badge mx-auto mb-3">{{ $step['num'] }}</div>
                        <h3 class="h6 fw-bold mb-2">{{ $step['title'] }}</h3>
                        <p class="small mb-0">{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Form Pendaftaran Frontend + Info Jadwal & Alamat -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-7 reveal-up">
                <div class="p2-card p-4 p-lg-5 h-auto">
                    <span class="p2-pill-tag p2-pill-tag--orange mb-3">Formulir Persiapan Pendaftaran</span>
                    <h2 class="h3 fw-bold mb-2">Siapkan Pesan Pendaftaran WhatsApp</h2>
                    <p class="mb-4">
                        Isi formulir berikut untuk menyusun pesan pendaftaran secara otomatis. Saat Anda menekan tombol kirim, pesan akan diarahkan ke WhatsApp resmi P2JAPSI (<strong>081901122321</strong>) tanpa menyimpan data pribadi di situs web ini.
                    </p>

                    <form id="p2RegistrationForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="regNama" class="p2-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control p2-form-control" id="regNama" placeholder="Contoh: Rina Wijaya" required>
                            </div>
                            <div class="col-md-6">
                                <label for="regWhatsapp" class="p2-form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control p2-form-control" id="regWhatsapp" placeholder="Contoh: 081234567890" required>
                            </div>
                            <div class="col-md-6">
                                <label for="regKategori" class="p2-form-label">Kategori Layanan <span class="text-danger">*</span></label>
                                <select class="form-select p2-form-select" id="regKategori" required>
                                    <option value="">-- Pilih Kategori Layanan --</option>
                                    @foreach ($serviceChoices as $choice)
                                        <option value="{{ $choice }}">{{ $choice }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="regJadwal" class="p2-form-label">Preferensi Jadwal <span class="text-danger">*</span></label>
                                <select class="form-select p2-form-select" id="regJadwal" required>
                                    <option value="">-- Pilih Preferensi Hari --</option>
                                    <option value="Senin–Sabtu (Pagi: 08.00–12.00 WIB)">Senin–Sabtu (Pagi: 08.00–12.00 WIB)</option>
                                    <option value="Senin–Sabtu (Siang: 12.00–16.00 WIB)">Senin–Sabtu (Siang: 12.00–16.00 WIB)</option>
                                    <option value="Senin–Sabtu (Sore: 16.00–19.00 WIB)">Senin–Sabtu (Sore: 16.00–19.00 WIB)</option>
                                    <option value="Minggu (Dengan Perjanjian)">Minggu (Dengan Perjanjian)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="regPesan" class="p2-form-label">Pesan Singkat Kebutuhan Konsultasi</label>
                                <textarea class="form-control p2-form-control" id="regPesan" rows="4" placeholder="Tuliskan kebutuhan konsultasi secara singkat dan umum, misalnya: ingin menjadwalkan konsultasi anak atau menanyakan psikotes kesiapan masuk SD."></textarea>
                                <div class="form-text mt-2">
                                    Demi menjaga privasi Anda, mohon tidak menuliskan diagnosis medis atau riwayat kesehatan mental yang sensitif pada formulir publik ini. Detail dapat disampaikan langsung saat sesi bersama psikolog.
                                </div>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn-p2-primary w-100">
                                    <i data-lucide="send" width="18" height="18" aria-hidden="true"></i>
                                    <span>Kirim Pendaftaran via WhatsApp</span>
                                </button>
                            </div>
                        </div>
                        <div data-form-alert class="d-none" role="status" aria-live="polite"></div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5 reveal-up">
                <div class="d-flex flex-column gap-4">
                    <!-- Jadwal Pelayanan -->
                    <div class="p2-card">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p2-icon-box p2-icon-box--blue mb-0">
                                <i data-lucide="clock" width="24" height="24" aria-hidden="true"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-0">Jadwal Pelayanan</h3>
                        </div>
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="fw-semibold text-dark">Senin – Sabtu</span>
                                <span class="tabular-nums fw-bold" style="color: var(--p2-blue-dark);">08.00 – 19.00 WIB</span>
                            </li>
                            <li class="d-flex justify-content-between py-2">
                                <span class="fw-semibold text-dark">Minggu</span>
                                <span class="fw-bold" style="color: var(--p2-green-dark);">Dengan Perjanjian</span>
                            </li>
                        </ul>
                        <p class="small text-muted mt-3 mb-0">
                            Penjadwalan sesi konsultasi maupun psikotes dilakukan melalui konfirmasi terlebih dahulu agar Anda mendapatkan waktu layanan yang nyaman.
                        </p>
                    </div>

                    <!-- Pilihan Layanan Ringkas -->
                    <div class="p2-card">
                        <h3 class="h5 fw-bold mb-3">Pilihan Layanan yang Tersedia</h3>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-3">
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check" width="16" height="16" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Konsultasi Psikologi Individu (Anak, Remaja, Dewasa)</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check" width="16" height="16" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Konsultasi Psikologi Pasangan</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check" width="16" height="16" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Hipnoterapi &amp; Psikoterapi</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check" width="16" height="16" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Psikotes (IQ, Kesiapan Masuk SD, Minat Bakat, Kepribadian)</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i data-lucide="check" width="16" height="16" class="text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                                <span>Pengembangan Diri, Holiday Camp (4–15 Tahun), Mahir Alat Tes Psikologi, Asesmen Center, Head Hunter, &amp; Psikoedukasi</span>
                            </li>
                        </ul>
                        <a href="{{ route('layanan.index') }}" class="font-display fw-bold small text-decoration-none d-inline-flex align-items-center gap-1">
                            <span>Pelajari Detail Semua Layanan</span>
                            <i data-lucide="arrow-right" width="15" height="15" aria-hidden="true"></i>
                        </a>
                    </div>

                    <!-- Alamat & Kontak Cepat -->
                    <div class="p2-card" style="background-color: var(--p2-blue-soft); border-color: transparent;">
                        <h3 class="h5 fw-bold mb-3">Lokasi &amp; Kontak Resmi</h3>
                        <p class="small text-dark mb-3">
                            Dekat Growing Tree Daycare &amp; Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17211
                        </p>
                        <div class="d-flex flex-column gap-2 small mb-3">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span><strong>Telp:</strong> <a href="tel:+6281901122321" class="tabular-nums">081901122321</a></span>
                                <button type="button" class="p2-copy-btn p2-copy-btn--compact" data-copy-text="081901122321" data-copy-label="Nomor Telepon" aria-label="Salin nomor telepon">
                                    <i data-lucide="copy" width="13" height="13" aria-hidden="true"></i>
                                    <span>Salin</span>
                                </button>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span><strong>WhatsApp:</strong> <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer" class="tabular-nums">081901122321</a></span>
                                <button type="button" class="p2-copy-btn p2-copy-btn--compact" data-copy-text="081901122321" data-copy-label="Nomor WhatsApp" aria-label="Salin nomor WhatsApp">
                                    <i data-lucide="copy" width="13" height="13" aria-hidden="true"></i>
                                    <span>Salin</span>
                                </button>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <span><strong>No Admin (2):</strong> <a href="tel:+6281299984321" class="tabular-nums">081299984321</a></span>
                                <button type="button" class="p2-copy-btn p2-copy-btn--compact" data-copy-text="081299984321" data-copy-label="No Admin (2)" aria-label="Salin No Admin (2)">
                                    <i data-lucide="copy" width="13" height="13" aria-hidden="true"></i>
                                    <span>Salin</span>
                                </button>
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="https://share.google/rGa5jaThbTL31jg6i" target="_blank" rel="noopener noreferrer" class="btn-p2-outline bg-white w-100">
                                <i data-lucide="map-pin" width="17" height="17" aria-hidden="true"></i>
                                <span>Buka Petunjuk Arah Google Maps</span>
                            </a>
                            <button
                                type="button"
                                class="p2-copy-btn bg-white"
                                data-copy-text="Dekat Growing Tree Daycare & Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17211"
                                data-copy-label="Alamat P2JAPSI">
                                <i data-lucide="copy" width="14" height="14" aria-hidden="true"></i>
                                <span>Salin Alamat Klinik</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Informasi Pendaftaran & Ketentuan Administrasi -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 reveal-up">
                <div class="text-center mb-5">
                    <span class="p2-pill-tag mb-3">FAQ Pendaftaran</span>
                    <h2 class="p2-section-title mb-2">Pertanyaan Seputar Jadwal, Alur, &amp; Biaya Konsultasi</h2>
                    <p class="mb-0">Penjelasan singkat sebelum Anda menjadwalkan sesi bersama psikolog maupun hipnoterapis P2JAPSI di Harapan Indah, Bekasi.</p>
                </div>

                <div class="accordion p2-accordion" id="faqPendaftaranP2japsi">
                    @foreach ($registrationFaqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqDaftar{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqDaftar{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqDaftar{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqPendaftaranP2japsi">
                                <div class="accordion-body">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
