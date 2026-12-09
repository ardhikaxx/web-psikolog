# 🛡️ Kebijakan Keamanan (Security Policy)

Keamanan informasi serta privasi calon klien dan pengunjung website **P2JAPSI – Layanan Jasa Psikologi** adalah prioritas utama dalam pengembangan proyek ini.

Website ini dirancang dengan menerapkan prinsip *privacy-by-design*, pengembangan web aman, serta selaras dengan **Undang-Undang Perlindungan Data Pribadi (UU PDP No. 27 Tahun 2022)**.

---

## 📦 Versi yang Didukung

Pembaruan keamanan dan perbaikan celah (*security patches*) aktif diberikan untuk versi berikut:

* **v1.2.x** — ✅ Didukung Penuh (*Active Security Support*)
* **v1.1.x** — ⚠️ Dukungan Terbatas (*Disarankan Upgrade ke v1.2.x*)
* **< 1.1.0** — ❌ Tidak Didukung

---

## 🔒 Lapisan Keamanan & Privasi Bawaan

1. **Privasi Formulir Tanpa Penyimpanan Publik**:
   * Formulir pendaftaran konsultasi dan formulir kontak memproses penyusunan pesan di sisi klien dan langsung mengarahkannya ke WhatsApp resmi P2JAPSI (`081901122321`) tanpa menyimpan data sensitif atau riwayat kesehatan mental pengunjung di basis data publik.
   * Dilengkapi pemberitahuan privasi agar pengunjung tidak menuliskan diagnosis medis sensitif pada formulir web publik.
2. **Perlindungan Serangan Web Umum**:
   * Escaping otomatis Blade (`{{ }}`) untuk mencegah serangan **Cross-Site Scripting (XSS)**.
   * Seluruh tautan eksternal (`target="_blank"`) menggunakan atribut `rel="noopener noreferrer"` untuk mencegah *reverse tabnabbing*.
   * Validasi input klien yang bersih untuk nomor telepon, format email, dan kolom wajib sebelum pengalihan pesan.
3. **Integritas Aset & Dependensi**:
   * Penggunaan Subresource Integrity (`integrity` & `crossorigin`) pada CDN Bootstrap 5.3.
   * Pengujian otomatis berbasis Pest memastikan seluruh rute publik merespons dengan aman dan konsisten.

---

## 🚨 Melaporkan Celah Keamanan (Reporting a Vulnerability)

Jika Anda menemukan kerentanan atau celah keamanan (*security vulnerability*) pada website ini:

> [!CAUTION]
> **JANGAN** membuat laporan publik melalui GitHub Issues terbuka demi melindungi keamanan pengguna dan reputasi layanan.

Silakan kirimkan laporan celah keamanan secara privat dan bertanggung jawab (*Responsible Disclosure*) melalui:

* **Email Penanggung Jawab Keamanan**: `ardhikayanuar58@gmail.com`
* **Subjek Email**: `[SECURITY VULNERABILITY] - P2JAPSI Web`

### Informasi yang Wajib Disertakan:
1. Deskripsi mendalam mengenai celah keamanan yang ditemukan.
2. Langkah-langkah detail atau *proof-of-concept (PoC)* untuk mereproduksi masalah.
3. Estimasi potensi dampak terhadap privasi pengunjung atau keamanan aplikasi.

Tim pengembang akan merespons laporan dalam waktu **1x24 jam** dan segera merilis perbaikan (*patch*).

---

Terima kasih atas kerja sama Anda dalam menjaga keamanan dan kepercayaan layanan psikologi digital di Indonesia.
**Yanuar Ardhika Rahmadhani Ubaidillah (@ardhikaxx)**
