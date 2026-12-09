<footer class="p2-footer">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-4">
                <div class="p2-footer-logo-wrap">
                    <img src="{{ asset('assets/p2japsi-logo.webp') }}" alt="Logo P2JAPSI – Layanan Jasa Psikologi" width="640" height="295" loading="lazy">
                </div>
                <p class="text-white-50 mb-3">
                    Konsultan dan biro layanan jasa psikologi di kawasan Harapan Indah, Bekasi. Mendampingi individu, pasangan, keluarga, sekolah, dan perusahaan dengan pendekatan profesional.
                </p>
                <p class="fw-semibold text-white mb-3">P2Japsi #melayani dengan hati dan empati</p>
                <div class="d-flex align-items-center gap-2">
                    <a href="https://www.instagram.com/p2japsi.id/" target="_blank" rel="noopener noreferrer" class="p2-social-btn" aria-label="Instagram P2JAPSI">
                        <i data-lucide="instagram" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.youtube.com/@p2japsichannel" target="_blank" rel="noopener noreferrer" class="p2-social-btn" aria-label="YouTube P2JAPSI Channel">
                        <i data-lucide="youtube" width="18" height="18" aria-hidden="true"></i>
                    </a>
                    <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer" class="p2-social-btn" aria-label="WhatsApp P2JAPSI">
                        <i data-lucide="message-circle" width="18" height="18" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h3 class="p2-footer-heading">Navigasi</h3>
                <ul class="p2-footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('psikolog.index') }}">Psikolog</a></li>
                    <li><a href="{{ route('hipnoterapis') }}">Hipnoterapis</a></li>
                    <li><a href="{{ route('pendaftaran') }}">Informasi &amp; Pendaftaran</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak Kami</a></li>
                    <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <h3 class="p2-footer-heading">Layanan Kami</h3>
                <ul class="p2-footer-links">
                    <li><a href="{{ route('layanan.index') }}">Semua Layanan Psikologi</a></li>
                    <li><a href="{{ route('layanan.anak-remaja') }}">Psikolog Anak &amp; Remaja</a></li>
                    <li><a href="{{ route('layanan.dewasa-pasangan') }}">Psikolog Dewasa &amp; Pasangan</a></li>
                    <li><a href="{{ route('layanan.pendidikan') }}">Psikologi Pendidikan</a></li>
                    <li><a href="{{ route('layanan.industri-organisasi') }}">Psikologi Industri &amp; Organisasi</a></li>
                    <li><a href="{{ route('layanan.pengembangan-diri') }}">Program Pengembangan Diri</a></li>
                    <li><a href="{{ route('layanan.holiday-camp') }}">Holiday Camp (4–15 Tahun)</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-lg-3">
                <h3 class="p2-footer-heading">Kontak &amp; Jam Layanan</h3>
                <ul class="p2-footer-links">
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="phone" width="16" height="16" class="flex-shrink-0 mt-1 text-info" aria-hidden="true"></i>
                        <a href="tel:+6281299984321" class="tabular-nums">081299984321</a>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="message-circle" width="16" height="16" class="flex-shrink-0 mt-1 text-success" aria-hidden="true"></i>
                        <a href="https://wa.me/6281901122321" target="_blank" rel="noopener noreferrer" class="tabular-nums">WhatsApp: 081901122321</a>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="clock" width="16" height="16" class="flex-shrink-0 mt-1 text-warning" aria-hidden="true"></i>
                        <span class="small text-white-50">
                            Senin–Jumat: 08.00–21.00<br>
                            Minggu: Dengan perjanjian
                        </span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <i data-lucide="map-pin" width="16" height="16" class="flex-shrink-0 mt-1 text-info" aria-hidden="true"></i>
                        <a href="https://maps.app.goo.gl/pbrr5qaL9KsMp7Q29" target="_blank" rel="noopener noreferrer" class="small">
                            Dekat Growing Tree Daycare &amp; Preschool, Jl. Taman Heliconia No.92 Blk HN5, Pusaka Rakyat, Kec. Tarumajaya, Kab. Bekasi, Jawa Barat 17211
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="p2-footer-bottom d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <p class="mb-0 text-white-50">&copy; 2026 P2JAPSI. All Rights Reserved.</p>
            <p class="mb-0 text-white-50 small">Harapan Indah, Bekasi &middot; Layanan Jasa Psikologi</p>
        </div>
    </div>
</footer>
