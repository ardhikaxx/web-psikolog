# 🧠 P2JAPSI – Layanan Jasa Psikologi

[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![GSAP](https://img.shields.io/badge/GSAP-3.12-88CE02?style=for-the-badge&logo=greensock&logoColor=white)](https://gsap.com)
[![Pest](https://img.shields.io/badge/Tested%20with-Pest-EB4432?style=for-the-badge&logo=pest&logoColor=white)](https://pestphp.com)
[![License](https://img.shields.io/badge/License-Proprietary-red?style=for-the-badge)](#%EF%B8%8F-ketentuan-penggunaan)
[![Author](https://img.shields.io/badge/Author-Yanuar%20Ardhika%20Rahmadhani%20Ubaidillah-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/ardhikaxx)

Website resmi **P2JAPSI – Layanan Jasa Psikologi** adalah platform profil, informasi layanan, edukasi psikologi, dan pendaftaran konsultasi berbasis Laravel untuk konsultan serta biro layanan jasa psikologi di kawasan **Harapan Indah, Bekasi** (*#melayani dengan hati dan empati*). Dirancang dengan antarmuka yang hangat, ramah pengunjung, optimal untuk SEO lokal, serta dilengkapi beragam micro-interaction GSAP yang lembut dan responsif.

---

## ✨ Fitur Utama

### 1. 🏠 Beranda Interaktif & Profil Lembaga
- **Hero & Statistik Terpercaya**: Menampilkan rekam jejak layanan (**8+** Partner Sekolah, **30+** Partner Perusahaan, **3.000+** Klien yang Ditangani) dengan animasi *stat counter* halus.
- **P2Japsi's Clients Marquee**: Pita logo klien & mitra korporasi (15 logo HD WebP berbentuk lingkaran) yang bergulir otomatis dan responsif di desktop maupun mobile.
- **Spektrum Topik Keahlian**: Marquee kapsul interaktif yang menautkan pengunjung langsung ke layanan terkait.

### 2. 🧩 Enam Bidang Layanan Psikologi
- **Psikolog Anak & Remaja** (`/layanan-psikologi/anak-remaja`) — pendampingan emosi, perilaku, belajar, dan tumbuh kembang.
- **Psikolog Dewasa & Pasangan** (`/layanan-psikologi/dewasa-pasangan`) — konseling individu, pasangan, stres, dan psikoterapi.
- **Psikologi Pendidikan** (`/layanan-psikologi/pendidikan`) — tes kesiapan masuk SD, IQ, minat & bakat, serta kemitraan **8+** sekolah.
- **Psikologi Industri & Organisasi** (`/layanan-psikologi/industri-organisasi`) — psikotes karyawan, asesmen center, head hunter, dan kemitraan **30+** perusahaan.
- **Program Pengembangan Diri – Evaforia Academy** (`/layanan-psikologi/pengembangan-diri`) — kelas keterampilan sosial, kepercayaan diri, kontrol kecemasan, public speaking, kelola amarah, dan art therapy untuk anak, remaja, & dewasa.
- **Holiday Camp** (`/layanan-psikologi/holiday-camp`) — kegiatan liburan edukatif dan kreatif untuk anak usia **4–15 tahun** (kelompok 4–6, 7–11, dan 12–15 tahun).

### 3. 👩‍⚕️ Direktori Psikolog & Hipnoterapis Berlisensi
- Profil **7 Psikolog berlisensi** (lengkap dengan nomor SIPP, STR.PK, keahlian, dan potret *cutout* WebP) serta **Hipnoterapis profesional** (NO. PRAHIPTI).
- Halaman detail masing-masing praktisi dilengkapi **JSON-LD `Person` Schema** dan filter kategori interaktif.

### 4. 📰 Portal Artikel & Edukasi Psikologi
- 8 artikel edukasi psikologi terkurasi dengan fitur **pencarian kata kunci**, **filter kategori**, **paginasi**, serta animasi transisi kartu menggunakan **GSAP Flip**.
- Setiap halaman artikel memuat metadata **JSON-LD `Article` Schema**, penerbit, tanggal publikasi, dan estimasi waktu baca.

### 5. 📅 Informasi, Pendaftaran & Kontak Terintegrasi WhatsApp
- Formulir pendaftaran konsultasi & formulir kontak yang menyusun pesan terstruktur otomatis dan mengarahkannya ke WhatsApp resmi P2JAPSI (`081901122321`) tanpa menyimpan data sensitif di sisi server publik.
- Tombol **salin nomor telepon, WhatsApp, dan alamat** sekali klik dengan notifikasi toast animasi.
- Peta lokasi interaktif Google Maps dan informasi jam operasional (Senin–Jumat 08.00–21.00 WIB, Minggu dengan perjanjian).

### 6. ✨ Micro-Interaction GSAP & Optimasi SEO
- **GSAP 3 + ScrollTrigger + Flip**: Scroll progress bar, sliding navbar pill, stagger dropdown & mobile drawer, smooth FAQ accordion, interactive form validation shake, subtle magnetic CTA, floating WhatsApp blop, button click ripple, back-to-top scroll progress ring, dan soft image reveals — seluruhnya mematuhi `prefers-reduced-motion`.
- **SEO Lengkap**: Meta keywords lokal Bekasi/Harapan Indah, Open Graph, Twitter Card, canonical URL, dan JSON-LD `ProfessionalService`.

---

## 🛠️ Tech Stack & Dependensi

* **Backend**: Laravel 13.x (PHP 8.4+)
* **Frontend**: Blade, Bootstrap 5.3 (CDN), Lucide Icons (CDN), GSAP 3.12 + ScrollTrigger + Flip (CDN), Vanilla JS & Custom CSS (`p2japsi.css`)
* **Asset Optimization**: WebP HD images untuk seluruh foto layanan, artikel, potret tim, dan logo mitra
* **Testing**: Pest 5 (39 feature tests, 207 assertions)
* **Code Style**: Laravel Pint (PSR-12)

---

## 💖 Dukungan & Donasi

Jika proyek **P2JAPSI – Layanan Jasa Psikologi** ini bermanfaat bagi Anda dan telah menghemat banyak jam kerja Anda, Anda dapat menunjukkan apresiasi dengan memberikan traktiran kopi (donasi) melalui pemindaian kode QRIS di bawah ini:

<p align="center">
  <img src="./qris.png" alt="QRIS Donasi" width="300"/>
</p>

> Donasi sepenuhnya bersifat sukarela dan tidak mengikat. Aplikasi tetap dapat digunakan secara utuh tanpa donasi.

---

## ⚠️ Ketentuan Penggunaan

Proyek ini dilindungi hak cipta **All Rights Reserved**. Anda **dilarang** menyalin, memodifikasi, mendistribusikan ulang, atau menjual kode ini tanpa izin tertulis dari pemilik hak cipta.

---

## 👨‍💻 Pengembang & Hak Cipta

Dirancang dan dikembangkan dengan penuh dedikasi oleh:
**[Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)](https://github.com/ardhikaxx)**
*Lead Software Architect & Maintainer*

> **Copyright (c) 2024 - 2026 Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx). All Rights Reserved.**
