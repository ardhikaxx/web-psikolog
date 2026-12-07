@extends('layouts.app')

@section('title', 'Kenali Psikolog Kami | P2JAPSI – Layanan Jasa Psikologi Bekasi')
@section('meta_description', 'Direktori psikolog P2JAPSI di Bekasi. Kenali Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog – Founder P2JAPSI serta komitmen pelayanan dengan hati dan empati.')

@section('content')
<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Psikolog'],
            ],
        ])
        <div class="row align-items-center g-4">
            <div class="col-lg-8 reveal-up">
                <span class="p2-pill-tag mb-3">Tim Profesional P2JAPSI</span>
                <h1 class="p2-page-title">Kenali Psikolog Kami</h1>
                <p class="p2-lead mb-0">
                    P2JAPSI berkomitmen menghadirkan layanan psikologi terbaik dengan psikolog yang bekerja secara profesional, berlandaskan keilmuan, serta melayani setiap klien dengan hati dan empati.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end reveal-up">
                <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                    <span>Jadwalkan Konsultasi</span>
                    <i data-lucide="calendar-check" width="18" height="18" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row g-4">
            <!-- Profil Resmi Founder -->
            <div class="col-lg-6 reveal-up">
                <article class="p2-card p2-card--hover d-flex flex-column">
                    <div class="row g-4 align-items-center flex-grow-1">
                        <div class="col-sm-5">
                            {{-- Placeholder foto resmi Founder: ganti blok ini dengan <img> foto resmi saat tersedia --}}
                            <div class="p2-portrait-frame p2-placeholder-dashed p-3" role="img" aria-label="Placeholder foto profesional Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog">
                                <div class="p2-portrait-initials" style="width: 72px; height: 72px; font-size: 1.35rem;">SR</div>
                                <div class="font-display fw-bold small text-dark">Foto Resmi Founder</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Siap Diperbarui</span>
                            </div>
                        </div>
                        <div class="col-sm-7 d-flex flex-column">
                            <span class="p2-pill-tag p2-pill-tag--orange align-self-start mb-2">Founder P2JAPSI</span>
                            <h2 class="h4 fw-bold mb-1">Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog</h2>
                            <p class="small fw-semibold mb-3" style="color: var(--p2-blue-dark);">Founder &amp; Psikolog P2JAPSI</p>
                            <p class="small mb-3">
                                Memimpin P2JAPSI dengan visi mengutamakan profesionalisme dan <em>continuous improvement</em> dalam pelayanan konsultasi individu, anak dan remaja, dewasa dan pasangan, pendidikan, serta organisasi.
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('psikolog.show.sitti-rahmah-marsidi') }}" class="btn-p2-primary py-2 px-3" style="font-size: 0.85rem;">
                                    <span>Lihat Profil</span>
                                </a>
                                <a href="{{ route('pendaftaran') }}" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                                    <span>Konsultasi</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Placeholder Struktur Card Psikolog Mitra 1 -->
            <div class="col-lg-6 reveal-up">
                <article class="p2-card p2-placeholder-dashed d-flex flex-column">
                    <div class="row g-4 align-items-center flex-grow-1">
                        <div class="col-sm-5">
                            <div class="p2-portrait-frame p2-placeholder-dashed p-3" style="background: #F4F7FA;" aria-hidden="true">
                                <div class="p2-portrait-initials" style="width: 72px; height: 72px; background: var(--p2-white); color: var(--p2-muted);">
                                    <i data-lucide="user-round" width="28" height="28"></i>
                                </div>
                                <div class="font-display fw-bold small text-muted">Slot Foto Psikolog</div>
                            </div>
                        </div>
                        <div class="col-sm-7 d-flex flex-column">
                            <span class="p2-pill-tag align-self-start mb-2">Slot Profil Tim Psikolog</span>
                            <h2 class="h5 fw-bold mb-1 text-dark">Profil Psikolog Anak, Remaja &amp; Pendidikan</h2>
                            <p class="small fw-semibold text-muted mb-3">Data Resmi Tenaga Profesional Segera Ditampilkan</p>
                            <p class="small mb-3">
                                P2JAPSI hanya menampilkan nama lengkap, gelar, izin praktik, dan spesialisasi resmi setelah data terverifikasi. Untuk penjadwalan langsung bersama psikolog kami, silakan hubungi admin P2JAPSI.
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('pendaftaran') }}" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                                    <span>Tanya Jadwal Psikolog</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Placeholder Struktur Card Psikolog Mitra 2 -->
            <div class="col-lg-6 reveal-up">
                <article class="p2-card p2-placeholder-dashed d-flex flex-column">
                    <div class="row g-4 align-items-center flex-grow-1">
                        <div class="col-sm-5">
                            <div class="p2-portrait-frame p2-placeholder-dashed p-3" style="background: #F4F7FA;" aria-hidden="true">
                                <div class="p2-portrait-initials" style="width: 72px; height: 72px; background: var(--p2-white); color: var(--p2-muted);">
                                    <i data-lucide="user-round" width="28" height="28"></i>
                                </div>
                                <div class="font-display fw-bold small text-muted">Slot Foto Psikolog</div>
                            </div>
                        </div>
                        <div class="col-sm-7 d-flex flex-column">
                            <span class="p2-pill-tag p2-pill-tag--green align-self-start mb-2">Slot Profil Tim Psikolog</span>
                            <h2 class="h5 fw-bold mb-1 text-dark">Profil Psikolog Dewasa, Pasangan &amp; Klinis</h2>
                            <p class="small fw-semibold text-muted mb-3">Data Resmi Tenaga Profesional Segera Ditampilkan</p>
                            <p class="small mb-3">
                                Struktur profil ini disiapkan untuk menampilkan biografi dan jadwal praktik resmi tim psikolog P2JAPSI begitu data resmi tersedia.
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('pendaftaran') }}" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                                    <span>Konsultasi dengan Admin</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Placeholder Struktur Card Psikolog Mitra 3 -->
            <div class="col-lg-6 reveal-up">
                <article class="p2-card p2-placeholder-dashed d-flex flex-column">
                    <div class="row g-4 align-items-center flex-grow-1">
                        <div class="col-sm-5">
                            <div class="p2-portrait-frame p2-placeholder-dashed p-3" style="background: #F4F7FA;" aria-hidden="true">
                                <div class="p2-portrait-initials" style="width: 72px; height: 72px; background: var(--p2-white); color: var(--p2-muted);">
                                    <i data-lucide="user-round" width="28" height="28"></i>
                                </div>
                                <div class="font-display fw-bold small text-muted">Slot Foto Psikolog</div>
                            </div>
                        </div>
                        <div class="col-sm-7 d-flex flex-column">
                            <span class="p2-pill-tag p2-pill-tag--orange align-self-start mb-2">Slot Profil Tim Psikolog</span>
                            <h2 class="h5 fw-bold mb-1 text-dark">Profil Psikolog Industri &amp; Organisasi</h2>
                            <p class="small fw-semibold text-muted mb-3">Data Resmi Tenaga Profesional Segera Ditampilkan</p>
                            <p class="small mb-3">
                                Menangani psikotes karyawan, asesmen center, dan pendampingan SDM perusahaan. Hubungi P2JAPSI untuk informasi tim asesor yang bertugas.
                            </p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <a href="{{ route('layanan.industri-organisasi') }}" class="btn-p2-outline py-2 px-3" style="font-size: 0.85rem;">
                                    <span>Lihat Layanan Perusahaan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>

@include('partials.cta-banner', [
    'title' => 'Ingin Berkonsultasi dengan Psikolog yang Tepat untuk Kebutuhan Anda?',
    'text' => 'Sampaikan kebutuhan Anda kepada admin P2JAPSI agar kami dapat membantu mencocokkan jadwal dan psikolog yang paling sesuai.',
])
@endsection
