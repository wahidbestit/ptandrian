# PANDUAN PENGEMBANGAN & PENGGUNAAN WEBSITE PT. ANDRIAN JAYA ABADI (PJK3)

Website resmi **PT. Andrian Jaya Abadi** kini telah dikembangkan menjadi sistem website dinamis lengkap dengan **Admin Panel Terintegrasi**, **Post Berita K3**, **Upload Galeri (Foto & Video)**, **Dokumen Scan (Legalitas & Administrasi)**, **Upload Sertifikat Personel & Ahli K3**, serta **Daftar Perusahaan Rekanan**.

---

## 🚀 Cara Menjalankan Website Secara Lokal

Anda dapat langsung menjalankan website ini menggunakan server bawaan PHP tanpa perlu instalasi database MySQL manual karena sudah menggunakan **SQLite PDO otomatis**:

1. Buka terminal (PowerShell / Command Prompt) di folder proyek:
   ```bash
   cd "d:\Koding pc lain\PT_Andrian_Jaya_Abadi_Website"
   ```
2. Jalankan perintah server lokal PHP:
   ```bash
   php -S localhost:8000
   ```
3. Buka peramban (browser) dan akses:
   - **Halaman Website Utama:** [http://localhost:8000](http://localhost:8000)
   - **Panel Masuk Admin:** [http://localhost:8000/admin](http://localhost:8000/admin)

---

## 🔐 Akun Masuk Administrator Default

- **URL Login Admin:** `http://localhost:8000/admin/login.php`
- **Username:** `admin`
- **Password:** `admin123`

*(Kata sandi dan profil admin dapat langsung diubah sewaktu-waktu melalui menu **Pengaturan Akun** di Admin Panel).*

---

## 🛠️ Ringkasan Fitur-Fitur yang Telah Dikembangkan

### 1. Menu Admin Panel (`/admin`)
- **Dashboard Ringkasan:** Statistik jumlah berita, galeri, dokumen scan, sertifikat, dan rekanan.
- **Aksi Cepat:** Tombol cepat untuk menambah data baru.
- **Pratinjau Aktivitas:** Daftar berita dan dokumentasi kegiatan terbaru.
- **Keamanan:** Dilengkapi enkripsi kata sandi `password_hash()`, proteksi sesi, dan validasi token CSRF.

### 2. Post Berita & Artikel K3 (`/admin/berita.php`)
- **Manajemen Artikel:** Tambah, edit, dan hapus artikel berita.
- **Fitur Lengkap:** Judul, slug otomatis SEO-friendly, kategori (Regulasi K3, Inspeksi Teknis, Manajemen K3, dll), nama penulis, ringkasan (excerpt), isi artikel lengkap, dan upload gambar thumbnail.
- **Status Publikasi:** Pilihan status `published` (aktif tampil) atau `draft` (simpan sementara).
- **Tampilan Publik:** Halaman arsip berita (`berita.php`) dan halaman baca artikel lengkap (`berita-detail.php?id=...`) dengan tombol konsultasi WhatsApp.

### 3. Upload Galeri Foto dan Video Kegiatan (`/admin/galeri.php`)
- **Dua Tipe Media:**
  - **Foto Kegiatan:** Upload berkas foto (JPG, PNG, WEBP).
  - **Video Dokumentasi:** Bisa upload berkas video (MP4/WEBM) ATAU memasukkan link YouTube/embed secara langsung.
- **Kategori & Tanggal:** Pilihan kategori kegiatan (Inspeksi & Uji, Pelatihan K3, NDT, Kelistrikan, dll) dan tanggal kegiatan.
- **Tampilan Publik:** Tab filter interaktif di beranda (Semua, Foto, Video), pratinjau modal Lightbox untuk foto, dan modal video player untuk video.

### 4. Tambah & Upload Dokumen Scan (`/admin/dokumen.php`)
- **Manajemen Pindaian:** Upload dokumen scan berkas legalitas, izin usaha, NIB, akta notaris, dan administrasi perusahaan.
- **Format Berkas:** Mendukung berkas gambar (JPG, PNG) dan dokumen PDF resmi.
- **Data Pendukung:** Kategori (Legalitas, Administrasi), label tag, nomor dokumen/SK, nomor halaman, dan keterangan.
- **Tampilan Publik:** Filter tab kategori dan modal zoom pratinjau dokumen beresolusi tinggi.

### 5. Upload Sertifikat & Lisensi Personel (`/admin/sertifikat.php`)
- **Kualifikasi Personel:** Upload sertifikat Ahli K3 (AK3 PTP, AK3 Elevator/Eskalator, AK3 Umum, AK3 Listrik, NDT, Teknisi Listrik, CSMS).
- **Informasi Lisensi:** Nama pemegang sertifikat, nomor registrasi/SK Kemnaker, lembaga penerbit (Kemnaker RI / BNSP), tanggal terbit, masa berlaku, dan status keaktifan.
- **Tampilan Publik:** Kartu sertifikat profesional pada beranda dengan tombol verifikasi dan pratinjau pindaian dokumen.

### 6. DAFTAR PERUSAHAAN REKANAN (`/admin/rekanan.php`)
- **Portofolio Klien:** Menampilkan perusahaan-perusahaan mitra industri terkemuka (PT Krakatau Steel, PT Chandra Asri, PT Krakatau Posco, PT Nippon Shokubai, PT Asahimas Chemical, PT Pelindo, dll).
- **Pengelolaan Rekanan:** Tambah nama perusahaan rekanan, sektor industri, lingkup kerjasama riksa uji K3, tautan website, dan logo perusahaan.
- **Tampilan Publik:** Showcase daftar mitra rekanan di beranda dengan kartu interaktif dan tautan ke profil perusahaan.

### 7. Pengaturan Sistem, Logo & Visibilitas Navbar (`/admin/pengaturan.php`)
- **Ubah Logo Website & Halaman Login (`?tab=logo`):**
  - **Upload Logo Terpusat:** Admin dapat mengunggah berkas logo baru (PNG transparan, WEBP, SVG, JPG) dengan batas ukuran hingga 10MB.
  - **Sinkronisasi Otomatis Seluruh Sistem:** Logo yang diunggah seketika diterapkan ke:
    1. *Header Navbar Website Publik*
    2. *Footer Website*
    3. *Favicon Tab Browser*
    4. *Halaman Login Administrator (`admin/login.php`)*
    5. *Sidebar Panel Admin*
    6. *Halaman Berita & Artikel Lengkap*
  - **Live Mockup Preview:** Pratinjau langsung tampilan logo di latar terang (*Header Web*) dan latar gelap (*Halaman Login*) sebelum disimpan.
  - **Fitur Reset ke Default:** Kemudahan untuk mengembalikan logo ke berkas bawaan resmi PT. Andrian Jaya Abadi hanya dalam 1 klik.
- **Ubah Berkas PDF Company Profile (`?tab=pdf`):**
  - **Upload Dokumen Resmi:** Admin dapat mengunggah berkas PDF Company Profile terbaru langsung dari Admin Panel (mendukung berkas hingga 50MB).
  - **Sinkronisasi Tombol Unduh Beranda:** Seluruh tombol unduh di halaman utama (bagian *Tentang Perusahaan* dan *Dokumen Legalitas*) otomatis mengunduh berkas PDF yang baru diunggah.
  - **Informasi Dokumen Lengkap:** Menampilkan nama berkas aktif, ukuran file (MB), tanggal pembaruan terakhir, dan tautan langsung untuk meninjau/mengunduh dokumen.
  - **Tombol Reset:** Kemudahan untuk mengembalikan ke berkas PDF bawaan resmi perusahaan hanya dengan 1 klik.
- **Navigasi Navbar & Visibilitas Menu (`?tab=navbar`):**
  - **Pilihan Mode Tampilan:**
    - *Mode Dikelompokkan (Grouped Dropdowns - Default):* Mengelompokkan 9 menu menjadi 4–5 kategori utama (**Profil & Legalitas ▾**, **Layanan & RFQ ▾**, **Rekanan**, **Publikasi & Galeri ▾**, **Kontak**), sehingga navbar di layar laptop sangat rapi, tidak berdesakan, dan mewah.
    - *Mode Tautan Sejajar (Flat Horizontal):* Menampilkan menu secara mendatar (hanya menu yang dicentang aktif).
  - **Atur Sembunyikan Menu:** Cukup centang atau hilangkan tanda centang untuk menampilkan atau menyembunyikan menu publik manapun:
    - *Tentang Perusahaan*, *Kompetensi Layanan*, *Permohonan RFQ*, *Perusahaan Rekanan*, *Berita K3*, *Galeri Foto/Video*, *Dokumen Scan*, *Sertifikat Ahli*, *Kontak Kantor*.
  - **Atur Tombol Aksi Kanan:** Bisa mengaktifkan/menonaktifkan tombol *Minta Penawaran*, *Admin Panel*, dan *WhatsApp*.
  - Dilengkapi tombol preset cepat: **"Pilih Semua"** dan **"Sederhana"**.
- **Tata Letak & Perataan Teks (`?tab=text`):**
  - **Perataan Teks "Tentang Perusahaan":** Mengatur perataan teks untuk paragraf pengantar profil PT. Andrian Jaya Abadi di halaman Beranda (`text-left`, `text-justify` / rata kanan-kiri, `text-right`, `text-center`).
  - **Perataan Teks "Ringkasan Berita":** Mengatur perataan teks untuk cuplikan atau deskripsi singkat pada kartu artikel berita di halaman Beranda dan arsip `berita.php`.
  - **Perataan Teks "Isi Lengkap Artikel Berita":** Mengatur perataan teks untuk seluruh paragraf bacaan artikel di halaman pembaca detail `berita-detail.php`.
  - **Live Interactive Preview:** Setiap pilihan dilengkapi kotak pratinjau teks interaktif (*real-time preview*) yang langsung memperlihatkan hasil perataan sebelum disimpan.
- **Kontak Perusahaan (`?tab=company`):** Perbarui nomor telepon, nomor WhatsApp, email kantor, alamat kantor pusat Cilegon, alamat kantor cabang, dan tautan Google Maps secara terpusat.
- **Akun Administrator (`?tab=account`):** Ubah nama profil, username, dan kata sandi login admin.

### 8. Fitur Fase 2: Permohonan Riksa Uji & Penawaran K3 Online (RFQ) (`/admin/rfq.php` & `#rfq`)
- **Formulir Pengajuan Klien (Front-End):**
  - Klien dapat mengajukan permohonan riksa uji peralatan K3 secara mandiri melalui formulir online interaktif di beranda (`index.php#rfq`).
  - Input lengkap: Nama Perusahaan, Nama PIC, No. WhatsApp/Telepon, Email, Lokasi Fasilitas/Pabrik, Pilihan Bidang Layanan K3 (PTP, PAPA, PUBT, Elevator/Eskalator, Kebakaran, Listrik & Petir, NDT Level II, CSMS & SMK3), Estimasi Jumlah Unit/Alat, Rencana Tanggal, dan Catatan Kebutuhan.
  - **Penerbitan Nomor Tiket Otomatis:** Sistem secara instan menghasilkan tiket unik berformat `RFQ-YYYYMMDD-XXXX` (contoh: `RFQ-20261117-D82A`).
  - **Integrasi Langsung WhatsApp:** Seketika setelah pengajuan berhasil, modal pop-up interaktif menampilkan nomor tiket resmi dan tombol **"Konfirmasi via WhatsApp"** dengan pesan terstruktur otomatis ke nomor operasional PT. Andrian Jaya Abadi.
- **Manajemen Inkuiri Admin (`admin/rfq.php`):**
  - Dashboard statistik inkuiri dengan badge notifikasi permohonan `Baru` yang berkedip di sidebar.
  - Filter status: `Semua`, `Baru`, `Diproses`, `Selesai`, `Dibatalkan`.
  - Pencarian fleksibel berdasarkan nomor tiket, nama perusahaan, PIC, atau bidang layanan.
  - Modal detail permohonan lengkap dengan catatan internal admin (*internal notes*) dan pembaruan status.
  - Tombol **1-Click WhatsApp Reply** untuk langsung membalas PIC calon klien dengan pesan sapaan otomatis.

### 9. Optimasi Mesin Pencari & Menu SEO (`/admin/seo.php`)
- **Akses Menu:** Dapat diakses langsung melalui bilah menu samping (Sidebar) Admin pada bagian *Konfigurasi -> Optimasi SEO* atau melalui tab di Pengaturan Sistem.
- **Simulasi SERP Google Real-Time:** Kotak pratinjau yang mensimulasikan hasil pencarian Google secara *live* saat admin mengetik Judul Halaman dan Deskripsi Penelusuran, lengkap dengan penghitung karakter optimal (50–60 karakter untuk judul, 140–160 karakter untuk deskripsi).
- **Meta Tag Utama & Kanonikal:**
  - *Meta Title Tag* & *Meta Description*.
  - *Meta Keywords* (kata kunci K3 industri).
  - *Canonical URL* untuk mencegah duplikasi konten di mesin pencari.
- **Open Graph & Simulasi Berbagi WhatsApp / Media Sosial:**
  - Menentukan judul (`og:title`), ringkasan (`og:description`), dan gambar thumbnail (`og:image`) saat link website dibagikan ke WhatsApp, LinkedIn, Facebook, atau Telegram.
  - Halaman baca berita ([berita-detail.php](file:///d:/Koding%20pc%20lain/PT_Andrian_Jaya_Abadi_Website/berita-detail.php)) otomatis menampilkan gambar dan judul spesifik artikel yang dibagikan.
  - Dilengkapi fitur upload berkas gambar thumbnail khusus media sosial.
- **Integrasi Webmaster & Analitik:**
  - Input kode verifikasi domain *Google Search Console* (`google-site-verification`).
  - Input ID pengukuran *Google Analytics 4 (GA4)* (`G-XXXXXXXXXX`) yang otomatis menyematkan script `gtag.js` di seluruh halaman publik.
- **Pengelolaan Peta Situs (Sitemap.xml) & Robots.txt:**
  - Generator sitemap XML otomatis yang memetakan seluruh tautan halaman utama, arsip berita, dan setiap artikel berita terbit.
  - Tombol aksi **"Perbarui Sitemap ⚡"** dan editor berkas `robots.txt` interaktif.

---

## 📁 Struktur Berkas Proyek

```
PT_Andrian_Jaya_Abadi_Website/
├── admin/                     # Direktori Admin Panel
│   ├── index.php              # Dashboard ringkasan + Inkuiri RFQ Terbaru
│   ├── login.php              # Halaman masuk admin
│   ├── logout.php             # Keluar sesi admin
│   ├── rfq.php                # Manajemen Inkuiri RFQ (Fase 2)
│   ├── berita.php             # CRUD Post Berita K3
│   ├── galeri.php             # CRUD Galeri Foto & Video
│   ├── dokumen.php            # CRUD Dokumen Scan
│   ├── sertifikat.php         # CRUD Upload Sertifikat Ahli
│   ├── rekanan.php            # CRUD Daftar Perusahaan Rekanan
│   ├── pengaturan.php         # Pengaturan akun & kontak
│   └── layout/                # Template header, sidebar, footer
├── assets/                    # Asset gambar, logo, dan file upload
│   ├── logo.png
│   ├── page-01.jpg .. page-28.jpg
│   └── uploads/               # Direktori penyimpanan berkas upload
│       ├── berita/
│       ├── galeri/
│       ├── dokumen/
│       ├── sertifikat/
│       └── rekanan/
├── config/                    # Konfigurasi sistem
│   ├── database.php           # Koneksi SQLite PDO & auto-seed
│   ├── auth.php               # Manajemen sesi & CSRF token
│   └── helpers.php            # Helper upload, slug, dan formatting
├── data/
│   └── database.sqlite        # Berkas database SQLite
├── index.php                  # Halaman website utama (Formulir RFQ Online)
├── rfq-submit.php             # Endpoint pengolahan RFQ & generator WhatsApp
├── berita.php                 # Halaman daftar semua berita
├── berita-detail.php          # Halaman baca detail artikel
├── company-profile-pt-andrian-jaya-abadi.pdf
└── PANDUAN_PENGGUNAAN.md
```
