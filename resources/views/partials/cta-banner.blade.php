@php
    $ctaTitle = $title ?? 'Setiap Langkah Menuju Lebih Baik Dimulai dari Kepedulian terhadap Diri Sendiri';
    $ctaText = $text ?? 'Tim P2JAPSI siap mendengarkan dan mendampingi Anda menemukan layanan psikologi yang paling sesuai dengan kebutuhan Anda, keluarga, maupun organisasi.';
    $ctaPrimaryText = $primaryText ?? 'Daftar & Jadwalkan Konsultasi';
    $ctaPrimaryUrl = $primaryUrl ?? route('pendaftaran');
    $ctaSecondaryText = $secondaryText ?? 'Hubungi via WhatsApp';
    $ctaSecondaryUrl = $secondaryUrl ?? 'https://wa.me/6281901122321?text=' . urlencode('Halo Admin P2JAPSI, saya ingin mendapatkan informasi jadwal konsultasi.');
    $ctaSecondaryExternal = $secondaryExternal ?? true;
@endphp

<section class="p2-section p2-surface-white">
    <div class="container">
        <div class="p2-cta-banner reveal-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="p2-pill-tag mb-3">P2Japsi #melayani dengan hati dan empati</span>
                    <h2 class="h1 fw-bold mb-3">{{ $ctaTitle }}</h2>
                    <p class="mb-0 fs-6" style="max-width: 60ch;">{{ $ctaText }}</p>
                </div>
                <div class="col-lg-4 d-flex flex-column flex-sm-row flex-lg-column gap-3 justify-content-lg-end">
                    <a href="{{ $ctaPrimaryUrl }}" class="btn-p2-warm">
                        <span>{{ $ctaPrimaryText }}</span>
                        <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a
                        href="{{ $ctaSecondaryUrl }}"
                        @if($ctaSecondaryExternal) target="_blank" rel="noopener noreferrer" @endif
                        class="btn-p2-outline bg-transparent text-white border-white border-opacity-50">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                        <span>{{ $ctaSecondaryText }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
