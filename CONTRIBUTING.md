# 🤝 Panduan Kontribusi (Contributing Guidelines)

Terima kasih atas minat Anda pada proyek **P2JAPSI – Layanan Jasa Psikologi**!

Aplikasi ini dikelola dan dirancang oleh **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**. Karena proyek dilindungi hak cipta **All Rights Reserved**, kontribusi berlangsung dengan ketentuan sebagai berikut.

---

## 📌 Prinsip & Kebijakan Hak Cipta

1. **Kepemilikan Kode**: Proyek ini dilindungi hak cipta atas nama **Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**.
2. **Larangan Plagiarisme**: Dilarang keras menghapus watermark, metadata hak cipta, atau mengubah *author attribution* yang tertanam dalam sistem.
3. Setiap kontribusi kode yang diterima menjadi bagian dari basis kode proyek resmi, dan hak ciptanya melekat pada pemilik proyek.
4. Kontribusi dilakukan melalui *pull request*; dengan mengirimkan kontribusi, Anda menyatakan bahwa kode tersebut adalah karya Anda sendiri dan Anda memberikannya kepada pemilik proyek.

---

## 🛠️ Standar Pengembangan Kode (Code Standards)

* **Bahasa & Framework**: PHP 8.4+ dan Laravel 13.x.
* **Standar Kode PHP**: Mematuhi **PSR-12** — jalankan `vendor/bin/pint --dirty --format agent` sebelum finalisasi perubahan.
* **Struktur View & Aset**:
  * Halaman berada di `resources/views/pages/`, komponen bersama di `resources/views/partials/`, dan layout utama di `resources/views/layouts/app.blade.php`.
  * Aset gambar baru wajib dioptimasi ke format **WebP** dengan resolusi proporsional (misal `1200×800` untuk hero/layanan) di `public/assets/images/`.
  * Gaya kustom berada di `public/assets/css/p2japsi.css` dan interaksi JS/GSAP di `public/assets/js/p2japsi.js`.
* **Aksesibilitas & Performa**:
  * Seluruh animasi GSAP wajib menghormati `prefers-reduced-motion`.
  * Setiap gambar wajib memiliki atribut `alt` deskriptif berbahasa Indonesia.
  * Gunakan `route()` untuk seluruh tautan internal dan pastikan metadata SEO (`title`, `meta_description`, `JSON-LD`) terisi akurat.
* **Bahasa Antarmuka**: Seluruh teks antarmuka, pesan validasi, dan dokumentasi menggunakan **Bahasa Indonesia** yang hangat, empatik, dan profesional.
* **Testing**: Setiap halaman atau fitur baru wajib disertai test Pest (`tests/Feature/P2japsiPagesTest.php`). Pastikan seluruh test suite lolos: `php artisan test --compact`.

---

## 🌿 Alur Kerja Git (Git Workflow)

1. **Fork & Clone Repository**:
   ```bash
   git clone https://github.com/ardhikaxx/web-psikolog.git
   cd web-psikolog
   ```

2. **Buat Branch Fitur / Perbaikan**:
   * `feat/nama-fitur` (untuk fitur baru)
   * `fix/nama-bug` (untuk perbaikan bug)
   * `docs/nama-dokumentasi` (untuk dokumentasi)

   ```bash
   git checkout -b feat/layanan-baru
   ```

3. **Format Commit Message**:
   Gunakan konvensi [Conventional Commits](https://www.conventionalcommits.org/) dengan deskripsi berbahasa Indonesia:
   * `feat: penambahan halaman layanan holiday camp`
   * `fix: perbaikan ukuran logo mitra pada tampilan mobile`
   * `docs: pembaruan panduan instalasi pada readme`
   * `test: penambahan pengujian halaman layanan baru`

4. **Kirim Pull Request**:
   * Satu PR berfokus pada satu perubahan logis.
   * Sertakan deskripsi perubahan, alasan, dan bukti verifikasi lolos (`php artisan test --compact`).
   * PR akan ditinjau oleh maintainer sebelum digabungkan.

---

## 🐞 Melaporkan Bug

* Gunakan [GitHub Issues](https://github.com/ardhikaxx/web-psikolog/issues) dengan deskripsi yang jelas.
* Sertakan versi PHP/Laravel, perangkat/browser, langkah reproduksi, dan perilaku yang diharapkan.
* Untuk celah keamanan, **jangan** gunakan Issues — ikuti [SECURITY.md](./SECURITY.md).

---

Terima kasih telah membantu proyek ini berkembang!

**Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**
