<?php
/**
 * Database Connection & Auto-Migration for PT. Andrian Jaya Abadi
 * Uses SQLite PDO for portable, zero-configuration setup.
 */

define('DB_FILE', __DIR__ . '/../data/database.sqlite');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dbDir = dirname(DB_FILE);
        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0777, true);
        }

        $isNew = !file_exists(DB_FILE);
        
        $pdo = new PDO('sqlite:' . DB_FILE);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON;');
        $pdo->exec('PRAGMA journal_mode = WAL;');

        if ($isNew || filesize(DB_FILE) === 0) {
            initDatabase($pdo);
        }
    }
    return $pdo;
}

function initDatabase(PDO $pdo): void {
    // 1. Users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        name TEXT NOT NULL,
        email TEXT,
        role TEXT DEFAULT 'admin',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // 2. Berita (News / Blog)
    $pdo->exec("CREATE TABLE IF NOT EXISTS berita (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        slug TEXT UNIQUE NOT NULL,
        category TEXT NOT NULL,
        author TEXT NOT NULL,
        content TEXT NOT NULL,
        excerpt TEXT,
        image TEXT,
        status TEXT DEFAULT 'published',
        views INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // 3. Galeri (Foto & Video)
    $pdo->exec("CREATE TABLE IF NOT EXISTS galeri (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        type TEXT NOT NULL DEFAULT 'foto', -- 'foto' or 'video'
        category TEXT NOT NULL,
        media_url TEXT NOT NULL,
        thumbnail TEXT,
        description TEXT,
        date_taken DATE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // 4. Dokumen Scan
    $pdo->exec("CREATE TABLE IF NOT EXISTS dokumen (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        category TEXT NOT NULL DEFAULT 'legal', -- 'legal', 'company', 'other'
        tag TEXT NOT NULL DEFAULT 'Legalitas',
        doc_number TEXT,
        file_path TEXT NOT NULL,
        page_number INTEGER,
        description TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // 5. Sertifikat
    $pdo->exec("CREATE TABLE IF NOT EXISTS sertifikat (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        holder_name TEXT NOT NULL,
        cert_type TEXT NOT NULL,
        cert_number TEXT,
        issuer TEXT DEFAULT 'Kemnaker RI / BNSP',
        issue_date DATE,
        valid_until DATE,
        file_path TEXT NOT NULL,
        status TEXT DEFAULT 'Aktif',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // 6. Perusahaan Rekanan
    $pdo->exec("CREATE TABLE IF NOT EXISTS rekanan (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        logo TEXT,
        industry TEXT NOT NULL,
        description TEXT,
        website TEXT,
        featured INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // 7. Pengaturan Web
    $pdo->exec("CREATE TABLE IF NOT EXISTS pengaturan (
        key TEXT PRIMARY KEY,
        value TEXT
    );");

    // 8. Permohonan Riksa Uji / Penawaran Harga (Fase 2 - RFQ)
    $pdo->exec("CREATE TABLE IF NOT EXISTS permohonan_rfq (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        ticket_no TEXT UNIQUE NOT NULL,
        company_name TEXT NOT NULL,
        pic_name TEXT NOT NULL,
        phone TEXT NOT NULL,
        email TEXT,
        location TEXT,
        service_type TEXT NOT NULL,
        equipment_count TEXT,
        preferred_date DATE,
        notes TEXT,
        status TEXT DEFAULT 'Baru', -- 'Baru', 'Diproses', 'Selesai', 'Dibatalkan'
        admin_notes TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );");

    // Seed default admin
    $defaultPass = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO users (id, username, password, name, email, role) VALUES (1, 'admin', ?, 'Administrator Utama', 'admin@andrianjayaabadi.co.id', 'admin')");
    $stmt->execute([$defaultPass]);

    // Seed settings
    $settings = [
        'company_name' => 'PT. ANDRIAN JAYA ABADI',
        'tagline' => 'Perusahaan Jasa Keselamatan & Kesehatan Kerja (PJK3)',
        'phone' => '+62 859-2010-9443',
        'whatsapp' => '6285920109443',
        'email' => 'pt.andrianjayaabadi@gmail.com',
        'address_central' => 'Link Bebulak Timur RT. 01 RW. 11, Kebon Dalem, Purwakarta, Cilegon, Banten',
        'address_branch' => 'Perumahan Chrysant Resinden Blok A14 No. 6 & No. 28, RT. 002 RW. 007, Sukmajaya, Jombang, Cilegon, Banten',
        'maps_link' => 'https://www.google.com/maps/search/?api=1&query=Link+Bebulak+Timur+Kebon+Dalem+Purwakarta+Cilegon+Banten'
    ];
    $stmtSet = $pdo->prepare("INSERT OR REPLACE INTO pengaturan (key, value) VALUES (?, ?)");
    foreach ($settings as $k => $v) {
        $stmtSet->execute([$k, $v]);
    }

    // Seed initial documents from company profile
    $docs = [
        ['Akta Pendirian Notaris Ny. Nurlaelah, SH, MKn', 'legal', 'Legalitas', 'Akta No. 26 / 25 Feb 2021', 'assets/page-06.jpg', 6, 'Akta Notaris Pendirian PT. Andrian Jaya Abadi'],
        ['Izin Usaha SIUP (Surat Izin Usaha Perdagangan)', 'legal', 'Legalitas', '1220000310755', 'assets/page-06.jpg', 6, 'Izin Usaha Perdagangan BKPM & OSS'],
        ['Keputusan Menteri Hukum dan HAM RI (Kemenkumham)', 'legal', 'Legalitas', 'AHU-0012948.AH.01.01.TAHUN 2021', 'assets/page-06.jpg', 6, 'Pengesahan Badan Hukum Perseroan Terbatas'],
        ['Nomor Induk Berusaha (NIB) - Lembar 1', 'legal', 'Legalitas', '1220000310755', 'assets/page-07.jpg', 7, 'NIB Berbasis Risiko dari BKPM'],
        ['Nomor Induk Berusaha (NIB) - Lembar 2', 'legal', 'Legalitas', '1220000310755', 'assets/page-08.jpg', 8, 'Daftar KBLI Bidang Usaha Jasa K3 & Pemeriksaan'],
        ['Nomor Induk Berusaha (NIB) - Lembar 3', 'legal', 'Legalitas', '1220000310755', 'assets/page-09.jpg', 9, 'Lampiran Izin Usaha dan Komitmen Standar'],
        ['Nomor Induk Berusaha (NIB) - Lembar 4', 'legal', 'Legalitas', '1220000310755', 'assets/page-10.jpg', 10, 'Pengesahan KBLI Aktivitas Penunjang K3'],
        ['Wajib Lapor Ketenagakerjaan (WLKP) Online - Lembar 1', 'company', 'Administrasi', '42437.82143.20261101.0-001', 'assets/page-10.jpg', 10, 'Bukti Pelaporan Ketenagakerjaan di Perusahaan'],
        ['Wajib Lapor Ketenagakerjaan (WLKP) Online - Lembar 2', 'company', 'Administrasi', 'WLKP KEMNAKER LEMBAR 2', 'assets/page-11.jpg', 11, 'Status Hubungan Kerja & Jam Operasional'],
        ['Wajib Lapor Ketenagakerjaan (WLKP) Online - Lembar 3', 'company', 'Administrasi', 'WLKP KEMNAKER LEMBAR 3', 'assets/page-12.jpg', 12, 'Laporan Keadaan Ketenagakerjaan dan Fasilitas K3'],
        ['Surat Keterangan Terdaftar (SKT) Pajak', 'legal', 'Legalitas', 'S-1768KT/WPJ.08/KP.0403/2021', 'assets/page-13.jpg', 13, 'KPP Pratama Cilegon - Terdaftar Wajib Pajak'],
        ['Surat Pengukuhan Pengusaha Kena Pajak (PKP)', 'legal', 'Legalitas', 'S-180PKP/WPJ.08/KP.0403/2021', 'assets/page-13.jpg', 13, 'Pengukuhan PKP PT. Andrian Jaya Abadi Cilegon'],
        ['NPWP Badan PT. Andrian Jaya Abadi', 'legal', 'Legalitas', '41.528.204.5-417.000', 'assets/page-13.jpg', 13, 'Nomor Pokok Wajib Pajak KPP Pratama Cilegon'],
        ['Sertifikat Kepesertaan BPJS Ketenagakerjaan', 'company', 'Administrasi', 'No. Pendaftaran 23019340', 'assets/page-14.jpg', 14, 'Program JKK, JKM, JHT, JPN Jamsostek'],
        ['Sertifikat Kepesertaan BPJS Kesehatan', 'company', 'Administrasi', '0266/SER/1004/0626', 'assets/page-14.jpg', 14, 'Keikutsertaan JKN 100% Karyawan'],
        ['Kartu Tanda Anggota (KTA) KADIN Indonesia', 'company', 'Administrasi', '24282672-26061414305', 'assets/page-25.jpg', 25, 'Kadin Kota Cilegon - Masa Berlaku s/d 15 Mei 2027'],
        ['Kartu Tanda Anggota PJK3 (PPIK3 RUI Banten)', 'legal', 'Legalitas', '09092026-0035', 'assets/page-26.jpg', 26, 'Perkumpulan Pengusaha Jasa K3 Riksa Uji Indonesia Prov. Banten'],
        ['Sertifikat CSMS PT PLN Indonesia Power (Suralaya PGU)', 'company', 'Sertifikasi', '00357/SERT/CSMS-PLNIP/2024', 'assets/page-27.jpg', 27, 'Pra-Kualifikasi CSMS Kategori Risiko Rendah/Low'],
        ['Sertifikat Penyedia Jasa PT PGAS Solution (Pertamina)', 'company', 'Sertifikasi', '200010500/CERTIFICATE/EPROC-PGASOL/2026', 'assets/page-27.jpg', 27, 'Rekanan Resmi Pengadaan Barang/Jasa Terdaftar PT PGAS Solution']
    ];

    $stmtDoc = $pdo->prepare("INSERT INTO dokumen (title, category, tag, doc_number, file_path, page_number, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($docs as $d) {
        $stmtDoc->execute($d);
    }

    // Seed initial certificates
    $certs = [
        ['Sertifikat & Penunjukan Ahli K3 Pesawat Tenaga & Produksi (PTP)', 'Noldi Andrian, S.Kom', 'AK3 PTP', '5/0006270426/AS.01.04/IV/2026', 'Kemnaker RI', '2026-04-27', '2029-04-27', 'assets/page-15.jpg', 'Aktif'],
        ['Sertifikat & Penunjukan Ahli K3 Elevator dan Eskalator', 'Ferry Kurniawan, Amd', 'AK3 Elevator & Eskalator', '5/0156140226/AS.01.04/II/2026', 'Kemnaker RI', '2026-02-14', '2029-02-14', 'assets/page-16.jpg', 'Aktif'],
        ['Sertifikat & Penunjukan Ahli K3 Pesawat Angkat dan Pesawat Angkut (PAPA)', 'Sucipto, ST', 'AK3 PAPA', '5/0053030826/AS.01.04/VIII/2026', 'Kemnaker RI', '2026-08-03', '2029-08-03', 'assets/page-17.jpg', 'Aktif'],
        ['Sertifikat & Penunjukan Ahli K3 Pesawat Uap dan Bejana Tekanan (PUBT)', 'Ofi Sofiudin, ST', 'AK3 PUBT', '5/0374091126/AS.01.04/XI/2026', 'Kemnaker RI', '2026-11-09', '2029-11-09', 'assets/page-18.jpg', 'Aktif'],
        ['Sertifikat & Penunjukan Ahli K3 Umum (Noldi Andrian)', 'Noldi Andrian, S.Kom', 'AK3 Umum', '0221120924/Q-AK3U/36/IX/2024', 'Kemnaker RI', '2024-09-12', '2027-09-12', 'assets/page-19.jpg', 'Aktif'],
        ['Sertifikat & Penunjukan Ahli K3 Umum (Ofi Sofiudin)', 'Ofi Sofiudin, ST', 'AK3 Umum', '5/0022190526/AS.01.03/V/2026', 'Kemnaker RI', '2026-05-19', '2029-05-19', 'assets/page-20.jpg', 'Aktif'],
        ['Sertifikat Lisensi K3 Teknisi Listrik', 'Diky Prayogo', 'Teknisi Listrik', '5/0742200626/AS.01.04.4.46/VI/2026', 'Kemnaker RI', '2026-06-20', '2031-06-20', 'assets/page-21.jpg', 'Aktif'],
        ['Sertifikat Kualifikasi ASNT NDT Level II (MT & PT)', 'Fikar Ardiansyah', 'NDT Level II', '0006334/MT/SLV/III/26 & 0006335/PT/SLV/III/26', 'SLV Metropolitan Indonesia / ASNT', '2026-03-31', '2031-03-30', 'assets/page-22.jpg', 'Aktif'],
        ['Lisensi K3 Koordinator Penanggulangan Kebakaran (Kelas B)', 'Noldi Andrian, S.Kom', 'K3 Kebakaran Kelas B', '5/0151071026/AS.01.04.10.53/X/2026', 'Kemnaker RI', '2026-10-07', '2031-10-07', 'assets/page-23.jpg', 'Aktif'],
        ['Lisensi K3 Regu Penanggulangan Kebakaran (Kelas C)', 'Noldi Andrian, S.Kom', 'K3 Kebakaran Kelas C', '5/0166071026/AS.01.04.12.52/X/2026', 'Kemnaker RI', '2026-10-07', '2031-10-07', 'assets/page-23.jpg', 'Aktif'],
        ['Lisensi K3 Petugas Peran Kebakaran (Kelas D)', 'Noldi Andrian, S.Kom', 'K3 Kebakaran Kelas D', '5/1871081026/AS.01.04.7.51/X/2026', 'Kemnaker RI', '2026-10-08', '2031-10-08', 'assets/page-24.jpg', 'Aktif'],
        ['Sertifikat Pelatihan Pembinaan AK3 Bidang Listrik', 'Ofi Sofiudin, ST', 'AK3 Listrik', 'SER.5/1237/AS.01.04/VII/2026', 'Kemnaker RI', '2026-07-29', '2029-07-29', 'assets/page-24.jpg', 'Aktif'],
        ['Sertifikat Pelatihan Calon Ahli K3 Penanggulangan Kebakaran (Kelas A)', 'Noldi Andrian, S.Kom', 'K3 Kebakaran Kelas A', 'SER.0942/PK3-KEBAKARAN/2026', 'Kemnaker RI', '2026-09-18', '2029-09-18', 'assets/page-25.jpg', 'Aktif'],
        ['Sertifikasi CSMS PT PLN Indonesia Power (Suralaya PGU)', 'PT. Andrian Jaya Abadi', 'CSMS Contractor', '00357/SERT/CSMS-PLNIP/2024', 'PT PLN Indonesia Power', '2024-06-03', '2027-06-03', 'assets/page-27.jpg', 'Aktif'],
        ['Sertifikat Terdaftar Penyedia Jasa PT PGAS Solution', 'PT. Andrian Jaya Abadi', 'Rekanan Vendor Migas', '200010500/CERTIFICATE/EPROC-PGASOL/2026', 'PT PGAS Solution', '2026-08-18', '2028-08-18', 'assets/page-27.jpg', 'Aktif']
    ];
    $stmtCert = $pdo->prepare("INSERT INTO sertifikat (title, holder_name, cert_type, cert_number, issuer, issue_date, valid_until, file_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($certs as $c) {
        $stmtCert->execute($c);
    }

    // Seed initial partner companies (Perusahaan Rekanan) - Complete 39 companies
    $partners = [
        ['PT. Krakatau Sarana Property', '', 'Pengelolaan Properti & Kawasan Industri', 'Kerjasama Riksa Uji K3 Kelistrikan, Proteksi Kebakaran & Elevator Gedung Kawasan Industri Krakatau', 'https://krakatausaranaproperty.com', 1],
        ['PT. Krakatau Jasa Samudera', '', 'Logistik & Jasa Kepelabuhanan', 'Pemeriksaan & Pengujian Berkala K3 Crane Pelabuhan, Alat Angkat Angkut & CSMS', 'https://krakatauport.com', 1],
        ['RS Krakatau Medika', '', 'Fasilitas Layanan Kesehatan / Rumah Sakit', 'Pengujian K3 Instalasi Penyalur Petir, Genset, Bejana Tekan & Keselamatan Gedung Rumah Sakit', 'https://rskm.co.id', 1],
        ['PT. Growth Java Industry', '', 'Manufaktur Industri Baja & Pengecoran', 'Riksa Uji K3 Pesawat Tenaga & Produksi (PTP), Crane Overhead, dan Mesin Industri Baja', '', 1],
        ['PT. Nusaraya Putra Mandiri', '', 'Konstruksi & Fabrikasi Mekanikal', 'Audit Kepatuhan K3 Peralatan Konstruksi, Sertifikasi Alat Berat & Pengujian NDT', '', 1],
        ['PT. Bumi Mulia Indah', '', 'Industri Kemasan Plastik & Packaging', 'Pengujian K3 Mesin Injection Blow Molding, Sistem Kelistrikan & Bejana Tekan', '', 1],
        ['PT. Ineos Aromatic', '', 'Petrokimia / Purified Terephthalic Acid', 'Pemeriksaan K3 Tangki Timbun, Bejana Tekanan (PUBT) & Sistem Proteksi Kebakaran Petrokimia', 'https://ineos.com', 1],
        ['PT. Polytech Indo Hausen', '', 'Manufaktur Polimer & Tekstil Sintetis', 'Riksa Uji K3 Boiler, Turbin Uap, Pesawat Tenaga dan Produksi Mesin Tekstil', '', 1],
        ['Grenhotel', '', 'Perhotelan & Hospitality Gedung Bertingkat', 'Pemeriksaan K3 Lift Penumpang (Elevator), Sistem Fire Alarm & Kelayakan Instalasi Listrik', '', 1],
        ['RS Eka Hospital', '', 'Fasilitas Rumah Sakit Modern', 'Uji Kelayakan K3 Elevator Bed Rumah Sakit, Sistem Proteksi Kebakaran & Genset Darurat', 'https://ekahospital.com', 1],
        ['RS Tonggak Husada', '', 'Pelayanan Kesehatan & Rumah Sakit', 'Inspeksi K3 Bejana Uap Autoclave Medis, Instalasi Penyalur Petir & Kelistrikan', '', 1],
        ['PT. CJ Feed and Care Indonesia', '', 'Industri Pakan Ternak & Agribisnis', 'Riksa Uji K3 Silo, Boiler, Conveyor & Pesawat Angkat Angkut Pabrik Pakan', 'https://cj.co.id', 1],
        ['PT. Kerta Mulya Saripakan', '', 'Industri Pengolahan Pakan Ternak', 'Pemeriksaan K3 Mesin Produksi Pakan, Dust Collector & Sistem Proteksi Kelistrikan', '', 1],
        ['PT. Pahala Sukses Bersama', '', 'Perdagangan & Manufaktur Industri', 'Pemeriksaan Berkala Alat Angkut Forklift, Instalasi Listrik & Kesiapsiagaan Kebakaran', '', 1],
        ['PT. Bahari Makmur Sejati Cikande', '', 'Industri Pengolahan Makanan & Perikanan', 'Riksa Uji K3 Cold Storage, Sistem Refrigerasi Amonia & Bejana Tekanan Pabrik Cikande', '', 1],
        ['PT. Joil Inni Indonesia', '', 'Manufaktur Perlengkapan Industri', 'Pemeriksaan K3 Mesin Stamping, Press & Transmisi Tenaga Mekanik Produksi', '', 1],
        ['PT. Spektrum Unitec', '', 'Teknologi & Solusi Rekayasa Industri', 'Audit K3 Peralatan Mekanikal Elektrikal & Kalibrasi Alat Uji Industri', '', 1],
        ['PT. Teguh Murni Perdana', '', 'Industri Tekstil & Manufaktur Kain', 'Pengujian K3 Ketel Uap (Boiler), Bejana Uap, dan Pesawat Tenaga Pabrik Tekstil', '', 1],
        ['PT. Harapan Interaksi Swadaya', '', 'Distribusi & Pergudangan Logistik', 'Pemeriksaan K3 Racking System, Forklift, Stacker & Keselamatan Gudang', '', 1],
        ['Binus Universitas', '', 'Institusi Pendidikan Tinggi & Gedung Kampus', 'Riksa Uji K3 Lift Gedung Kampus, Instalasi Penyalur Petir & Sistem Proteksi Kebakaran', 'https://binus.ac.id', 1],
        ['RS Karang Tengah', '', 'Pelayanan Kesehatan & Rumah Sakit', 'Inspeksi Keselamatan Kerja Instalasi Gas Medis, Bejana Tekan & Elevator Rumah Sakit', '', 1],
        ['PT. Nulab Pharmaceutical', '', 'Industri Farmasi & Obat-obatan', 'Riksa Uji K3 Sistem HVAC Clean Room, Bejana Tekanan Sterilisasi & Kompresor Udara', '', 1],
        ['PT. Tanikaya Multi Sarana', '', 'Manufaktur Mesin Pertanian & Alat Berat', 'Pemeriksaan K3 Overhead Crane Pabrik, Mesin Bubut/Milling & Uji Las NDT', '', 1],
        ['RS Cinere Depok', '', 'Rumah Sakit & Pelayanan Medis', 'Uji Kelayakan K3 Elevator Pasien, Genset Standby & Proteksi Sambaran Petir Gedung', '', 1],
        ['PT. Prima Armada Raya Jakarta', '', 'Manajemen Transportasi & Armada Logistik', 'Pemeriksaan K3 Bengkel Perawatan Armada, Kompresor & Fasilitas Lifting Kendaraan', '', 1],
        ['RS Margonda Jakarta', '', 'Rumah Sakit Umum', 'Pemeriksaan K3 Berkala Sistem Transportasi Vertikal (Lift) & Instalasi Daya Listrik', '', 1],
        ['RS Margonda Depok', '', 'Fasilitas Layanan Kesehatan', 'Riksa Uji K3 Proteksi Kebakaran, Sistem Hydrant & Bejana Tekan Fasilitas Medis', '', 1],
        ['PT. Molindo Raya Industrial Cikarang', '', 'Industri Kimia & Etanol / Spiritus', 'Riksa Uji K3 Tangki Timbun Alkohol, Instalasi Pipa Uap & Sistem Flameproof Kelistrikan', 'https://molindo.co.id', 1],
        ['PT. Molindo Raya Industrial Malang', '', 'Industri Distilasi Etanol & Molases', 'Pemeriksaan K3 Boiler Pabrik, Bejana Tekan Reaktor & Pengujian NDT Jalur Pipa', 'https://molindo.co.id', 1],
        ['PT. Elite Air Compressor Tangerang', '', 'Peralatan Pneumatik & Kompresor Udara', 'Uji Kelayakan Bejana Tekan Udara (Air Receiver Tank) & Safety Valve Kompresor', '', 1],
        ['PT. Elite Air Compressor Cikarang', '', 'Distributor & Servis Kompresor Industri', 'Sertifikasi K3 Bejana Tekanan Tangki Udara Kompresor & Uji Hydrostatic Test', '', 1],
        ['PT. Elite Air Compressor Surabaya', '', 'Penyedia Sistem Udara Tekan Jawa Timur', 'Pemeriksaan Teknis Tangki Kompresor Udara Bertekanan Sesuai Permenaker PUBT', '', 1],
        ['PT. Elite Air Compressor Bandung', '', 'Penyedia Kompresor Industri Jawa Barat', 'Riksa Uji Tangki Angin & Katup Pengaman (Safety Valve) Kompresor Udara', '', 1],
        ['PT. Inovasi Karya Dinamika Bogor', '', 'Rekayasa Desain & Manufaktur Komponen', 'Pengujian NDT Struktur Baja, Pemeriksaan Crane Pabrik & Uji Beban Lifting', '', 1],
        ['PT. KPDC (Krakatau Poschem Donsuh Chemical)', '', 'Kimia Industri Batubara & Tar Processing', 'Pemeriksaan K3 Tangki Kimia, Bejana Tekanan Tinggi & Penyalur Petir Area Petrokimia', '', 1],
        ['PT. Indonesia Power (PLN Indonesia Power)', '', 'Pembangkit Tenaga Listrik Nasional', 'Pemeriksaan Keselamatan Kerja Turbin, Boiler Pembangkit & Kualifikasi Sertifikasi CSMS', 'https://plnindonesiapower.co.id', 1],
        ['SPPG Kotasari 2 Cilegon', '', 'Distribusi Energi & Gas Industri', 'Pemeriksaan Tangki Timbun Gas, Instalasi Perpipaan Bertekanan & Sistem Proteksi Petir', '', 1],
        ['PT. Bahari Makmur Sejati Banyuwangi', '', 'Industri Pengolahan Hasil Laut / Seafood', 'Riksa Uji K3 Fasilitas Pembekuan Ikan, Boiler Pabrik & Bejana Tekanan Pendingin', '', 1],
        ['PT. PGAS Solution (Pertamina Gas Negara)', '', 'Infrastruktur Energi Gas & Solusi Migas', 'Sertifikasi Mitra Terdaftar, Pemeriksaan K3 Jalur Distribusi Gas & Keselamatan Operasi', 'https://pgas-solution.co.id', 1]
    ];
    $stmtPart = $pdo->prepare("INSERT INTO rekanan (name, logo, industry, description, website, featured) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($partners as $p) {
        $stmtPart->execute($p);
    }

    // Seed initial news articles (Berita)
    $news = [
        [
            'Pentingnya Riksa Uji Berkala Pesawat Tenaga dan Produksi (PTP) Sesuai Permenaker No. 38 Tahun 2016',
            'pentingnya-riksa-uji-berkala-pesawat-tenaga-dan-produksi',
            'Regulasi K3',
            'Noldi Andrian, S.Kom',
            'Penerapan Keselamatan dan Kesehatan Kerja (K3) pada Pesawat Tenaga dan Produksi (PTP) merupakan keharusan mutlak bagi industri manufaktur, kimia, dan pengolahan baja di kawasan Cilegon dan Banten. Menurut Permenaker No. 38 Tahun 2016, seluruh peralatan penggerak mula, mesin perkakas, dan transmisi mekanik wajib melalui pemeriksaan dan pengujian berkala setidaknya satu kali setiap tahun oleh Pengawas Ketenagakerjaan atau Ahli K3 Spesialis yang ditunjuk Kementerian Ketenagakerjaan RI.\n\nPT. Andrian Jaya Abadi senantiasa berkomitmen mendampingi perusahaan rekanan dalam mengidentifikasi potensi bahaya mekanik, memastikan pelindung mesin (machine guarding) terpasang dengan benar, serta menerbitkan surat keterangan memenuhi syarat K3.',
            'Pemeriksaan dan pengujian berkala pada mesin penggerak mula dan transmisi tenaga sangat krusial untuk mencegah kecelakaan fatal di area produksi industri.',
            'assets/page-01.jpg',
            'published',
            142
        ],
        [
            'Audit Kelayakan Elevator dan Eskalator: Menjamin Keamanan Gedung Bertingkat dan Fasilitas Industri',
            'audit-kelayakan-elevator-dan-eskalator-keamanan-fasilitas',
            'Inspeksi Teknis',
            'Ferry Kurniawan, Amd',
            'Elevator dan eskalator adalah sarana transportasi vertikal vital baik pada gedung perkantoran maupun fasilitas industri modern. Namun, bila tidak dipelihara dan diuji secara komprehensif, risiko seperti kegagalan governor, tali sling aus, kegagalan rem darurat (safety gear), hingga interlocking pintu macet dapat berakibat fatal.\n\nSebagai PJK3 berlisensi, tim Ahli K3 Elevator & Eskalator PT. Andrian Jaya Abadi melakukan uji beban (load test), pengujian sensor pengaman otomatis, dan verifikasi kelayakan komponen elektrikal guna memastikan izin operasi tetap aman dan sesuai standar SNI & Permenaker No. 6 Tahun 2017.',
            'Uji beban (load test) dan kalibrasi sensor otomatis wajib dilakukan untuk memastikan perlindungan keselamatan para pengguna elevator dan eskalator.',
            'assets/page-03.jpg',
            'published',
            98
        ],
        [
            'Penerapan CSMS (Contractor Safety Management System) untuk Efisiensi Mitra Kerja Pabrik',
            'penerapan-csms-contractor-safety-management-system',
            'Manajemen K3',
            'Sucipto, ST',
            'Sistem Manajemen Keselamatan Kontraktor atau CSMS kini menjadi syarat mutlak bagi vendor atau kontraktor yang bekerja di kawasan industri berisiko tinggi. CSMS mengatur penilaian risiko mulai dari tahap pra-kualifikasi, seleksi tender, masa pelaksanaan kerja lapangan, hingga evaluasi akhir proyek.\n\nPT. Andrian Jaya Abadi membantu banyak perusahaan menyiapkan dokumentasi CSMS, JSA (Job Safety Analysis), penyediaan APD terstandar, serta pelatihan tanggap darurat bagi personel agar lolos audit CSMS tingkat lanjut dari perusahaan owner utama.',
            'Strategi memenuhi kualifikasi CSMS dengan dokumen JSA yang terstruktur, audit berkala, dan kesiapan personel lapangan.',
            'assets/page-02.jpg',
            'published',
            215
        ]
    ];
    $stmtNews = $pdo->prepare("INSERT INTO berita (title, slug, category, author, content, excerpt, image, status, views) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($news as $n) {
        $stmtNews->execute($n);
    }

    // Seed initial gallery (Galeri Kegiatan Foto & Video)
    $gallery = [
        ['Pemeriksaan dan Pengujian Teknis Pesawat Angkat Angkut Pabrik', 'foto', 'Inspeksi & Uji', 'assets/page-01.jpg', 'assets/page-01.jpg', 'Dokumentasi tim Ahli K3 PT. Andrian Jaya Abadi saat melakukan inspeksi kelayakan struktur dan mekanikal pabrik.', '2026-02-10'],
        ['Pengujian Non-Destructive Testing (NDT) Sambungan Las Pipa', 'foto', 'NDT & Kalibrasi', 'assets/page-19.jpg', 'assets/page-19.jpg', 'Proses pengujian ultrasonic dan magnetic particle untuk memverifikasi integritas sambungan las pipa industri.', '2026-03-05'],
        ['Pelatihan dan Sosialisasi Budaya K3 Mandiri Bagi Karyawan', 'foto', 'Pelatihan K3', 'assets/page-04.jpg', 'assets/page-04.jpg', 'Sesi pendampingan implementasi SOP keselamatan kerja bersama tenaga kerja perusahaan mitra di Cilegon.', '2026-04-18'],
        ['Video Simulasi Prosedur Tanggap Darurat & Safety Briefing', 'video', 'Video Edukasi', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'assets/page-01.jpg', 'Video dokumentasi safety induction dan penanganan darurat kecelakaan kerja.', '2026-05-12'],
        ['Inspeksi Panel Kelistrikan dan Pengukuran Tahanan Isolasi', 'foto', 'Inspeksi Listrik', 'assets/page-20.jpg', 'assets/page-20.jpg', 'Uji resistansi pentanahan (grounding) dan deteksi hotspot panel distribusi tenaga listrik.', '2026-06-22'],
        ['Video Dokumentasi Riksa Uji Elevator & Eskalator Gedung', 'video', 'Video Riksa Uji', 'https://www.youtube.com/embed/dQw4w9WgXcQ', 'assets/page-16.jpg', 'Video dokumentasi tahapan uji beban serta pengujian pengaman mekanis elevator.', '2026-07-30']
    ];
    $stmtGal = $pdo->prepare("INSERT INTO galeri (title, type, category, media_url, thumbnail, description, date_taken) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($gallery as $g) {
        $stmtGal->execute($g);
    }
}
