@extends('layouts.app')

@section('title', 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog – Founder P2JAPSI')
@section('meta_description', 'Profil resmi Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog, Founder P2JAPSI – Layanan Jasa Psikologi di Harapan Indah, Bekasi.')

@section('content')
<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Psikolog', 'url' => route('psikolog.index')],
                ['label' => 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog'],
            ],
        ])
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-md-5 col-lg-4 reveal-up">
                {{-- Placeholder foto resmi Founder: ganti dengan <img> foto resmi saat tersedia --}}
                <div class="p2-portrait-frame p2-placeholder-dashed" role="img" aria-label="Placeholder foto profesional Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog">
                    <div class="p2-portrait-initials">SR</div>
                    <div class="font-display fw-bold text-dark mb-1">Foto Resmi Founder</div>
                    <p class="small mb-2 px-2">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</p>
                    <span class="p2-pill-tag" style="font-size: 0.75rem;">Siap Diperbarui dengan Foto Resmi</span>
                </div>
            </div>
            <div class="col-md-7 col-lg-8 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Founder P2JAPSI</span>
                <h1 class="p2-page-title mb-2">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</h1>
                <p class="fs-5 fw-semibold mb-3" style="color: var(--p2-blue-dark);">
                    Founder P2JAPSI – Layanan Jasa Psikologi (Harapan Indah, Bekasi)
                </p>
                <p class="p2-lead mb-4">
                    Pendiri P2JAPSI yang mengedepankan pelayanan psikologi berstandar profesional, etis, dan berlandaskan semangat <em>continuous improvement</em> serta kepedulian penuh empati terhadap setiap klien.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Daftar Konsultasi</span>
                        <i data-lucide="calendar-check" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a
                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan jadwal konsultasi bersama Ibu Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-outline">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                        <span>Tanya Jadwal via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8 reveal-up">
                <h2 class="h3 fw-bold mb-3">Tentang &amp; Peran di P2JAPSI</h2>
                <p class="mb-3">
                    Sebagai Founder P2JAPSI, <strong>Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</strong> mendirikan biro konsultan jasa psikologi ini di kawasan Harapan Indah, Bekasi dengan keyakinan bahwa layanan psikologi harus mudah dijangkau, profesional, dan memberikan rasa aman bagi siapa pun yang membutuhkan pendampingan.
                </p>
                <p class="mb-4">
                    Dalam arahannya, P2JAPSI terus mengembangkan mutu pelayanan agar selaras dengan visi perusahaan: <em>&ldquo;Menjadikan P2Japsi sebagai perusahaan di bidang jasa psikologi yang mengutamakan profesionalisme dan continuous improvement.&rdquo;</em> Nilai <strong>#melayani dengan hati dan empati</strong> menjadi pedoman utama dalam setiap sesi konsultasi, asesmen, maupun program pengembangan diri.
                </p>

                <h2 class="h3 fw-bold mb-3 mt-4">Ruang Lingkup Layanan di P2JAPSI</h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                            <h3 class="h6 fw-bold mb-1">Konsultasi Anak &amp; Remaja</h3>
                            <p class="small mb-0">Pendampingan perkembangan emosi, perilaku, kesulitan belajar, kepercayaan diri, dan interaksi keluarga.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                            <h3 class="h6 fw-bold mb-1">Konsultasi Dewasa &amp; Pasangan</h3>
                            <p class="small mb-0">Pengelolaan stres, emosi, relasi interpersonal, konflik hubungan, dan pengembangan diri individu.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                            <h3 class="h6 fw-bold mb-1">Psikologi Pendidikan &amp; Psikotes</h3>
                            <p class="small mb-0">Asesmen kesiapan masuk SD, tes inteligensi/IQ, minat bakat, kepribadian, dan kemitraan sekolah.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border bg-light bg-opacity-50 h-100">
                            <h3 class="h6 fw-bold mb-1">Psikologi Industri &amp; Kelas Pengembangan</h3>
                            <p class="small mb-0">Asesmen SDM perusahaan, psikoedukasi, serta kelas pengembangan diri dan Mahir Alat Tes Psikologi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 reveal-up">
                <div class="p2-card" style="background-color: var(--p2-cream);">
                    <h3 class="h5 fw-bold mb-3">Informasi Pelayanan</h3>
                    <ul class="list-unstyled mb-4 d-flex flex-column gap-3 small">
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="clock" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                            <div>
                                <strong class="d-block text-dark">Jam Operasional P2JAPSI</strong>
                                Senin–Jumat: 08.00–21.00 WIB<br>
                                Minggu: Dengan perjanjian
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="map-pin" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                            <div>
                                <strong class="d-block text-dark">Lokasi Praktik</strong>
                                Dekat Growing Tree Daycare &amp; Preschool, Jl. Taman Heliconia No.92 Blk HN5, Pusaka Rakyat, Kec. Tarumajaya, Kab. Bekasi, Jawa Barat 17211
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="phone" width="18" height="18" class="flex-shrink-0 mt-1 text-primary" aria-hidden="true"></i>
                            <div>
                                <strong class="d-block text-dark">Kontak Resmi</strong>
                                Telp: <a href="tel:+6281299984321">081299984321</a><br>
                                WhatsApp: <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer">081901122321</a>
                            </div>
                        </li>
                    </ul>
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary w-100">
                        <span>Isi Form Pendaftaran</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
