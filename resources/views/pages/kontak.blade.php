@extends('layouts.app')

@section('title', 'Kontak Kami & Lokasi P2JAPSI Bekasi | P2JAPSI – Layanan Jasa Psikologi')
@section('meta_description', 'Alamat klinik psikologi dan praktek psikolog terdekat di Harapan Indah, Bekasi (P2JAPSI). Hubungi telepon / WhatsApp 081901122321 atau No Admin (2) 081299984321 untuk jadwal konsultasi.')
@section('meta_keywords', 'alamat psikolog terdekat, kantor psikolog terdekat, tempat psikolog terdekat, klinik psikolog bekasi, praktek psikolog terdekat, psikolog harapan indah')
@section('og_image_alt', 'Kontak dan Alamat Klinik Psikologi P2JAPSI Harapan Indah, Bekasi')

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ContactPage',
    'name' => 'Kontak Kami & Lokasi P2JAPSI Bekasi',
    'url' => url()->current(),
    'mainEntity' => [
        '@id' => url('/') . '#organization',
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Kontak Kami'],
            ],
        ])
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal-up">
                <span class="p2-pill-tag mb-3">Hubungi P2JAPSI</span>
                <h1 class="p2-page-title">Kontak Kami &amp; Informasi Lokasi</h1>
                <p class="p2-lead mb-0">
                    Kami senang mendengar dari Anda. Hubungi admin P2JAPSI untuk pertanyaan layanan, penjadwalan konsultasi, maupun kerja sama sekolah dan perusahaan.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Info Kontak Utama -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p2-card p2-card--hover d-flex flex-column">
                    <div class="p2-icon-box p2-icon-box--blue">
                        <i data-lucide="phone" width="24" height="24" aria-hidden="true"></i>
                    </div>
                    <h2 class="h5 fw-bold mb-1">Nomor Telepon &amp; Admin</h2>
                    <p class="small mb-3">Panggilan langsung pada jam operasional kantor.</p>
                    <div class="mt-auto d-flex flex-column gap-2">
                        <a href="tel:+6281901122321" class="btn-p2-outline w-100 tabular-nums py-2">
                            <i data-lucide="phone-call" width="16" height="16" aria-hidden="true"></i>
                            <span>Telp: 081901122321</span>
                        </a>
                        <a href="tel:+6281299984321" class="btn-p2-outline w-100 tabular-nums py-2" style="font-size: 0.85rem;">
                            <i data-lucide="phone" width="15" height="15" aria-hidden="true"></i>
                            <span>No Admin (2): 081299984321</span>
                        </a>
                        <button type="button" class="p2-copy-btn" data-copy-text="081299984321" data-copy-label="No Admin (2)">
                            <i data-lucide="copy" width="14" height="14" aria-hidden="true"></i>
                            <span>Salin No Admin (2)</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p2-card p2-card--hover d-flex flex-column">
                    <div class="p2-icon-box p2-icon-box--green">
                        <i data-lucide="message-circle" width="24" height="24" aria-hidden="true"></i>
                    </div>
                    <h2 class="h5 fw-bold mb-1">WhatsApp Resmi</h2>
                    <p class="small mb-3">Respon cepat untuk pendaftaran dan informasi jadwal konsultasi.</p>
                    <div class="mt-auto d-flex flex-column gap-2">
                        <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer" class="btn-p2-green w-100 tabular-nums">
                            <i data-lucide="message-circle" width="17" height="17" aria-hidden="true"></i>
                            <span>081901122321</span>
                        </a>
                        <button type="button" class="p2-copy-btn" data-copy-text="081901122321" data-copy-label="Nomor WhatsApp">
                            <i data-lucide="copy" width="14" height="14" aria-hidden="true"></i>
                            <span>Salin Nomor WhatsApp</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p2-card p2-card--hover d-flex flex-column">
                    <div class="p2-icon-box p2-icon-box--orange">
                        <i data-lucide="clock" width="24" height="24" aria-hidden="true"></i>
                    </div>
                    <h2 class="h5 fw-bold mb-1">Jam Pelayanan</h2>
                    <p class="small mb-2 text-dark fw-semibold">Senin – Sabtu: 08.00 – 19.00 WIB</p>
                    <p class="small mb-0">Minggu: Dengan perjanjian terlebih dahulu.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p2-card p2-card--hover d-flex flex-column">
                    <div class="p2-icon-box p2-icon-box--blue">
                        <i data-lucide="share-2" width="24" height="24" aria-hidden="true"></i>
                    </div>
                    <h2 class="h5 fw-bold mb-2">Media Sosial Resmi</h2>
                    <p class="small mb-3">Ikuti edukasi psikologi dan kabar kegiatan P2JAPSI.</p>
                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="https://www.facebook.com/people/Layanan-Jasa-Psikologi-P2japsi/61595826675700/" target="_blank" rel="noopener noreferrer" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                            <i data-lucide="facebook" width="16" height="16" aria-hidden="true"></i>
                            <span>Facebook P2JAPSI</span>
                        </a>
                        <a href="https://www.instagram.com/p2japsi.id/" target="_blank" rel="noopener noreferrer" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                            <i data-lucide="instagram" width="16" height="16" aria-hidden="true"></i>
                            <span>Instagram @p2japsi.id</span>
                        </a>
                        <a href="https://www.threads.com/@p2japsi.id" target="_blank" rel="noopener noreferrer" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 12a7 7 0 1 0-2.5 5.4"/>
                                <path d="M16 12c0 2.5-1.5 4-3.5 4a3.2 3.2 0 0 1-3.3-3.2c0-1.8 1.4-3.1 3.3-3.1 1.6 0 2.9.8 3.5 2.3"/>
                                <path d="M16 12v1.5a2.5 2.5 0 0 0 5 0V12a9 9 0 1 0-3.2 6.9"/>
                            </svg>
                            <span>Threads @p2japsi.id</span>
                        </a>
                        <a href="https://www.youtube.com/channel/UCvg_V-2R4Tws20R9UAzy6lQ" target="_blank" rel="noopener noreferrer" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                            <i data-lucide="youtube" width="16" height="16" aria-hidden="true"></i>
                            <span>YouTube P2JAPSI</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alamat, Google Maps & Form Kontak Frontend -->
        <div class="row g-5">
            <div class="col-lg-6 reveal-up">
                <div class="p2-card p-4 p-lg-5 h-100">
                    <span class="p2-pill-tag p2-pill-tag--green mb-3">Lokasi Praktik Bekasi</span>
                    <h2 class="h3 fw-bold mb-3">Alamat Lengkap P2JAPSI</h2>
                    <p class="text-dark mb-2">
                        Dekat Growing Tree Daycare &amp; Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17211
                    </p>
                    <p class="small text-muted mb-4">
                        Area layanan utama: kawasan Harapan Indah, Tarumajaya, Kota Bekasi, Kabupaten Bekasi, Jakarta Timur, dan sekitarnya.
                    </p>

                    <div class="p2-map-frame mb-4">
                        <iframe
                            title="Peta Lokasi P2JAPSI Bekasi"
                            src="https://maps.google.com/maps?q=Jl.%20Taman%20Heliconia%20No.92%20Blok%20HN5%2C%20Pusaka%20Rakyat%2C%20Tarumajaya%2C%20Bekasi%2017211&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <a href="https://share.google/rGa5jaThbTL31jg6i" target="_blank" rel="noopener noreferrer" class="btn-p2-primary flex-grow-1">
                            <i data-lucide="navigation" width="18" height="18" aria-hidden="true"></i>
                            <span>Petunjuk Arah via Google Maps</span>
                        </a>
                        <button
                            type="button"
                            class="btn-p2-outline px-3"
                            data-copy-text="Dekat Growing Tree Daycare & Preschool, Jl. Taman Heliconia No.92 Blok HN5, Pusaka Rakyat, Kec. Tarumajaya, Kabupaten Bekasi, Jawa Barat 17211"
                            data-copy-label="Alamat P2JAPSI">
                            <i data-lucide="copy" width="16" height="16" aria-hidden="true"></i>
                            <span>Salin Alamat</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 reveal-up">
                <div class="p2-card p-4 p-lg-5 h-100" style="background-color: var(--p2-cream);">
                    <span class="p2-pill-tag p2-pill-tag--orange mb-3">Kirim Pesan</span>
                    <h2 class="h3 fw-bold mb-2">Formulir Kontak P2JAPSI</h2>
                    <p class="mb-4">
                        Ajukan pertanyaan mengenai layanan, kerja sama sekolah, program perusahaan, atau jadwal konsultasi. Pesan Anda akan diteruskan langsung melalui WhatsApp resmi P2JAPSI tanpa menyimpan data di website.
                    </p>

                    <form id="p2ContactForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contactNama" class="p2-form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control p2-form-control" id="contactNama" placeholder="Nama Anda" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contactTelepon" class="p2-form-label">Nomor Telepon / WA <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control p2-form-control" id="contactTelepon" placeholder="0812xxxxxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contactEmail" class="p2-form-label">Email (Opsional)</label>
                                <input type="email" class="form-control p2-form-control" id="contactEmail" placeholder="nama@email.com">
                            </div>
                            <div class="col-md-6">
                                <label for="contactSubjek" class="p2-form-label">Subjek <span class="text-danger">*</span></label>
                                <input type="text" class="form-control p2-form-control" id="contactSubjek" placeholder="Contoh: Informasi Psikotes / Kerja Sama" required>
                            </div>
                            <div class="col-12">
                                <label for="contactPesan" class="p2-form-label">Isi Pesan <span class="text-danger">*</span></label>
                                <textarea class="form-control p2-form-control" id="contactPesan" rows="5" placeholder="Tuliskan pertanyaan atau kebutuhan Anda..." required></textarea>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn-p2-primary w-100">
                                    <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                                    <span>Teruskan Pesan ke WhatsApp P2JAPSI</span>
                                </button>
                            </div>
                        </div>
                        <div data-form-alert class="d-none" role="status" aria-live="polite"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
