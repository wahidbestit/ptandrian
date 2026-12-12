<?php
$pageTitle = 'Dashboard Utama';
$pageHeading = 'Dashboard Ringkasan';
$pageSubtitle = 'Selamat datang di Panel Manajemen PT. Andrian Jaya Abadi';
require_once __DIR__ . '/layout/header.php';

$pdo = getDB();

// Fetch summary metrics
$countBerita = $pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn();
$countGaleri = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
$countDokumen = $pdo->query("SELECT COUNT(*) FROM dokumen")->fetchColumn();
$countSertifikat = $pdo->query("SELECT COUNT(*) FROM sertifikat")->fetchColumn();
$countRekanan = $pdo->query("SELECT COUNT(*) FROM rekanan")->fetchColumn();
$countRfq = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq")->fetchColumn();
$countRfqBaru = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq WHERE status = 'Baru'")->fetchColumn();

// Fetch latest RFQ
$recentRfq = $pdo->query("SELECT * FROM permohonan_rfq ORDER BY id DESC LIMIT 5")->fetchAll();

// Fetch latest news
$recentNews = $pdo->query("SELECT * FROM berita ORDER BY created_at DESC LIMIT 4")->fetchAll();

// Fetch latest gallery
$recentGallery = $pdo->query("SELECT * FROM galeri ORDER BY created_at DESC LIMIT 4")->fetchAll();

// Fetch latest certificates
$recentCerts = $pdo->query("SELECT * FROM sertifikat ORDER BY created_at DESC LIMIT 4")->fetchAll();
?>

<!-- Welcome Banner -->
<div class="rounded-3xl p-6 sm:p-8 bg-gradient-to-r from-navy via-[#14296d] to-bluebrand text-white shadow-xl relative overflow-hidden mb-8">
  <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/5 pointer-events-none"></div>
  <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div class="max-w-2xl">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-orangebrand text-xs font-bold mb-3">
        <span class="w-2 h-2 rounded-full bg-orangebrand animate-pulse"></span>
        Sistem Manajemen PJK3 Aktif
      </div>
      <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, <?= htmlspecialchars($currentUser['name'] ?? 'Admin') ?>!</h2>
      <p class="mt-2 text-blue-100 text-sm leading-relaxed">
        Kelola postingan berita K3, unggah foto dan video kegiatan, tambahkan pindaian dokumen legalitas, publikasikan sertifikat personel, serta perbarui daftar perusahaan rekanan secara langsung dan terintegrasi.
      </p>
    </div>
    <div class="flex flex-wrap sm:flex-nowrap gap-3 shrink-0">
      <a href="berita.php?action=create" class="px-5 py-3 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-bold text-xs shadow-lg transition flex items-center gap-2">
        <span>+</span> Tambah Berita
      </a>
      <a href="galeri.php?action=create" class="px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-xs backdrop-blur-md transition flex items-center gap-2">
        <span>+</span> Upload Galeri
      </a>
    </div>
  </div>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5 mb-8">
  <!-- RFQ Inkuiri (Fase 2 Highlight) -->
  <a href="rfq.php" class="bg-gradient-to-br from-emerald-50 to-teal-50 p-5 rounded-2xl border border-emerald-200/80 shadow-sm hover:shadow-md hover:border-emerald-400 transition group col-span-2 sm:col-span-1">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Inkuiri RFQ</span>
      <span class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center group-hover:scale-110 transition shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
      </span>
    </div>
    <div class="mt-4 flex items-baseline gap-2">
      <span class="text-3xl font-extrabold text-navy"><?= $countRfq ?></span>
      <?php if ($countRfqBaru > 0): ?>
        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white animate-pulse"><?= $countRfqBaru ?> Baru</span>
      <?php endif; ?>
    </div>
    <div class="mt-1 text-xs text-emerald-700 font-medium">Permohonan K3 Klien</div>
  </a>

  <!-- 1. Berita -->
  <a href="berita.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-orange-300 transition group">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Berita K3</span>
      <span class="w-10 h-10 rounded-xl bg-orange-50 text-orangebrand flex items-center justify-center group-hover:scale-110 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
      </span>
    </div>
    <div class="mt-4 text-3xl font-extrabold text-navy"><?= $countBerita ?></div>
    <div class="mt-1 text-xs text-slate-400">Postingan aktif</div>
  </a>

  <!-- 2. Galeri -->
  <a href="galeri.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-emerald-300 transition group">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Galeri Media</span>
      <span class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
      </span>
    </div>
    <div class="mt-4 text-3xl font-extrabold text-navy"><?= $countGaleri ?></div>
    <div class="mt-1 text-xs text-slate-400">Foto & video</div>
  </a>

  <!-- 3. Dokumen Scan -->
  <a href="dokumen.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-indigo-300 transition group">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Dokumen Scan</span>
      <span class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
      </span>
    </div>
    <div class="mt-4 text-3xl font-extrabold text-navy"><?= $countDokumen ?></div>
    <div class="mt-1 text-xs text-slate-400">Legalitas & admin</div>
  </a>

  <!-- 4. Sertifikat -->
  <a href="sertifikat.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-amber-300 transition group">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sertifikat Ahli</span>
      <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
      </span>
    </div>
    <div class="mt-4 text-3xl font-extrabold text-navy"><?= $countSertifikat ?></div>
    <div class="mt-1 text-xs text-slate-400">Kompetensi personel</div>
  </a>

  <!-- 5. Rekanan -->
  <a href="rekanan.php" class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-cyan-300 transition group">
    <div class="flex items-center justify-between">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Perusahaan Rekanan</span>
      <span class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center group-hover:scale-110 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
      </span>
    </div>
    <div class="mt-4 text-3xl font-extrabold text-navy"><?= $countRekanan ?></div>
    <div class="mt-1 text-xs text-slate-400">Mitra industri</div>
  </a>
</div>

<!-- Quick Actions Toolbar -->
<div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm mb-8">
  <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Aksi Cepat Manajemen</div>
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
    <a href="rfq.php" class="p-3 rounded-xl border border-emerald-200 hover:border-emerald-400 hover:bg-emerald-50/50 flex items-center gap-3 transition">
      <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-sm">📋</span>
      <span class="text-xs font-bold text-slate-700">Inkuiri RFQ</span>
    </a>
    <a href="berita.php?action=create" class="p-3 rounded-xl border border-slate-200 hover:border-orange-400 hover:bg-orange-50/50 flex items-center gap-3 transition">
      <span class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-sm">+</span>
      <span class="text-xs font-bold text-slate-700">Tulis Berita</span>
    </a>
    <a href="galeri.php?action=create" class="p-3 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/50 flex items-center gap-3 transition">
      <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-sm">+</span>
      <span class="text-xs font-bold text-slate-700">Upload Galeri</span>
    </a>
    <a href="dokumen.php?action=create" class="p-3 rounded-xl border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 flex items-center gap-3 transition">
      <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm">+</span>
      <span class="text-xs font-bold text-slate-700">Dokumen Scan</span>
    </a>
    <a href="sertifikat.php?action=create" class="p-3 rounded-xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50/50 flex items-center gap-3 transition">
      <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-sm">+</span>
      <span class="text-xs font-bold text-slate-700">Sertifikat Ahli</span>
    </a>
    <a href="rekanan.php?action=create" class="p-3 rounded-xl border border-slate-200 hover:border-cyan-400 hover:bg-cyan-50/50 flex items-center gap-3 transition">
      <span class="w-8 h-8 rounded-lg bg-cyan-100 text-cyan-600 flex items-center justify-center font-bold text-sm">+</span>
      <span class="text-xs font-bold text-slate-700">Tambah Rekanan</span>
    </a>
  </div>
</div>

<!-- Recent RFQ Requests (Fase 2 Highlight) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 mb-8">
  <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between pb-4 border-b border-slate-100 gap-2 mb-4">
    <div>
      <div class="flex items-center gap-2">
        <h3 class="font-extrabold text-navy text-base">Permohonan Riksa Uji K3 (RFQ) Terbaru</h3>
        <?php if ($countRfqBaru > 0): ?>
          <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500 text-white animate-pulse"><?= $countRfqBaru ?> Baru</span>
        <?php endif; ?>
      </div>
      <p class="text-xs text-slate-400">Permintaan jadwal riksa uji dan penawaran harga dari calon klien website</p>
    </div>
    <a href="rfq.php" class="text-xs font-bold text-bluebrand hover:text-orangebrand transition flex items-center gap-1">
      Buka Semua RFQ (<?= $countRfq ?>) →
    </a>
  </div>

  <?php if (empty($recentRfq)): ?>
    <div class="py-8 text-center text-xs text-slate-400">
      Belum ada permohonan riksa uji yang masuk.
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-200">
            <th class="py-2.5 px-3">Tiket / Tgl</th>
            <th class="py-2.5 px-3">Perusahaan & PIC</th>
            <th class="py-2.5 px-3">Layanan K3</th>
            <th class="py-2.5 px-3">Status</th>
            <th class="py-2.5 px-3 text-right">Tindakan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($recentRfq as $rfq): 
            $cleanPhone = preg_replace('/[^0-9]/', '', $rfq['phone']);
            if (str_starts_with($cleanPhone, '0')) $cleanPhone = '62' . substr($cleanPhone, 1);
          ?>
            <tr class="hover:bg-slate-50/70">
              <td class="py-3 px-3">
                <span class="font-mono font-bold text-navy text-[11px]"><?= htmlspecialchars($rfq['ticket_no']) ?></span>
                <div class="text-[10px] text-slate-400"><?= formatDateIndo($rfq['created_at']) ?></div>
              </td>
              <td class="py-3 px-3">
                <b class="text-slate-800"><?= htmlspecialchars($rfq['company_name']) ?></b>
                <div class="text-[11px] text-slate-500"><?= htmlspecialchars($rfq['pic_name']) ?> • <?= htmlspecialchars($rfq['phone']) ?></div>
              </td>
              <td class="py-3 px-3">
                <span class="px-2 py-0.5 rounded-full bg-blue-50 text-bluebrand font-bold text-[10px]">
                  <?= htmlspecialchars($rfq['service_type']) ?>
                </span>
                <?php if (!empty($rfq['equipment_count'])): ?>
                  <div class="text-[10px] text-slate-500 mt-0.5"><?= htmlspecialchars($rfq['equipment_count']) ?></div>
                <?php endif; ?>
              </td>
              <td class="py-3 px-3">
                <?php if ($rfq['status'] === 'Baru'): ?>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">Baru</span>
                <?php elseif ($rfq['status'] === 'Diproses'): ?>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Diproses</span>
                <?php elseif ($rfq['status'] === 'Selesai'): ?>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Selesai</span>
                <?php else: ?>
                  <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600"><?= htmlspecialchars($rfq['status']) ?></span>
                <?php endif; ?>
              </td>
              <td class="py-3 px-3 text-right whitespace-nowrap">
                <a href="https://wa.me/<?= $cleanPhone ?>" target="_blank" class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 font-bold text-[11px] inline-flex items-center gap-1 mr-1">
                  <span>💬</span> WA
                </a>
                <a href="rfq.php?q=<?= urlencode($rfq['ticket_no']) ?>" class="px-2.5 py-1 rounded-lg bg-slate-100 text-navy hover:bg-slate-200 font-bold text-[11px]">
                  Detail
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<!-- Grid Content: Recent News & Recent Gallery -->
<div class="grid lg:grid-cols-2 gap-8 mb-8">
  <!-- Recent News -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
      <div>
        <h3 class="font-extrabold text-navy text-base">Berita & Artikel Terbaru</h3>
        <p class="text-xs text-slate-400">Postingan terbaru di website</p>
      </div>
      <a href="berita.php" class="text-xs font-bold text-bluebrand hover:text-orangebrand transition">Lihat Semua →</a>
    </div>

    <div class="space-y-4 flex-1">
      <?php foreach ($recentNews as $news): ?>
        <div class="flex items-start gap-4 p-3 rounded-xl hover:bg-slate-50 transition border border-transparent hover:border-slate-100">
          <div class="w-16 h-14 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
            <img src="../<?= !empty($news['image']) ? htmlspecialchars($news['image']) : 'assets/page-01.jpg' ?>" alt="" class="w-full h-full object-cover">
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
              <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-blue-50 text-bluebrand"><?= htmlspecialchars($news['category']) ?></span>
              <span class="text-[11px] text-slate-400"><?= formatDateIndo($news['created_at']) ?></span>
            </div>
            <a href="berita.php?action=edit&id=<?= $news['id'] ?>" class="block font-bold text-xs sm:text-sm text-navy hover:text-bluebrand truncate">
              <?= htmlspecialchars($news['title']) ?>
            </a>
          </div>
          <div class="shrink-0 flex items-center gap-1">
            <a href="berita.php?action=edit&id=<?= $news['id'] ?>" class="p-2 text-slate-400 hover:text-bluebrand" title="Edit">
              ✎
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Recent Gallery Items -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
      <div>
        <h3 class="font-extrabold text-navy text-base">Galeri Kegiatan Terbaru</h3>
        <p class="text-xs text-slate-400">Dokumentasi foto dan video kegiatan</p>
      </div>
      <a href="galeri.php" class="text-xs font-bold text-bluebrand hover:text-orangebrand transition">Lihat Semua →</a>
    </div>

    <div class="grid grid-cols-2 gap-3 flex-1">
      <?php foreach ($recentGallery as $gal): ?>
        <div class="group relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100 aspect-video">
          <img src="../<?= !empty($gal['thumbnail']) ? htmlspecialchars($gal['thumbnail']) : (!empty($gal['media_url']) && !str_starts_with($gal['media_url'], 'http') ? htmlspecialchars($gal['media_url']) : 'assets/page-01.jpg') ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="">
          <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-90 p-2.5 flex flex-col justify-end text-white">
            <span class="inline-block px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase <?= $gal['type'] === 'video' ? 'bg-rose-500' : 'bg-emerald-500' ?> w-max mb-1">
              <?= strtoupper($gal['type']) ?>
            </span>
            <div class="text-[11px] font-bold line-clamp-1"><?= htmlspecialchars($gal['title']) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
