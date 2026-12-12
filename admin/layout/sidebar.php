<?php
$currentPage = basename($_SERVER['PHP_SELF']);

// Count badges
try {
    $pdo = getDB();
    $countBerita = $pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn();
    $countGaleri = $pdo->query("SELECT COUNT(*) FROM galeri")->fetchColumn();
    $countDokumen = $pdo->query("SELECT COUNT(*) FROM dokumen")->fetchColumn();
    $countSertifikat = $pdo->query("SELECT COUNT(*) FROM sertifikat")->fetchColumn();
    $countRekanan = $pdo->query("SELECT COUNT(*) FROM rekanan")->fetchColumn();
    $countRfqBaru = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq WHERE status = 'Baru'")->fetchColumn();
    $countRfqTotal = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq")->fetchColumn();
} catch (Exception $e) {
    $countBerita = $countGaleri = $countDokumen = $countSertifikat = $countRekanan = $countRfqBaru = $countRfqTotal = 0;
}
?>

<!-- Overlay for mobile -->
<div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/60 z-40 hidden lg:hidden"></div>

<aside id="adminSidebar" class="w-64 bg-navy text-slate-300 flex flex-col shrink-0 fixed inset-y-0 left-0 z-50 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 ease-in-out shadow-2xl">
  <!-- Brand Header -->
  <div class="h-[76px] px-5 flex items-center gap-3 border-b border-white/10 bg-[#0d143d]">
    <div class="w-10 h-10 rounded-xl bg-white p-1 flex items-center justify-center shrink-0 shadow">
      <img src="<?= htmlspecialchars(getSiteLogoUrl('../')) ?>" alt="Logo" class="w-full h-full object-contain">
    </div>
    <div class="min-w-0">
      <div class="font-extrabold text-white text-sm tracking-wide truncate">PT. ANDRIAN JAYA</div>
      <div class="text-[10px] text-orangebrand font-bold uppercase tracking-wider">Admin Panel PJK3</div>
    </div>
  </div>

  <!-- Navigation Menu -->
  <div class="flex-1 overflow-y-auto py-5 px-3 space-y-1 text-sm font-medium">
    <div class="px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Utama</div>

    <a href="index.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'index.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span>Dashboard</span>
      </div>
    </a>

    <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Inkuiri & Penawaran</div>

    <a href="rfq.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'rfq.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span>Permohonan RFQ</span>
      </div>
      <?php if ($countRfqBaru > 0): ?>
        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-rose-500 text-white animate-pulse"><?= $countRfqBaru ?> Baru</span>
      <?php else: ?>
        <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-slate-700 text-slate-300"><?= $countRfqTotal ?></span>
      <?php endif; ?>
    </a>

    <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Manajemen Konten</div>

    <a href="berita.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'berita.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
        <span>Post Berita</span>
      </div>
      <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-orange-500/20 text-orange-300"><?= $countBerita ?></span>
    </a>

    <a href="galeri.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'galeri.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        <span>Galeri Foto & Video</span>
      </div>
      <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-emerald-500/20 text-emerald-300"><?= $countGaleri ?></span>
    </a>

    <a href="dokumen.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'dokumen.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        <span>Dokumen Scan</span>
      </div>
      <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-indigo-500/20 text-indigo-300"><?= $countDokumen ?></span>
    </a>

    <a href="sertifikat.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'sertifikat.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
        <span>Upload Sertifikat</span>
      </div>
      <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-amber-500/20 text-amber-300"><?= $countSertifikat ?></span>
    </a>

    <a href="rekanan.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'rekanan.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
        <span>Perusahaan Rekanan</span>
      </div>
      <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-cyan-500/20 text-cyan-300"><?= $countRekanan ?></span>
    </a>

    <a href="pengaturan.php?tab=tim" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= ($currentPage === 'pengaturan.php' && ($_GET['tab'] ?? '') === 'tim') ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        <span>Struktur Organisasi</span>
      </div>
      <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-teal-500/20 text-teal-300">Tim</span>
    </a>

    <div class="pt-4 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Konfigurasi</div>

    <a href="seo.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'seo.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        <span>Optimasi SEO</span>
      </div>
      <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-emerald-500/20 text-emerald-300">Google</span>
    </a>

    <a href="pengaturan.php" class="sidebar-link flex items-center justify-between px-3.5 py-3 rounded-xl transition text-slate-300 hover:text-white hover:bg-white/5 <?= $currentPage === 'pengaturan.php' ? 'active' : '' ?>">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span>Pengaturan & Navbar</span>
      </div>
    </a>
  </div>

  <!-- Footer Admin -->
  <div class="p-4 border-t border-white/10 bg-[#0d143d] flex items-center justify-between text-xs text-slate-400">
    <div>
      <span class="block text-white font-bold">PJK3 System</span>
      <span class="text-[10px]">v2.0 • PHP 8.4</span>
    </div>
    <a href="logout.php" onclick="return confirm('Keluar dari sesi admin?');" class="text-rose-400 hover:text-rose-300 font-bold" title="Logout">Keluar ⎋</a>
  </div>
</aside>
