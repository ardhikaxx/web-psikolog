# 📋 Changelog

Semua perubahan penting dan riwayat pengembangan proyek **P2JAPSI – Layanan Jasa Psikologi** didokumentasikan dalam file ini.

Format pencatatan mengacu pada [Keep a Changelog](https://keepachangelog.com/id/1.0.0/) dan mematuhi [Semantic Versioning (SemVer)](https://semver.org/).

---

## [1.2.0] - 2026-12-09
### ✨ Added (Fitur Baru)
- **Layanan Baru – Holiday Camp (Usia 4–15 Tahun)**:
  - Penambahan rute `/layanan-psikologi/holiday-camp` (`layanan.holiday-camp`) dan halaman khusus lengkap dengan 6 aktivitas edukatif, pengelompokan usia (4–6, 7–11, 12–15 tahun), FAQ, serta gambar WebP khusus (`layanan-holiday-camp.webp`).
  - Integrasi Holiday Camp pada halaman daftar layanan (Bidang 06), navbar desktop & mobile, footer, formulir pendaftaran, pita marquee beranda, serta metadata SEO & JSON-LD.
- **Delapan Micro-Interaction GSAP Baru**:
  - Stagger dropdown desktop & mobile drawer menu.
  - Smooth FAQ accordion content transition.
  - Interactive form validation (*gentle shake*, sorotan invalid, & animasi alert).
  - Transisi filter & paginasi artikel berbasis GSAP `Flip`.
  - Subtle magnetic hover pada tombol CTA utama desktop.
  - Tombol *copy-to-clipboard* untuk nomor telepon, WhatsApp, dan alamat di halaman Kontak & Pendaftaran lengkap dengan toast notifikasi GSAP.
  - Cincin progres gulir SVG pada tombol *back-to-top* yang tersinkronisasi dengan `ScrollTrigger`.
  - Soft image zoom-out reveal pada foto hero, layanan, tim, dan artikel.
- **Dokumentasi Proyek Lengkap**:
  - Pembuatan `README.md` (dengan QRIS donasi), `CHANGELOG.md`, `CITATION.md`, `CODE_OF_CONDUCT.md`, `CONTRIBUTING.md`, `SECURITY.md`, dan `SUPPORT.md`.

### 🔧 Changed & Fixed (Perubahan & Perbaikan)
- Penggantian gambar murung pada **Program Pengembangan Diri (Evaforia Academy)** menjadi gambar ceria khusus (`layanan-pengembangan-diri.webp`) pada halaman detail maupun daftar layanan.
- Perbesaran ukuran logo mitra (`136px × 136px`) dan teks nama di bawahnya pada section **P2Japsi's Clients** untuk tampilan mobile dan tablet.
- Pembaruan angka statistik resmi di seluruh section terkait: **8+** Partner Sekolah, **30+** Partner Perusahaan, dan **3.000+** Klien yang Ditangani.

### ✅ Tests
- Penambahan pengujian fitur Pest untuk halaman Holiday Camp, verifikasi gambar ceria Program Pengembangan Diri, dan ekspektasi angka statistik terbaru (**39 tests, 207 assertions**).

---

## [1.1.0] - 2026-11-15
### ✨ Added (Fitur Baru)
- **P2Japsi's Clients Marquee**: Section auto-scrolling logo lingkaran dengan 15 logo HD WebP mitra korporasi.
- **Animasi Floating WhatsApp & Micro-Interaction**: Siklus animasi blop lingkaran-ke-kapsul pada tombol floating WhatsApp, efek *click ripple* pada tombol, dan *scroll reveal* ringan.
- **Optimasi SEO**: Penambahan kata kunci lokal Bekasi/Harapan Indah dan optimasi meta description di seluruh halaman termasuk Kontak Kami.

---

## [1.0.0] - 2026-10-15
### 🚀 Rilis Perdana (Initial Production Release)
Dikembangkan oleh **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**.

### ✨ Added (Fitur Baru)
- **Halaman Utama & Navigasi**: Beranda, navbar kapsul responsif dengan *sliding pill*, dropdown layanan, drawer mobile, dan footer lengkap.
- **Layanan Psikologi**: Halaman daftar layanan serta halaman detail Psikolog Anak & Remaja, Dewasa & Pasangan, Psikologi Pendidikan, Industri & Organisasi, serta Program Pengembangan Diri (Evaforia Academy).
- **Direktori Tim**: 7 halaman profil Psikolog berlisensi (SIPP & STR.PK) serta 1 halaman profil Hipnoterapis (NO. PRAHIPTI) lengkap dengan potret *cutout* WebP.
- **Portal Artikel**: 8 artikel edukasi psikologi dengan pencarian, filter kategori, paginasi, dan JSON-LD `Article` Schema.
- **Pendaftaran & Kontak**: Formulir persiapan pendaftaran & kontak terintegrasi WhatsApp resmi (`081901122321`), peta lokasi Google Maps, dan jadwal operasional resmi.
- **Pengujian**: Suite pengujian Pest (`P2japsiPagesTest`) yang memverifikasi seluruh rute, metadata SEO, jadwal layanan, dan integritas aset.

---

[1.2.0]: https://github.com/ardhikaxx/web-psikolog/releases/tag/v1.2.0
[1.1.0]: https://github.com/ardhikaxx/web-psikolog/releases/tag/v1.1.0
[1.0.0]: https://github.com/ardhikaxx/web-psikolog/releases/tag/v1.0.0
