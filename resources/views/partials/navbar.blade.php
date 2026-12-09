<header class="p2-nav-wrapper" id="p2NavWrapper">
    <nav class="p2-navbar-capsule" aria-label="Navigasi Utama">
        <a href="{{ route('home') }}" class="p2-brand-link" aria-label="Beranda P2JAPSI">
            <img src="{{ asset('assets/p2japsi-logo.webp') }}" alt="Logo P2JAPSI – Layanan Jasa Psikologi" class="p2-brand-logo" width="640" height="295">
        </a>

        <ul class="p2-nav-menu d-none d-xl-flex">
            <li>
                <a href="{{ route('home') }}" class="p2-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
            </li>
            <li>
                <a href="{{ route('psikolog.index') }}" class="p2-nav-link {{ request()->routeIs('psikolog.*') ? 'is-active' : '' }}">Psikolog</a>
            </li>
            <li>
                <a href="{{ route('hipnoterapis') }}" class="p2-nav-link {{ request()->routeIs('hipnoterapis') ? 'is-active' : '' }}">Hipnoterapis</a>
            </li>
            <li class="p2-nav-dropdown" id="p2ServicesDropdown">
                <button
                    type="button"
                    class="p2-nav-link {{ request()->routeIs('layanan.*') ? 'is-active' : '' }}"
                    data-dropdown-trigger
                    aria-expanded="false"
                    aria-controls="p2ServicesPanel">
                    <span>Layanan Psikologi</span>
                    <i data-lucide="chevron-down" class="p2-nav-chevron" aria-hidden="true"></i>
                </button>
                <div class="p2-dropdown-panel" id="p2ServicesPanel" role="menu">
                    <a href="{{ route('layanan.psikolog-anak') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.psikolog-anak') ? 'is-active' : '' }}" data-accent="blue" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="smile" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Psikolog Anak</span>
                            <span class="p2-dropdown-desc">Tumbuh kembang, emosi, belajar, ABK, dan pola asuh anak.</span>
                        </span>
                    </a>
                    <a href="{{ route('layanan.remaja-dewasa') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.remaja-dewasa') ? 'is-active' : '' }}" data-accent="green" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="user-check" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Psikolog Remaja dan Dewasa</span>
                            <span class="p2-dropdown-desc">Konsultasi remaja &amp; dewasa, stres, kecemasan, dan psikoterapi.</span>
                        </span>
                    </a>
                    <a href="{{ route('layanan.pasangan-keluarga') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.pasangan-keluarga') ? 'is-active' : '' }}" data-accent="orange" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="heart-handshake" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Psikolog Pasangan/Keluarga</span>
                            <span class="p2-dropdown-desc">Konseling pranikah, pernikahan, rumah tangga, dan terapi keluarga.</span>
                        </span>
                    </a>
                    <a href="{{ route('layanan.pendidikan') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.pendidikan') ? 'is-active' : '' }}" data-accent="green" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="graduation-cap" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Psikologi Pendidikan</span>
                            <span class="p2-dropdown-desc">Kesiapan masuk SD, IQ, minat bakat, dan kemitraan sekolah.</span>
                        </span>
                    </a>
                    <a href="{{ route('layanan.industri-organisasi') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.industri-organisasi') ? 'is-active' : '' }}" data-accent="blue" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="building-2" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Psikologi Industri &amp; Organisasi</span>
                            <span class="p2-dropdown-desc">Psikotes karyawan, asesmen center, head hunter, dan SDM.</span>
                        </span>
                    </a>
                    <a href="{{ route('layanan.pengembangan-diri') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.pengembangan-diri') ? 'is-active' : '' }}" data-accent="green" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="sparkles" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Program Pengembangan Diri</span>
                            <span class="p2-dropdown-desc">Evaforia Academy: kelas percaya diri, public speaking, art therapy, dll.</span>
                        </span>
                    </a>
                    <a href="{{ route('layanan.holiday-camp') }}" class="p2-dropdown-item {{ request()->routeIs('layanan.holiday-camp') ? 'is-active' : '' }}" data-accent="orange" role="menuitem">
                        <span class="p2-dropdown-icon"><i data-lucide="sun" width="18" height="18" aria-hidden="true"></i></span>
                        <span>
                            <span class="p2-dropdown-title">Holiday Camp</span>
                            <span class="p2-dropdown-desc">Kegiatan liburan edukatif &amp; ceria untuk anak usia 4–15 tahun.</span>
                        </span>
                    </a>
                    <div class="p2-dropdown-footer">
                        <a href="{{ route('layanan.index') }}" class="p2-dropdown-all">
                            <span>Lihat Seluruh Layanan Psikologi</span>
                            <i data-lucide="arrow-right" width="16" height="16" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </li>
            <li>
                <a href="{{ route('pendaftaran') }}" class="p2-nav-link {{ request()->routeIs('pendaftaran') ? 'is-active' : '' }}">Informasi &amp; Pendaftaran</a>
            </li>
            <li>
                <a href="{{ route('kontak') }}" class="p2-nav-link {{ request()->routeIs('kontak') ? 'is-active' : '' }}">Kontak Kami</a>
            </li>
            <li>
                <a href="{{ route('artikel.index') }}" class="p2-nav-link {{ request()->routeIs('artikel.*') ? 'is-active' : '' }}">Artikel</a>
            </li>
        </ul>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('pendaftaran') }}" class="p2-nav-cta d-none d-xl-inline-flex">
                <span>Konsultasi Sekarang</span>
                <i data-lucide="calendar-check" width="16" height="16" aria-hidden="true"></i>
            </a>
            <button
                type="button"
                class="p2-mobile-toggle d-xl-none"
                id="p2MobileToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="p2MobileDrawer">
                <i data-lucide="menu" width="20" height="20" data-icon-open aria-hidden="true"></i>
                <i data-lucide="x" width="20" height="20" class="d-none" data-icon-close aria-hidden="true"></i>
            </button>
        </div>
    </nav>

    <div class="p2-mobile-drawer d-xl-none" id="p2MobileDrawer" aria-label="Navigasi Mobile">
        <a href="{{ route('home') }}" class="p2-mobile-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
        <a href="{{ route('psikolog.index') }}" class="p2-mobile-link {{ request()->routeIs('psikolog.*') ? 'is-active' : '' }}">Psikolog</a>
        <a href="{{ route('hipnoterapis') }}" class="p2-mobile-link {{ request()->routeIs('hipnoterapis') ? 'is-active' : '' }}">Hipnoterapis</a>

        <button
            type="button"
            class="p2-mobile-link {{ request()->routeIs('layanan.*') ? 'is-active' : '' }}"
            id="p2MobileServicesToggle"
            aria-expanded="{{ request()->routeIs('layanan.*') ? 'true' : 'false' }}"
            aria-controls="p2MobileServicesSubmenu">
            <span>Layanan Psikologi</span>
            <i data-lucide="chevron-down" class="p2-nav-chevron" width="18" height="18" aria-hidden="true"></i>
        </button>
        <div class="p2-mobile-submenu {{ request()->routeIs('layanan.*') ? 'is-open' : '' }}" id="p2MobileServicesSubmenu">
            <div class="p2-mobile-submenu-inner">
                <a href="{{ route('layanan.index') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.index') ? 'is-active' : '' }}">Semua Layanan Psikologi</a>
                <a href="{{ route('layanan.psikolog-anak') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.psikolog-anak') ? 'is-active' : '' }}">Psikolog Anak</a>
                <a href="{{ route('layanan.remaja-dewasa') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.remaja-dewasa') ? 'is-active' : '' }}">Psikolog Remaja dan Dewasa</a>
                <a href="{{ route('layanan.pasangan-keluarga') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.pasangan-keluarga') ? 'is-active' : '' }}">Psikolog Pasangan/Keluarga</a>
                <a href="{{ route('layanan.pendidikan') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.pendidikan') ? 'is-active' : '' }}">Psikologi Pendidikan</a>
                <a href="{{ route('layanan.industri-organisasi') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.industri-organisasi') ? 'is-active' : '' }}">Psikologi Industri &amp; Organisasi</a>
                <a href="{{ route('layanan.pengembangan-diri') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.pengembangan-diri') ? 'is-active' : '' }}">Program Pengembangan Diri (Evaforia Academy)</a>
                <a href="{{ route('layanan.holiday-camp') }}" class="p2-mobile-sublink {{ request()->routeIs('layanan.holiday-camp') ? 'is-active' : '' }}">Holiday Camp (Usia 4–15 Tahun)</a>
            </div>
        </div>

        <a href="{{ route('pendaftaran') }}" class="p2-mobile-link {{ request()->routeIs('pendaftaran') ? 'is-active' : '' }}">Informasi &amp; Pendaftaran</a>
        <a href="{{ route('kontak') }}" class="p2-mobile-link {{ request()->routeIs('kontak') ? 'is-active' : '' }}">Kontak Kami</a>
        <a href="{{ route('artikel.index') }}" class="p2-mobile-link {{ request()->routeIs('artikel.*') ? 'is-active' : '' }}">Artikel</a>

        <div class="pt-2 mt-2 border-top">
            <a href="{{ route('pendaftaran') }}" class="btn-p2-warm w-100">
                <span>Konsultasi Sekarang</span>
                <i data-lucide="calendar-check" width="18" height="18" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</header>
