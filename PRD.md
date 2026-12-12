# PRODUCT REQUIREMENT DOCUMENT (PRD)
## Web Portal Resmi & Sistem Manajemen Konten (CMS)
**PT. ANDRIAN JAYA ABADI — PERUSAHAAN JASA KESELAMATAN & KESEHATAN KERJA (PJK3)**

---

## 1. Informasi Dokumen & Metadata

| Atribut | Detail |
|---|---|
| **Judul Proyek** | Sistem Informasi Web Portal & CMS Terpadu PT. Andrian Jaya Abadi |
| **Klien / Organisasi** | PT. Andrian Jaya Abadi (PJK3 Cilegon, Banten) |
| **Versi Dokumen** | v2.0 (Post-Development Final Specification) |
| **Status** | *Approved & Implemented* |
| **Penyusun** | Tim Pengembangan Sistem Informasi Antigravity / Google Deepmind |
| **Target Rilis** | Q1 2026 / Siap Produksi |

---

## 2. Latar Belakang & Tujuan Proyek

### 2.1 Latar Belakang Bisnis
PT. Andrian Jaya Abadi adalah Badan Usaha Jasa Keselamatan dan Kesehatan Kerja (PJK3) resmi berbadan hukum yang didirikan pada **25 Februari 2021** dan berbasis di Kota Cilegon, Banten. Perusahaan melayani berbagai sektor industri berat, petrokimia, kelistrikan, pergudangan, perhotelan, hingga fasilitas medis dalam pengujian, inspeksi, dan sertifikasi K3.

Sebelumnya, profil perusahaan hanya berupa berkas cetak/PDF dan website statis satu halaman tanpa sistem manajemen konten mandiri. Seiring bertambahnya portofolio yang mencapai **39 Perusahaan Rekanan Resmi**, bertambahnya lisensi keahlian personel (AK3 PTP, PAPA, Elevator/Eskalator, PUBT, Kebakaran Kelas A-D, K3 Listrik, dan NDT Level II), serta kebutuhan publikasi kegiatan lapangan secara berkala, diperlukan sistem portal dinamis terintegrasi yang dapat diperbarui secara mandiri melalui **Menu Admin Panel**.

### 2.2 Tujuan Pengembangan (Objectives)
1. **Membangun Kredibilitas & Trust Industri:** Memvisualisasikan legalitas resmi (NIB, Kemenkumham, WLKP, KTA PPIK3 RUI, KTA KADIN) dan sertifikat personel berlisensi Kementerian Ketenagakerjaan RI secara transparan kepada klien industri.
2. **Manajemen Konten Mandiri (Self-Service CMS):** Memungkinkan staf administrator memperbarui artikel berita, mengunggah foto dan video kegiatan, menambah dokumen scan, mengunggah sertifikat, dan memperbarui daftar rekanan tanpa menyentuh kode program.
3. **Penyajian 39 Perusahaan Rekanan:** Menyediakan direktori mitra industri terkemuka dengan pencarian instan agar calon klien dapat memvalidasi rekam jejak perusahaan.
4. **Zero-Configuration & Portabilitas Maksimal:** Memastikan sistem dapat berjalan secara lokal tanpa setup rumit, serta siap dipindahkan ke shared hosting murah (cPanel) maupun VPS tanpa konfigurasi server database terpisah.

---

## 3. Profil Pengguna (User Personas)

```mermaid
flowchart TD
    subgraph Pengguna Sistem
        A["<b>Industrial Client / Procurement</b><br>Manajer Pabrik, HSE Officer, HRD"]
        B["<b>Auditor & Regulator</b><br>Kemnaker RI, Pengawas Disnaker, Asosiasi"]
        C["<b>Internal Admin</b><br>Manajemen & Staf Administrasi PT. AJA"]
    end

    A -->|Mencari layanan, periksa rekanan, kontak via WA| P["<b>Web Portal Publik</b><br>(index.php, berita.php, galeri)"]
    B -->|Verifikasi legalitas, izin riksa uji, lisensi personel| P
    C -->|Kelola postingan berita, upload berkas, sertifikat, data klien| D["<b>Admin Panel Terproteksi</b><br>(/admin/...)"]
```

---

## 4. Arsitektur Teknologi (Technology Stack)

Sistem dirancang dengan arsitektur **Lightweight Modular Monolith** berbasis PHP Native modern dan SQLite PDO:

```mermaid
flowchart LR
    subgraph Frontend Client
        HTML["HTML5 Semantic"]
        CSS["Tailwind CSS 3.x (JIT)"]
        JS["Vanilla JS (ES6+)"]
        FONTS["Google Fonts (DM Sans, Manrope)"]
    end

    subgraph Application Layer
        AUTH["Auth & Session Guard (CSRF, Ob_start)"]
        ROUTER["Modular Page Controllers (admin/, public)"]
        HELPERS["Upload Handlers, Sanitizers, Embed Converters"]
    end

    subgraph Data & Storage Layer
        SQLITE[("SQLite 3 Database<br>(WAL Mode Enabled)")]
        FS["File Storage Directory<br>(assets/uploads/...)"]
    end

    Frontend Client --> Application Layer
    Application Layer --> Data & Storage Layer
```

### 4.1 Spesifikasi Lengkap Komponen Teknologi

| Komponen | Teknologi Terpilih | Alasan Pemilihan & Keunggulan |
|---|---|---|
| **Bahasa Pemrograman** | **PHP 8.4+ (Native MVC Pattern)** | Performa sangat cepat, memori rendah (<10MB), tidak bergantung dependensi berat (npm/vendor bloat), kompatibel 100% dengan hosting cPanel Indonesia (Niagahoster, DomaiNesia, IDCloudHost, Hostinger) maupun Docker. |
| **Database Engine** | **SQLite 3 via PHP PDO** | *Zero-configuration*. Seluruh database disimpan dalam satu berkas `data/database.sqlite`. Tidak memerlukan instalasi server MySQL/PostgreSQL terpisah. Backup data cukup dengan menyalin satu berkas. Menggunakan mode WAL (*Write-Ahead Logging*) untuk konkurensi tinggi. |
| **Styling & UI Framework** | **Tailwind CSS 3.4+** | Utilitas modern tanpa stylesheet raksasa. Menghasilkan desain responsif, elegan, dan konsisten dengan palet warna korporat (*Navy Blue #111b55*, *Brand Blue #1675b9*, dan *Orange #f59a23*). |
| **Typography** | **Google Fonts (DM Sans & Manrope)** | *Manrope* untuk heading korporat berbobot tegas; *DM Sans* untuk keterbacaan teks deskriptif dan tabel data. |
| **JavaScript Client** | **Vanilla JavaScript (ES6+)** | Tanpa dependensi React/Vue/jQuery. Mengatur *instant real-time search*, modal *Lightbox zoom*, *video player embed*, *image upload live preview*, dan *scroll reveal animations* dengan ukuran aset 0 KB external runtime. |
| **Media & Berkas** | **Local File System Partitioning** | Berkas upload dipartisi ke subfolder terpisah (`assets/uploads/{berita,galeri,dokumen,sertifikat,rekanan}/`) dengan enkripsi nama berbasis *timestamp* dan *random hex* unik untuk mencegah tabrakan nama dan *browser cache stale*. |
| **Server Runtime** | **PHP Built-in Server / Apache / Nginx** | Berjalan instan dengan `php -S localhost:8000` di lingkungan lokal pengembang. |

---

## 5. Skema Database & Kamus Data (Data Dictionary)

Sistem menggunakan 7 tabel relasional yang diinisialisasi dan di-seed secara otomatis melalui `config/database.php`:

```mermaid
erDiagram
    USERS ||--o{ BERITA : "menulis"
    USERS {
        int id PK
        string username
        string password
        string name
        string email
        string role
        datetime created_at
    }
    BERITA {
        int id PK
        string title
        string slug UK
        string category
        string author
        string excerpt
        text content
        string image
        string status
        int views
        datetime created_at
    }
    GALERI {
        int id PK
        string title
        string type
        string category
        string media_url
        string thumbnail
        text description
        date date_taken
        datetime created_at
    }
    DOKUMEN {
        int id PK
        string title
        string category
        string tag
        string doc_number
        string file_path
        int page_number
        text description
        datetime created_at
    }
    SERTIFIKAT {
        int id PK
        string title
        string holder_name
        string cert_type
        string cert_number
        string issuer
        date issue_date
        date valid_until
        string file_path
        string status
        datetime created_at
    }
    REKANAN {
        int id PK
        string name
        string logo
        string industry
        text description
        string website
        int featured
        datetime created_at
    }
    PENGATURAN {
        string key PK
        text value
    }
```

---

## 6. Rincian Modul & Fitur Fungsional

### 6.1 Modul Portal Publik (Frontend)
1. **Header & Navigasi Responsif:**
   - Logo korporat dan identitas PJK3.
   - Menu navigasi cepat: Tentang, Kompetensi, Rekanan, Berita, Galeri, Dokumen, Sertifikat, Kontak.
   - Tombol shortcut **Admin Panel** berikon kunci serta CTA langsung WhatsApp.
2. **Hero Section Dinamis:**
   - Banner gradien *Navy-Orange* khas K3, slogan korporat, pratinjau buku profil, dan tanggal berdiri (25 Februari 2021).
3. **Bidang Kompetensi (8 Pilar Spesialisasi):**
   - AK3 Pesawat Tenaga & Produksi (PTP) — Permenaker No. 38/2016
   - AK3 Elevator & Eskalator — Permenaker No. 6/2017
   - AK3 Pesawat Angkat & Angkut (PAPA) — Permenaker No. 8/2020
   - AK3 Pesawat Uap & Bejana Tekan (PUBT) — Permenaker No. 37/2016
   - K3 Penanggulangan Kebakaran (Kelas A, B Koordinator, C Regu, D Petugas Peran)
   - K3 Kelistrikan & Penyalur Petir
   - NDT (Non-Destructive Testing) Level II (MT & PT)
   - AK3 Umum & Sertifikasi CSMS (Contractor Safety Management System)
4. **Daftar 39 Perusahaan Rekanan:**
   - Menampilkan portofolio 39 perusahaan lengkap dengan nama, sektor industri, lingkup uji K3, dan tautan website resmi.
   - Dilengkapi **Pencarian Real-Time (Live Search)** berbasis JavaScript tanpa reload halaman.
5. **Berita & Artikel K3 Terkini:**
   - Kartu 3 artikel terbaru di beranda dengan kategori, tanggal format Indonesia, jumlah views, dan tombol baca selengkapnya.
   - Halaman arsip mandiri [berita.php](file:///d:/Koding%20pc%20lain/PT_Andrian_Jaya_Abadi_Website/berita.php) dengan pencarian kata kunci dan filter kategori.
   - Halaman artikel detail [berita-detail.php](file:///d:/Koding%20pc%20lain/PT_Andrian_Jaya_Abadi_Website/berita-detail.php) dengan *view counter auto-increment*, artikel rekomendasi samping, dan tombol konsultasi WhatsApp dinamis sesuai judul artikel.
6. **Galeri Dokumentasi Foto & Video Kegiatan:**
   - Tab filter instan (*Semua*, *Foto*, *Video*).
   - Modal *Lightbox zoom* untuk pratinjau gambar beresolusi tinggi.
   - Modal *Embedded Video Player* yang mendukung video berkas MP4 lokal maupun link video YouTube secara otomatis.
7. **Pindaian Dokumen Legalitas (19 Berkas Resmi):**
   - Pratinjau visual akta notaris, NIB, WLKP, NPWP, PKP, BPJS, KTA KADIN, KTA PJK3 (PPIK3 RUI), Sertifikat CSMS PLN IP, dan Sertifikat Rekanan PGAS Solution.
   - Filter tab kategori (*Legalitas*, *Administrasi*, *Sertifikasi*).
8. **Lisensi & Sertifikat Personel Ahli K3 (15 Lisensi):**
   - Menampilkan kualifikasi resmi personel lengkap dengan nomor registrasi/SK Kemnaker, nama pemegang lisensi, lembaga penerbit, masa berlaku, dan status keaktifan.
9. **Struktur Organisasi:**
   - Bagan visual susunan manajemen dari Direktur (*Noldi Andrian, S.Kom*), HRD (*Dina Septia Rizki, SE*), dan para Ahli K3 spesialis.
10. **Kontak & Lokasi Kantor:**
    - Alamat Kantor Pusat (Link Bebulak Timur, Kebon Dalem, Purwakarta, Cilegon).
    - Alamat Kantor Cabang (Perumahan Chrysant Resinden Blok A14, Sukmajaya, Jombang, Cilegon).
    - Integrasi tautan petunjuk Google Maps, panggilan telepon, email, dan tombol mengambang WhatsApp (*floating button*).

---

### 6.2 Modul Admin Panel (Backend CMS)

```mermaid
flowchart TD
    L["<b>Halaman Login</b><br>(/admin/login.php)"] -->|Autentikasi Valid| D["<b>Dashboard Admin</b><br>(/admin/index.php)"]
    D --> B["<b>Post Berita</b><br>(/admin/berita.php)"]
    D --> G["<b>Galeri Foto & Video</b><br>(/admin/galeri.php)"]
    D --> DK["<b>Dokumen Scan</b><br>(/admin/dokumen.php)"]
    D --> S["<b>Upload Sertifikat</b><br>(/admin/sertifikat.php)"]
    D --> R["<b>Perusahaan Rekanan</b><br>(/admin/rekanan.php)"]
    D --> P["<b>Pengaturan Akun & Kontak</b><br>(/admin/pengaturan.php)"]
```

1. **Autentikasi & Keamanan:**
   - Proteksi sesi otomatis: pengguna tanpa login yang membuka file `/admin/*.php` langsung dialihkan ke `login.php`.
   - Token CSRF unik pada setiap formulir pengiriman data.
   - Enkripsi kata sandi menggunakan standar industri `password_hash()` BCRYPT.
2. **Dashboard Statistik:**
   - Menghitung ringkasan data aktual (*Total Berita*, *Total Galeri*, *Total Dokumen*, *Total Sertifikat*, *Total Rekanan*).
   - Bilah alat aksi cepat (*Quick Action Bar*) untuk menambahkan konten dalam 1 klik.
3. **Manajemen Berita (CRUD):**
   - Tambah, edit, hapus berita dengan *auto-slug generator* dan upload thumbnail.
4. **Manajemen Galeri (CRUD):**
   - Pemisahan input upload berkas yang aman antara foto (`foto_file`) dan video (`video_file`).
   - Fitur **Live Image Preview** di browser sebelum disimpan.
   - Konversi otomatis link YouTube reguler menjadi tautan *embed player*.
5. **Manajemen Dokumen Scan (CRUD):**
   - Mengunggah berkas scan dalam format JPG/PNG maupun dokumen PDF resmi multi-halaman.
6. **Manajemen Sertifikat Personel (CRUD):**
   - Input nama personel, jenis kompetensi, nomor registrasi SK Kemnaker, tanggal terbit, masa berlaku hingga, dan status (*Aktif / Perpanjangan*).
7. **Manajemen Perusahaan Rekanan (CRUD):**
   - Input nama mitra, sektor industri, lingkup kerjasama K3, tautan situs web, dan upload logo.
8. **Pengaturan Akun & Kontak:**
   - Penggantian kata sandi admin dan nama profil.
   - Konfigurasi nomor telepon, nomor WhatsApp, email, dan alamat kantor pusat/cabang yang otomatis tersinkronisasi ke seluruh bagian website publik.
9. **Pengaturan Navigasi Navbar & Visibilitas Menu:**
   - Pemilihan mode tata letak: *Mode Dikelompokkan (Grouped Dropdowns)* agar header rapi dan tidak berdesakan, atau *Mode Flat Horizontal*.
   - Kontrol visibilitas mandiri (*Show/Hide Toggle*) untuk setiap menu (`Tentang`, `Layanan`, `RFQ`, `Rekanan`, `Berita`, `Galeri`, `Dokumen`, `Sertifikat`, `Kontak`) serta tombol aksi kanan (`Minta Penawaran`, `Admin Panel`, `WhatsApp`).
10. **Manajemen Logo & Identitas Visual Terpusat:**
    - Pengunggahan berkas logo baru (PNG/WEBP/SVG/JPG) dengan batas ukuran hingga 10MB.
    - Sinkronisasi instan ke seluruh bagian sistem: Header Navbar Website, Footer, Favicon Tab Browser, Halaman Login Administrator (`admin/login.php`), serta Sidebar Panel Admin.
    - Dilengkapi *Live Mockup Previews* (latar terang & latar gelap) sebelum disimpan dan tombol *Reset to Default*.
11. **Manajemen Berkas PDF Company Profile:**
    - Pengunggahan dokumen PDF profil perusahaan resmi langsung melalui tab *PDF Company Profile* (`admin/pengaturan.php?tab=pdf`) dengan batas ukuran hingga 50MB.
    - Sinkronisasi otomatis ke tombol *Unduh Company Profile (PDF)* pada section *Tentang Perusahaan* dan *Dokumen Legalitas* di beranda.
    - Menampilkan metadata ukuran file, tanggal perbaruan, dan tautan pratinjau dokumen.
12. **Pengaturan Tata Letak & Perataan Teks Konten (Text Alignment CMS):**
    - Konfigurasi perataan teks mandiri (*Left*, *Justify / Rata Kanan-Kiri*, *Right*, *Center*) untuk:
      - Paragraf deskripsi profil pada section **Tentang Perusahaan** (`#tentang`).
      - Cuplikan/ringkasan artikel pada **Kartu Berita** di beranda dan arsip `berita.php`.
      - Paragraf lengkap pembaca artikel pada halaman **Detail Berita** (`berita-detail.php`).
    - Dilengkapi **Live Interactive Previews** di Admin Panel yang seketika berubah saat radio opsi perataan dipilih oleh admin.
12. **Optimasi Mesin Pencari & Menu SEO (Search Engine Optimization CMS):**
    - Akses halaman mandiri [admin/seo.php](file:///d:/Koding%20pc%20lain/PT_Andrian_Jaya_Abadi_Website/admin/seo.php) dari bilah navigasi samping.
    - **Google SERP Simulator:** Menampilkan pratinjau kartu pencarian Google secara instan saat mengisi *Meta Title Tag* (rekomendasi 50-60 karakter) dan *Meta Description* (rekomendasi 140-160 karakter).
    - **Open Graph & WhatsApp Card Simulator:** Menentukan metadata berbagi media sosial (`og:title`, `og:description`, `og:image`) dengan pratinjau visual dan fitur upload gambar kartu share.
    - **Integrasi Webmaster:** Bidang isian untuk token *Google Search Console* (`google-site-verification`) dan ID pelacakan *Google Analytics 4 (GA4)* (`G-XXXXXXXXXX`).
    - **Peta Situs & Bot Crawler:** Generator otomatis berkas `/sitemap.xml` yang memetakan seluruh indeks halaman web publik & artikel terbit, serta editor interaktif untuk berkas `/robots.txt`.

---

## 7. Persyaratan Non-Fungsional (Non-Functional Requirements)

### 7.1 Keamanan (Security)
- **CSRF Token:** Semua operasi mutasi database (`POST` dan `DELETE`) divalidasi dengan token kriptografi `hash_equals()`.
- **Prepared Statements (SQL Injection Prevention):** Seluruh query SQL dieksekusi dengan PDO *parameterized binding*.
- **XSS Sanitization:** Seluruh output dinamis dari pengguna diescape menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Upload Validation:** Memeriksa ekstensi yang diizinkan (JPG, PNG, WEBP, PDF, MP4), batas ukuran maksimal (50MB), dan menyimpan file dengan nama acak aman (*random hex*).
- **Session Security:** Cookie sesi disetel dengan flag `httponly=true` dan `samesite=Lax`.

### 7.2 Performa & Kecepatan (Performance)
- **Waktu Muat (Load Time):** < 0.8 detik pada koneksi internet standar karena tidak memerlukan query database eksternal jarak jauh.
- **SQLite WAL Mode:** Mode *Write-Ahead Logging* memungkinkan proses pembacaan (*SELECT*) berjalan bersamaan tanpa terhambat operasi penulisan (*INSERT/UPDATE*).
- **Lazy Loading:** Seluruh gambar dokumen dan artikel di frontend menggunakan atribut bawaan `loading="lazy"`.

### 7.3 Kompatibilitas & Portabilitas (Portability)
- **Cross-Browser:** Berfungsi optimal di Chrome, Firefox, Edge, Safari, dan peramban mobile (iOS/Android).
- **Zero Configuration Deployment:** Menghapus kebutuhan impor manual file `.sql` — database SQLite akan otomatis dibuat dan di-seed dengan data lengkap saat pertama kali dijalankan.

---

## 8. Panduan Pengoperasian & Deployment

### 8.1 Menjalankan di Lingkungan Lokal (Localhost)
1. Buka terminal di folder proyek:
   ```powershell
   cd "d:\Koding pc lain\PT_Andrian_Jaya_Abadi_Website"
   ```
2. Jalankan server lokal PHP:
   ```powershell
   php -S localhost:8000
   ```
3. Akses melalui browser:
   - **Website Publik:** `http://localhost:8000`
   - **Admin Panel:** `http://localhost:8000/admin/login.php`
   - **Kredensial Default:** Username: `admin` | Password: `admin123`

### 8.2 Deployment ke Hosting Publik (cPanel / Apache / Nginx)
1. Kompres seluruh folder proyek menjadi format `.zip`.
2. Unggah berkas `.zip` ke folder `public_html` di cPanel atau root web server.
3. Ekstrak berkas. Pastikan direktori `data/` dan `assets/uploads/` memiliki izin tulis (*write permission* 755 atau 775).
4. Website dan Admin Panel langsung aktif tanpa perlu membuat database MySQL terpisah.

---

## 9. Rencana Pengembangan Selanjutnya (Future Roadmap)

| Fase | Target Fitur | Estimasi Implementasi | Status |
|---|---|---|---|
| **Fase 1** | Web portal interaktif, Admin Panel CMS, 39 Rekanan dengan Real-time Search, Post Berita, Galeri Foto/Video (Lightbox & Video Player), Dokumen Scan, dan Sertifikat Ahli K3. | Q1 2026 | **Selesai (Production Ready)** |
| **Fase 2** | Formulir Permohonan Riksa Uji K3 Online (*Request for Quotation / RFQ*), generator tiket unik (`RFQ-YYYYMMDD-XXXX`), integrasi pre-filled WhatsApp, dan Panel Manajemen Inkuiri Admin (`admin/rfq.php`). | Q1 2026 | **Selesai (Production Ready)** |
| **Fase 3** | Portal Klien Mandiri (*Client Inspection Portal*) untuk mengunduh Laporan Hasil Uji (LHU) dan Surat Keterangan K3 berbasis QR-Code Verification. | Q3 2026 | *Planned* |
