@extends('layouts.app')

@section('title', 'Psikologi Pendidikan & Psikotes Bekasi | P2JAPSI')
@section('meta_description', 'Layanan psikotes Bekasi, tes IQ Bekasi, tes minat bakat Bekasi, dan kesiapan masuk SD di P2JAPSI Harapan Indah untuk siswa, orang tua, guru, serta kerja sama sekolah.')
@section('meta_keywords', 'tes iq bekasi, tes minat bakat bekasi, psikotes bekasi, psikotes terdekat, klinik psikologi di bekasi')
@section('og_image', asset('assets/images/layanan-pendidikan.webp'))
@section('og_image_alt', 'Layanan Psikologi Pendidikan, Tes IQ, dan Minat Bakat P2JAPSI Bekasi')

@section('content')
@php
    $assessments = [
        [
            'title' => 'Psikotes Kesiapan Masuk SD',
            'desc' => 'Mengukur kematangan kognitif, emosional, sosial, dan motorik anak agar siap mengikuti ritme belajar di sekolah dasar tanpa tekanan berlebih.',
            'icon' => 'backpack',
            'tone' => 'blue',
        ],
        [
            'title' => 'Tes Inteligensi (IQ)',
            'desc' => 'Pemetaan kapasitas intelektual secara terstandar untuk memahami kekuatan berpikir logis, verbal, maupun pemecahan masalah.',
            'icon' => 'brain',
            'tone' => 'green',
        ],
        [
            'title' => 'Asesmen Minat &amp; Bakat',
            'desc' => 'Membantu siswa SMP, SMA, hingga mahasiswa mengenali potensi dominan, gaya belajar, serta arah pemilihan jurusan maupun karier.',
            'icon' => 'compass',
            'tone' => 'orange',
        ],
        [
            'title' => 'Konsultasi Pendidikan &amp; Kepribadian',
            'desc' => 'Pendampingan bagi siswa, orang tua, serta tenaga pendidik dalam menyusun strategi belajar dan menangani hambatan akademik.',
            'icon' => 'graduation-cap',
            'tone' => 'blue',
        ],
    ];

    $faqs = [
        [
            'q' => 'Usia berapa anak dapat mengikuti tes kesiapan masuk SD?',
            'a' => 'Umumnya tes kesiapan masuk SD dilakukan menjelang pendaftaran jenjang sekolah dasar (sekitar usia 5,5 hingga 6,5 tahun) untuk melihat kematangan menyeluruh anak, bukan hanya kemampuan membaca dan berhitung.',
        ],
        [
            'q' => 'Apakah hasil psikotes disertai penjelasan langsung oleh psikolog?',
            'a' => 'Ya. Laporan psikotes di P2JAPSI dilengkapi rekomendasi tertulis yang jelas dan dapat disertai sesi konsultasi umpan balik bersama orang tua atau siswa agar hasilnya mudah dipahami dan ditindaklanjuti.',
        ],
        [
            'q' => 'Apakah P2JAPSI melayani kerja sama asesmen untuk sekolah secara kolektif?',
            'a' => 'Ya. Hingga saat ini P2JAPSI telah dipercaya oleh 8+ partner sekolah untuk pelaksanaan psikotes siswa, pemetaan minat bakat jurusan, hingga program psikoedukasi bagi guru dan orang tua.',
        ],
        [
            'q' => 'Bagaimana prosedur sekolah yang ingin mengajukan kerja sama?',
            'a' => 'Pihak sekolah dapat menghubungi admin P2JAPSI melalui halaman Pendaftaran atau WhatsApp 081901122321 untuk mendiskusikan jumlah peserta, jenis alat tes, serta jadwal pelaksanaan.',
        ],
    ];
@endphp

@include('partials.service-schema', [
    'name' => 'Layanan Psikologi Pendidikan & Psikotes P2JAPSI Bekasi',
    'description' => 'Psikotes kesiapan masuk SD, tes inteligensi/IQ, asesmen minat bakat siswa, konsultasi pendidikan, dan kemitraan sekolah di Bekasi.',
    'serviceType' => 'Psikologi Pendidikan dan Psikotes',
    'image' => asset('assets/images/layanan-pendidikan.webp'),
    'audience' => 'Siswa, Orang Tua, dan Institusi Pendidikan',
])
@include('partials.faq-schema', ['faqs' => $faqs])

<section class="p2-page-hero">
    <div class="container">
        @include('partials.breadcrumb', [
            'items' => [
                ['label' => 'Layanan Psikologi', 'url' => route('layanan.index')],
                ['label' => 'Psikologi Pendidikan'],
            ],
        ])
        <div class="row align-items-center g-5">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--green mb-3">Layanan Pendidikan &amp; Asesmen</span>
                <h1 class="p2-page-title">Pemetaan Potensi Belajar, Minat Bakat, dan Kesiapan Akademik</h1>
                <p class="p2-lead mb-4">
                    Ditujukan bagi orang tua, siswa, mahasiswa, guru, tenaga pendidik, dan institusi pendidikan untuk memahami potensi akademik, kecerdasan, kesiapan belajar, serta arah pengembangan pendidikan secara objektif.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('pendaftaran') }}" class="btn-p2-primary">
                        <span>Daftar Asesmen Pendidikan</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a
                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, saya ingin menanyakan layanan Psikologi Pendidikan / kerja sama sekolah.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-outline">
                        <span>Tanya Program Sekolah</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-6 reveal-fade">
                <div class="p2-hero-photo-frame">
                    <img
                        src="{{ asset('assets/images/layanan-pendidikan.webp') }}"
                        alt="Siswa mengikuti sesi asesmen dan pendampingan psikologi pendidikan"
                        fetchpriority="high"
                        decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Layanan Asesmen Pendidikan -->
<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal-up">
            <div class="col-lg-8">
                <span class="p2-pill-tag mb-3">Jenis Layanan</span>
                <h2 class="p2-section-title">Asesmen &amp; Konsultasi Psikologi Pendidikan</h2>
                <p class="mb-0">Layanan terstruktur untuk membantu siswa belajar lebih efektif sekaligus membantu orang tua dan pendidik membuat keputusan yang tepat.</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach ($assessments as $item)
                <div class="col-md-6 col-lg-3 reveal-up">
                    <div class="p2-card p2-card--hover">
                        <div class="p2-icon-box p2-icon-box--{{ $item['tone'] }}">
                            <i data-lucide="{{ $item['icon'] }}" width="24" height="24" aria-hidden="true"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">{!! $item['title'] !!}</h3>
                        <p class="small mb-0">{{ $item['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Manfaat & Kerja Sama Sekolah -->
<section class="p2-section p2-surface-cream">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal-up">
                <span class="p2-pill-tag p2-pill-tag--orange mb-3">Manfaat &amp; Proses</span>
                <h2 class="p2-section-title">Mengapa Asesmen Psikologi Pendidikan Penting?</h2>
                <p class="mb-3">
                    Setiap peserta didik memiliki gaya belajar, kecepatan serap, dan kekuatan minat yang unik. Tanpa pemetaan yang tepat, anak berisiko mengalami tekanan akademik yang sebenarnya dapat dicegah.
                </p>
                <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <span>Mengetahui kesiapan anak sebelum memasuki jenjang sekolah dasar secara komprehensif.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <span>Membantu memilih jurusan SMA/SMK maupun program studi perguruan tinggi berdasarkan data objektif.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="check-circle-2" width="18" height="18" class="text-success flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <span>Membantu guru dan orang tua menyesuaikan strategi pendampingan belajar.</span>
                    </li>
                </ul>
            </div>

            <div class="col-lg-6 reveal-up">
                <div class="p2-card p-4 p-lg-5" style="background-color: var(--p2-white);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="p2-icon-box p2-icon-box--blue mb-0">
                            <i data-lucide="school" width="26" height="26" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div class="p2-stat-number" style="font-size: 1.75rem;">8+ Partner Sekolah</div>
                            <div class="small text-muted fw-semibold">Program Kemitraan Institusi Pendidikan</div>
                        </div>
                    </div>
                    <p class="mb-4">
                        P2JAPSI membuka kerja sama berkelanjutan dengan TK, SD, SMP, SMA/SMK, hingga perguruan tinggi untuk penyelenggaraan psikotes massal, seminar parenting, pelatihan guru, dan konseling siswa.
                    </p>
                    <a
                        href="https://wa.me/6281901122321?text={{ urlencode('Halo Admin P2JAPSI, kami dari pihak sekolah ingin berdiskusi mengenai kerja sama psikologi pendidikan.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-p2-primary">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                        <span>Ajukan Kerja Sama Sekolah</span>
                    </a>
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
                    <h2 class="p2-section-title">Pertanyaan Umum Psikologi Pendidikan</h2>
                </div>
                <div class="accordion p2-accordion" id="faqPendidikan">
                    @foreach ($faqs as $idx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button
                                    class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }}"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faqPdk{{ $idx }}"
                                    aria-expanded="{{ $idx === 0 ? 'true' : 'false' }}"
                                    aria-controls="faqPdk{{ $idx }}">
                                    {{ $faq['q'] }}
                                </button>
                            </h3>
                            <div id="faqPdk{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqPendidikan">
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
    'title' => 'Dukung Langkah Pendidikan Terbaik bagi Siswa dan Putra-Putri Anda',
    'text' => 'Konsultasikan kebutuhan tes IQ, kesiapan masuk SD, minat bakat, atau kerja sama sekolah bersama P2JAPSI.',
])
@endsection
