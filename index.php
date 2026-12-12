<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/auth.php';

$pdo = getDB();

// Fetch dynamic data
$phone = getSetting('phone', '+62 859-2010-9443');
$whatsapp = getSetting('whatsapp', '6285920109443');
$email = getSetting('email', 'pt.andrianjayaabadi@gmail.com');
$addressCentral = getSetting('address_central', 'Link Bebulak Timur RT. 01 RW. 11, Kebon Dalem, Purwakarta, Cilegon, Banten');
$addressBranch = getSetting('address_branch', 'Perumahan Chrysant Resinden Blok A14 No. 6 & No. 28, RT. 002 RW. 007, Sukmajaya, Jombang, Cilegon, Banten');
$mapsLink = getSetting('maps_link', 'https://www.google.com/maps/search/?api=1&query=Link+Bebulak+Timur+Kebon+Dalem+Purwakarta+Cilegon+Banten');

// 1. Rekanan Perusahaan
$partners = $pdo->query("SELECT * FROM rekanan WHERE featured = 1 ORDER BY id ASC")->fetchAll();

// 2. Berita Terkini
$newsList = $pdo->query("SELECT * FROM berita WHERE status = 'published' ORDER BY created_at DESC LIMIT 3")->fetchAll();

// 3. Galeri Foto & Video
$galleryList = $pdo->query("SELECT * FROM galeri ORDER BY date_taken DESC LIMIT 6")->fetchAll();

// 4. Dokumen Scan
$docList = $pdo->query("SELECT * FROM dokumen ORDER BY page_number ASC, id ASC")->fetchAll();

// 5. Sertifikat
$certList = $pdo->query("SELECT * FROM sertifikat WHERE status = 'Aktif' ORDER BY id ASC")->fetchAll();

// 6. Pengaturan Visibilitas Navbar (Konfigurasi Menu Header)
$navTentang = getSetting('nav_tentang', '1') === '1';
$navLayanan = getSetting('nav_layanan', '1') === '1';
$navRfq = getSetting('nav_rfq', '1') === '1';
$navRekanan = getSetting('nav_rekanan', '1') === '1';
$navBerita = getSetting('nav_berita', '1') === '1';
$navGaleri = getSetting('nav_galeri', '1') === '1';
$navDokumen = getSetting('nav_dokumen', '1') === '1';
$navSertifikat = getSetting('nav_sertifikat', '1') === '1';
$navKontak = getSetting('nav_kontak', '1') === '1';

$navBtnRfq = getSetting('nav_btn_rfq', '1') === '1';
$navBtnAdmin = getSetting('nav_btn_admin', '1') === '1';
$navBtnWa = getSetting('nav_btn_wa', '1') === '1';
$navMode = getSetting('nav_mode', 'grouped'); // 'grouped' (dropdowns rapi) or 'flat'

// 7. Pengaturan Perataan Teks (Alignment)
$alignTentangClass = getTextAlignClass('align_tentang', 'left');
$alignBeritaClass = getTextAlignClass('align_berita', 'left');

// 8. Pengaturan SEO & Meta Tags
$seo = getSeoSettings();

// 9. Struktur Organisasi & Tenaga Ahli
$team = getTeamStructure();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#111b55" />
  <title><?= htmlspecialchars($seo['meta_title']) ?></title>
  <meta name="description" content="<?= htmlspecialchars($seo['meta_desc']) ?>" />
  <?php if (!empty($seo['meta_keywords'])): ?>
    <meta name="keywords" content="<?= htmlspecialchars($seo['meta_keywords']) ?>" />
  <?php endif; ?>
  <link rel="canonical" href="<?= htmlspecialchars($seo['canonical_url']) ?>" />

  <!-- Open Graph / WhatsApp / Facebook Share -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?= htmlspecialchars($seo['canonical_url']) ?>" />
  <meta property="og:title" content="<?= htmlspecialchars($seo['og_title']) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($seo['og_desc']) ?>" />
  <meta property="og:image" content="<?= htmlspecialchars(rtrim($seo['canonical_url'], '/') . '/' . ltrim($seo['og_image'], '/')) ?>" />

  <!-- Twitter / X -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($seo['og_title']) ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars($seo['og_desc']) ?>" />
  <meta name="twitter:image" content="<?= htmlspecialchars(rtrim($seo['canonical_url'], '/') . '/' . ltrim($seo['og_image'], '/')) ?>" />

  <!-- Google Search Console -->
  <?php if (!empty($seo['google_verification'])): ?>
    <meta name="google-site-verification" content="<?= htmlspecialchars($seo['google_verification']) ?>" />
  <?php endif; ?>

  <!-- Google Analytics 4 (GA4) -->
  <?php if (!empty($seo['google_analytics'])): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($seo['google_analytics']) ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= htmlspecialchars($seo['google_analytics']) ?>');
    </script>
  <?php endif; ?>

  <link rel="icon" href="<?= htmlspecialchars(getSiteLogo()) ?>" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: '#111b55',
            bluebrand: '#1675b9',
            orangebrand: '#f59a23',
            ink: '#17213e'
          },
          boxShadow: {
            soft: '0 20px 60px rgba(17,27,85,.12)'
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      interpolate-size: allow-keywords;
      scroll-behavior: smooth;
    }
    * { scroll-behavior: smooth; }
    body { font-family: 'DM Sans', sans-serif; color: #17213e; }
    h1, h2, h3, h4, .brand { font-family: 'Manrope', sans-serif; }
    .hero-bg {
      background: radial-gradient(circle at 80% 15%, rgba(35,137,197,.38), transparent 30%),
                  radial-gradient(circle at 8% 90%, rgba(245,154,35,.2), transparent 28%),
                  linear-gradient(125deg, #101747 0%, #14296d 54%, #0876a8 100%);
    }
    .gradient-text {
      background: linear-gradient(90deg, #1675b9, #f59a23);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    .glass {
      background: rgba(255,255,255,.09);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255,255,255,.16);
    }
    .nav-link { transition: all .2s ease; position: relative; }
    .nav-link:hover { color: #f59a23; }
    .nav-link.active-spy {
      color: #1675b9;
      font-weight: 700;
    }
    .nav-link.active-spy::after {
      content: '';
      position: absolute;
      bottom: -6px;
      left: 0;
      right: 0;
      height: 2px;
      background: #f59a23;
      border-radius: 9999px;
    }
    .doc-card img, .gallery-card img { transition: transform .35s; }
    .doc-card:hover img, .gallery-card:hover img { transform: scale(1.04); }
    
    /* Scroll Progress Indicator (Modern Scroll-Driven CSS Animation) */
    #scrollProgressBar {
      position: fixed;
      left: 0;
      top: 0;
      width: 100%;
      height: 3.5px;
      background: linear-gradient(90deg, #1675b9 0%, #38bdf8 50%, #f59a23 100%);
      z-index: 100;
      transform-origin: 0 50%;
      transform: scaleX(0);
    }
    @media (prefers-reduced-motion: no-preference) {
      @supports (animation-timeline: scroll()) {
        @keyframes growProgressBar {
          from { transform: scaleX(0); }
          to { transform: scaleX(1); }
        }
        #scrollProgressBar {
          animation: growProgressBar auto linear;
          animation-timeline: scroll();
        }
      }
    }

    /* Hero section is above the fold: ALWAYS visible immediately */
    #beranda .reveal,
    .hero-bg .reveal {
      opacity: 1 !important;
      transform: none !important;
    }

    /* Enhanced Scroll Reveals & Stagger Delays */
    .reveal {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity .65s cubic-bezier(0.16, 1, 0.3, 1), transform .65s cubic-bezier(0.16, 1, 0.3, 1);
      will-change: opacity, transform;
    }
    .reveal.reveal-scale {
      transform: scale(0.94) translateY(18px);
    }
    .reveal.reveal-left {
      transform: translateX(-30px);
    }
    .reveal.reveal-right {
      transform: translateX(30px);
    }
    .reveal.show {
      opacity: 1 !important;
      transform: none !important;
    }
    .reveal-delay-100 { transition-delay: 100ms; }
    .reveal-delay-200 { transition-delay: 200ms; }
    .reveal-delay-300 { transition-delay: 300ms; }
    .reveal-delay-400 { transition-delay: 400ms; }

    /* Floating Micro-Animations */
    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-8px) rotate(0.8deg); }
    }
    @keyframes floatReverse {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(8px) rotate(-0.8deg); }
    }
    @keyframes pulseGlow {
      0%, 100% { opacity: 0.35; transform: scale(1); }
      50% { opacity: 0.65; transform: scale(1.08); }
    }
    @keyframes subtlePulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.03); }
    }
    .animate-float-slow {
      animation: floatSlow 6s ease-in-out infinite;
    }
    .animate-float-reverse {
      animation: floatReverse 7s ease-in-out infinite;
    }
    .animate-pulse-glow {
      animation: pulseGlow 4s ease-in-out infinite;
    }
    .animate-subtle-pulse {
      animation: subtlePulse 3s ease-in-out infinite;
    }

    /* Header Shrink on Scroll */
    header.header-scrolled {
      height: 64px !important;
      box-shadow: 0 10px 30px -5px rgba(17, 27, 85, 0.12);
      background-color: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(20px);
    }
    header.header-scrolled .header-inner {
      height: 64px !important;
    }
    header.header-scrolled .header-logo-box {
      width: 2.25rem !important;
      height: 2.25rem !important;
    }

    /* Interactive 3D Perspective Tilt Card with Sheen */
    .tilt-card {
      transition: transform 0.25s cubic-bezier(0.2, 0, 0, 1), box-shadow 0.25s ease;
      transform-style: preserve-3d;
      perspective: 1000px;
      position: relative;
    }
    .tilt-card:hover {
      box-shadow: 0 24px 48px -12px rgba(17, 27, 85, 0.16);
    }
    .tilt-sheen {
      position: absolute;
      inset: 0;
      border-radius: inherit;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.3s ease;
      background: radial-gradient(circle at 50% 50%, rgba(255,255,255,0.3) 0%, transparent 65%);
      z-index: 10;
    }
    .tilt-card:hover .tilt-sheen {
      opacity: 1;
    }

    .modal { display: none; }
    .modal.open { display: flex; }
    
    /* Marquee ribbon with Pause control */
    @keyframes marqueeScroll {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .marquee-track {
      display: flex;
      width: max-content;
      animation: marqueeScroll 45s linear infinite;
    }
    .marquee-track:hover,
    .marquee-track.is-paused {
      animation-play-state: paused !important;
    }

    /* Modern Intrinsic Size Accordion */
    .faq-answer {
      block-size: 0;
      overflow: hidden;
      opacity: 0;
      transition: block-size 0.35s ease, opacity 0.3s ease;
    }
    .faq-item.is-open .faq-answer {
      block-size: auto;
      block-size: calc-size(auto, size);
      opacity: 1;
    }
    .faq-item.is-open .faq-arrow {
      transform: rotate(180deg);
    }

    @keyframes navFadeIn {
      from { opacity: 0; transform: translateY(8px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .nav-dropdown {
      animation: navFadeIn 0.18s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Floating Consultation Drawer */
    #quickConsultDrawer {
      transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
    }
    #quickConsultDrawer.is-hidden {
      transform: translateY(20px) scale(0.95);
      opacity: 0;
      pointer-events: none;
    }

    @media (prefers-reduced-motion: reduce) {
      .reveal, .marquee-track, .faq-answer, .tilt-card, .animate-float-slow, .animate-float-reverse, .animate-pulse-glow, * {
        animation: none !important;
        transition: none !important;
      }
      #scrollProgressBar {
        display: none !important;
      }
    }
  </style>
</head>
<body class="bg-slate-50">
  <!-- Top Reading Scroll Progress Bar -->
  <div id="scrollProgressBar" aria-hidden="true"></div>

  <!-- Navigation -->
  <header id="mainHeader" class="fixed top-0 inset-x-0 z-40 bg-white/95 backdrop-blur-xl border-b border-slate-200/70 shadow-sm transition-all duration-300">
    <div class="header-inner max-w-7xl mx-auto px-5 lg:px-8 h-[76px] flex items-center justify-between transition-all duration-300">
      <a href="#beranda" class="flex items-center gap-3 min-w-0 group">
        <span class="header-logo-box w-11 h-11 rounded-xl bg-white shadow-sm border border-slate-100 flex items-center justify-center overflow-hidden shrink-0 p-1 transition-all duration-300 group-hover:scale-105">
          <img src="<?= htmlspecialchars(getSiteLogo()) ?>" class="w-full h-full object-contain" alt="Logo PT Andrian Jaya Abadi">
        </span>
        <span class="min-w-0">
          <b class="brand block text-navy text-sm sm:text-base leading-tight group-hover:text-bluebrand transition-colors">PT. ANDRIAN JAYA ABADI</b>
          <small class="text-slate-500 text-[10px] sm:text-xs tracking-wide">JASA KESELAMATAN & KESEHATAN KERJA (PJK3)</small>
        </span>
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden xl:flex items-center gap-6 text-[13px] font-semibold text-slate-600">
        <?php if ($navMode === 'grouped'): ?>
          <!-- 1. Group: Profil & Legalitas -->
          <?php 
            $cntProfil = ($navTentang ? 1 : 0) + ($navDokumen ? 1 : 0) + ($navSertifikat ? 1 : 0);
            if ($cntProfil === 1): 
              if ($navTentang): ?><a class="nav-link" href="#tentang">Tentang</a><?php 
              elseif ($navDokumen): ?><a class="nav-link" href="#dokumen">Dokumen</a><?php 
              elseif ($navSertifikat): ?><a class="nav-link" href="#sertifikat">Sertifikat</a><?php 
              endif;
            elseif ($cntProfil > 1): ?>
              <div class="relative group">
                <button type="button" class="nav-link flex items-center gap-1.5 py-2 font-semibold text-slate-600 hover:text-navy focus:outline-none">
                  <span>Profil & Legalitas</span>
                  <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-navy group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="absolute left-0 top-full pt-1.5 w-60 hidden group-hover:block group-focus-within:block z-50 nav-dropdown">
                  <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1 text-xs">
                    <?php if ($navTentang): ?>
                      <a href="#tentang" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-bluebrand text-base">🏢</span>
                        <div>
                          <b class="block text-navy">Tentang Kami</b>
                          <span class="text-[10px] text-slate-400">Profil & visi misi</span>
                        </div>
                      </a>
                    <?php endif; ?>
                    <?php if ($navDokumen): ?>
                      <a href="#dokumen" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-indigo-600 text-base">📄</span>
                        <div>
                          <b class="block text-navy">Dokumen Legalitas</b>
                          <span class="text-[10px] text-slate-400">Pindaian SK, NIB & akta</span>
                        </div>
                      </a>
                    <?php endif; ?>
                    <?php if ($navSertifikat): ?>
                      <a href="#sertifikat" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-amber-500 text-base">🎖️</span>
                        <div>
                          <b class="block text-navy">Sertifikat Personel</b>
                          <span class="text-[10px] text-slate-400">Lisensi Ahli K3 Kemnaker</span>
                        </div>
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
          <?php endif; ?>

          <!-- 2. Group: Layanan & RFQ -->
          <?php 
            $cntLayanan = ($navLayanan ? 1 : 0) + ($navRfq ? 1 : 0);
            if ($cntLayanan === 1): 
              if ($navLayanan): ?><a class="nav-link" href="#layanan">Kompetensi</a><?php 
              elseif ($navRfq): ?><a class="nav-link text-orangebrand font-extrabold" href="#rfq">Permohonan RFQ ⚡</a><?php 
              endif;
            elseif ($cntLayanan > 1): ?>
              <div class="relative group">
                <button type="button" class="nav-link flex items-center gap-1.5 py-2 font-semibold text-slate-600 hover:text-navy focus:outline-none">
                  <span>Layanan & RFQ</span>
                  <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-navy group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="absolute left-0 top-full pt-1.5 w-64 hidden group-hover:block group-focus-within:block z-50 nav-dropdown">
                  <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1 text-xs">
                    <?php if ($navLayanan): ?>
                      <a href="#layanan" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-sky-600 text-base">⚙️</span>
                        <div>
                          <b class="block text-navy">8 Bidang Kompetensi</b>
                          <span class="text-[10px] text-slate-400">PTP, PAPA, Elevator, PUBT, dll</span>
                        </div>
                      </a>
                      <a href="#kalkulatorK3" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-amber-500 text-base">🧮</span>
                        <div>
                          <b class="block text-navy">Simulator Riksa Uji</b>
                          <span class="text-[10px] text-slate-400">Estimasi waktu & regulasi</span>
                        </div>
                      </a>
                    <?php endif; ?>
                    <?php if ($navRfq): ?>
                      <a href="#rfq" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-orange-50/80 text-orange-900 hover:bg-orange-100 transition font-bold border border-orange-200">
                        <span class="text-orangebrand text-base">⚡</span>
                        <div>
                          <b class="block text-orange-950">Permohonan RFQ Online</b>
                          <span class="text-[10px] text-orange-700">Minta jadwal & penawaran resmi</span>
                        </div>
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
          <?php endif; ?>

          <!-- 3. Rekanan -->
          <?php if ($navRekanan): ?>
            <a class="nav-link" href="#rekanan">Rekanan</a>
          <?php endif; ?>

          <!-- 4. Group: Publikasi & Galeri -->
          <?php 
            $cntMedia = ($navBerita ? 1 : 0) + ($navGaleri ? 1 : 0);
            if ($cntMedia === 1): 
              if ($navBerita): ?><a class="nav-link" href="#berita">Berita</a><?php 
              elseif ($navGaleri): ?><a class="nav-link" href="#galeri">Galeri</a><?php 
              endif;
            elseif ($cntMedia > 1): ?>
              <div class="relative group">
                <button type="button" class="nav-link flex items-center gap-1.5 py-2 font-semibold text-slate-600 hover:text-navy focus:outline-none">
                  <span>Publikasi & Galeri</span>
                  <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-navy group-hover:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div class="absolute left-0 top-full pt-1.5 w-60 hidden group-hover:block group-focus-within:block z-50 nav-dropdown">
                  <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-2 space-y-1 text-xs">
                    <?php if ($navBerita): ?>
                      <a href="#berita" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-bluebrand text-base">📰</span>
                        <div>
                          <b class="block text-navy">Berita & Edukasi K3</b>
                          <span class="text-[10px] text-slate-400">Regulasi & artikel K3</span>
                        </div>
                      </a>
                    <?php endif; ?>
                    <?php if ($navGaleri): ?>
                      <a href="#galeri" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-navy transition font-medium">
                        <span class="text-emerald-600 text-base">📸</span>
                        <div>
                          <b class="block text-navy">Galeri Kegiatan</b>
                          <span class="text-[10px] text-slate-400">Dokumentasi foto & video</span>
                        </div>
                      </a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
          <?php endif; ?>

          <!-- 5. Kontak -->
          <?php if ($navKontak): ?>
            <a class="nav-link" href="#kontak">Kontak</a>
          <?php endif; ?>

        <?php else: ?>
          <!-- Mode Flat Horizontal (Hanya menampilkan menu yang dicentang) -->
          <?php if ($navTentang): ?><a class="nav-link" href="#tentang">Tentang</a><?php endif; ?>
          <?php if ($navLayanan): ?><a class="nav-link" href="#layanan">Kompetensi</a><?php endif; ?>
          <?php if ($navRfq): ?><a class="nav-link text-orangebrand font-extrabold flex items-center gap-1" href="#rfq"><span>⚡</span> Permohonan RFQ</a><?php endif; ?>
          <?php if ($navRekanan): ?><a class="nav-link" href="#rekanan">Rekanan</a><?php endif; ?>
          <?php if ($navBerita): ?><a class="nav-link" href="#berita">Berita</a><?php endif; ?>
          <?php if ($navGaleri): ?><a class="nav-link" href="#galeri">Galeri</a><?php endif; ?>
          <?php if ($navDokumen): ?><a class="nav-link" href="#dokumen">Dokumen</a><?php endif; ?>
          <?php if ($navSertifikat): ?><a class="nav-link" href="#sertifikat">Sertifikat</a><?php endif; ?>
          <?php if ($navKontak): ?><a class="nav-link" href="#kontak">Kontak</a><?php endif; ?>
        <?php endif; ?>
      </nav>

      <div class="flex items-center gap-2.5">
        <!-- Permohonan RFQ Button -->
        <?php if ($navBtnRfq): ?>
          <a href="#rfq" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-orangebrand hover:bg-orange-400 text-navy text-xs font-extrabold shadow-sm transition">
            <span>⚡</span> Minta Penawaran
          </a>
        <?php endif; ?>

        <!-- Admin Panel Button -->
        <?php if ($navBtnAdmin): ?>
          <a href="admin/index.php" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-full border border-slate-200 text-xs font-bold text-navy hover:bg-slate-100 hover:border-slate-300 transition" title="Masuk ke Menu Admin Panel">
            <svg class="w-3.5 h-3.5 text-orangebrand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span class="hidden md:inline">Admin</span>
          </a>
        <?php endif; ?>

        <!-- WhatsApp CTA -->
        <?php if ($navBtnWa): ?>
          <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>" target="_blank" rel="noopener" class="hidden lg:inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-bluebrand to-navy text-white px-3.5 py-2 text-xs font-bold shadow-md shadow-blue-900/15 hover:-translate-y-0.5 transition">
            WhatsApp <span>↗</span>
          </a>
        <?php endif; ?>

        <!-- Mobile Menu Toggle -->
        <button id="menuBtn" class="xl:hidden p-2 text-navy text-2xl" aria-label="Buka menu">☰</button>
      </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <nav id="mobileMenu" class="hidden xl:hidden px-5 pb-5 bg-white border-t border-slate-100">
      <div class="grid grid-cols-2 gap-2.5 pt-4 text-xs font-bold text-slate-700">
        <?php if ($navTentang): ?><a href="#tentang" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">🏢 Tentang</a><?php endif; ?>
        <?php if ($navLayanan): ?><a href="#layanan" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">⚙️ Kompetensi K3</a><?php endif; ?>
        <?php if ($navLayanan): ?><a href="#kalkulatorK3" class="p-2.5 rounded-xl bg-blue-50/70 text-bluebrand font-bold border border-blue-100">🧮 Simulator K3</a><?php endif; ?>
        <?php if ($navRfq): ?><a href="#rfq" class="p-2.5 rounded-xl bg-orange-50 text-orange-700 font-extrabold border border-orange-200">⚡ Permohonan RFQ</a><?php endif; ?>
        <?php if ($navRekanan): ?><a href="#rekanan" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">🤝 Rekanan (39)</a><?php endif; ?>
        <?php if ($navBerita): ?><a href="#berita" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">📰 Berita K3</a><?php endif; ?>
        <?php if ($navGaleri): ?><a href="#galeri" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">📸 Galeri Kegiatan</a><?php endif; ?>
        <?php if ($navDokumen): ?><a href="#dokumen" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">📄 Dokumen Scan</a><?php endif; ?>
        <?php if ($navSertifikat): ?><a href="#sertifikat" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">🎖️ Sertifikat Ahli</a><?php endif; ?>
        <?php if ($navKontak): ?><a href="#kontak" class="p-2.5 rounded-xl hover:bg-slate-50 border border-slate-100">📞 Kontak Kantor</a><?php endif; ?>
      </div>
      <div class="pt-4 border-t border-slate-100 mt-3 flex items-center justify-between">
        <a href="admin/index.php" class="text-xs font-bold text-orangebrand hover:underline flex items-center gap-1">
          🔐 Buka Admin Panel
        </a>
        <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>" target="_blank" class="text-xs font-bold text-emerald-600">
          WhatsApp: <?= htmlspecialchars($phone) ?> ↗
        </a>
      </div>
    </nav>
  </header>

  <main>
    <!-- Hero Section -->
    <section id="beranda" class="hero-bg relative overflow-hidden pt-32 pb-20 lg:pt-44 lg:pb-32 text-white">
      <!-- Ambient animated glow background orbs -->
      <div class="absolute -right-24 top-20 w-96 h-96 rounded-full bg-sky-400/20 blur-3xl animate-pulse-glow pointer-events-none"></div>
      <div class="absolute -left-20 bottom-16 w-80 h-80 rounded-full bg-orange-400/15 blur-3xl animate-pulse-glow pointer-events-none" style="animation-delay: -2s;"></div>
      <div class="absolute right-1/4 top-1/3 w-64 h-64 rounded-full bg-blue-400/10 blur-2xl animate-float-slow pointer-events-none"></div>

      <div class="max-w-7xl mx-auto px-5 lg:px-8 grid lg:grid-cols-[1.08fr_.92fr] gap-14 items-center relative z-10">
        <div class="reveal reveal-left">
          <div class="inline-flex items-center gap-2 rounded-full glass px-4 py-2 text-xs sm:text-sm font-semibold text-blue-100 mb-7 shadow-lg shadow-black/5 hover:border-orange-300/40 transition">
            <span class="w-2.5 h-2.5 rounded-full bg-orangebrand animate-ping"></span> 
            <span>Mitra Resmi Keselamatan dan Kesehatan Kerja (PJK3)</span>
          </div>
          <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.12] tracking-tight">
            Membangun Budaya Kerja <span class="text-orange-300">Aman, Sehat,</span> dan Produktif.
          </h1>
          <p class="mt-6 text-blue-100/90 text-base sm:text-lg leading-8 max-w-2xl">
            PT. Andrian Jaya Abadi hadir sebagai mitra strategis perusahaan di Cilegon dan nasional dalam penerapan Keselamatan dan Kesehatan Kerja (K3) yang profesional, terpercaya, dan berkelanjutan.
          </p>
          <div class="mt-9 flex flex-wrap gap-3">
            <a href="#rfq" class="rounded-full bg-orangebrand hover:bg-orange-400 text-navy font-extrabold px-7 py-4 shadow-xl shadow-orange-950/20 hover:shadow-orange-500/40 hover:-translate-y-1 transition-all duration-200 flex items-center gap-2">
              <span>Permohonan Riksa Uji (RFQ)</span> <span class="text-base">⚡</span>
            </a>
            <a href="#kalkulatorK3" class="rounded-full glass hover:bg-white/20 hover:border-white/40 px-6 py-4 font-bold text-xs sm:text-sm transition-all duration-200 flex items-center gap-2">
              <span>🧮 Simulator Riksa Uji</span> <span>↓</span>
            </a>
            <a href="#layanan" class="rounded-full glass hover:bg-white/15 px-6 py-4 font-bold text-xs sm:text-sm transition">
              Kompetensi →
            </a>
          </div>
          <div class="mt-12 flex flex-wrap gap-x-8 gap-y-4 text-sm text-blue-100">
            <span class="flex items-center gap-2 hover:text-white transition"><b class="text-orange-300">✓</b> PJK3 Berlisensi Kemnaker</span>
            <span class="flex items-center gap-2 hover:text-white transition"><b class="text-orange-300">✓</b> Ahli K3 Spesialis & NDT</span>
            <span class="flex items-center gap-2 hover:text-white transition"><b class="text-orange-300">✓</b> Berorientasi Mutu & Keselamatan</span>
          </div>
        </div>

        <div class="relative reveal reveal-right">
          <div class="absolute -inset-5 rounded-[2.5rem] bg-gradient-to-br from-orange-400/25 to-sky-300/20 blur-2xl animate-pulse-glow"></div>
          
          <!-- Interactive Floating Profile Card with 3D Tilt -->
          <div class="tilt-card relative rounded-[2rem] bg-white p-3 shadow-2xl shadow-black/25 rotate-[1deg] hover:rotate-0 transition-transform duration-300">
            <div class="tilt-sheen"></div>
            <img src="assets/page-01.jpg" alt="Sampul company profile PT Andrian Jaya Abadi" class="rounded-[1.45rem] w-full max-h-[570px] object-cover object-top">
            
            <!-- Floating Badge Top Right -->
            <div class="absolute -right-5 -top-5 rounded-2xl bg-white/95 backdrop-blur-md text-navy shadow-xl p-3 sm:p-4 border border-slate-100 animate-float-slow hidden sm:flex items-center gap-3">
              <span class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-lg shadow-sm">🛡️</span>
              <div>
                <b class="text-xs text-navy block font-extrabold leading-tight">Terdaftar Resmi</b>
                <span class="text-[10px] text-slate-500">Kemnaker RI</span>
              </div>
            </div>

            <!-- Floating Badge Bottom Left -->
            <div class="absolute -left-7 bottom-10 rounded-2xl bg-white text-navy shadow-xl p-4 sm:p-5 max-w-[220px] animate-float-reverse border border-slate-100/80">
              <div class="text-xs text-slate-500 font-semibold flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Berdiri sejak
              </div>
              <div class="text-2xl font-extrabold mt-1 text-navy">25 Feb 2021</div>
              <div class="text-xs text-slate-500 mt-1">Perusahaan Jasa K3 Cilegon</div>
            </div>
          </div>
        </div>
      </div>
      <div class="absolute bottom-0 inset-x-0 h-8 bg-gradient-to-r from-orangebrand via-orange-300 to-bluebrand" style="clip-path:polygon(0 65%,100% 0,100% 100%,0 100%)"></div>
    </section>

    <!-- Intro strip & Interactive Animated Counters -->
    <section class="relative -mt-1 bg-white border-b border-slate-100 shadow-sm z-20">
      <div class="max-w-7xl mx-auto px-5 lg:px-8 py-8 sm:py-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 lg:gap-8" id="statsMetrics">
          <div class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition">
            <span class="w-12 h-12 rounded-2xl bg-blue-50 text-bluebrand flex items-center justify-center text-xl shadow-sm shrink-0">🤝</span>
            <div>
              <div class="text-2xl sm:text-3xl font-extrabold text-navy font-mono leading-none tracking-tight">
                <span class="counter-number" data-target="<?= count($partners) ?>">0</span><span class="text-orangebrand">+</span>
              </div>
              <small class="text-slate-500 font-semibold text-xs block mt-1">Perusahaan Rekanan</small>
            </div>
          </div>
          <div class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition">
            <span class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl shadow-sm shrink-0">⚙️</span>
            <div>
              <div class="text-2xl sm:text-3xl font-extrabold text-navy font-mono leading-none tracking-tight">
                <span class="counter-number" data-target="1250">0</span><span class="text-orangebrand">+</span>
              </div>
              <small class="text-slate-500 font-semibold text-xs block mt-1">Peralatan Diuji</small>
            </div>
          </div>
          <div class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition">
            <span class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-xl shadow-sm shrink-0">🎖️</span>
            <div>
              <div class="text-2xl sm:text-3xl font-extrabold text-navy font-mono leading-none tracking-tight">
                <span class="counter-number" data-target="8">0</span><span class="text-orangebrand"> Bidang</span>
              </div>
              <small class="text-slate-500 font-semibold text-xs block mt-1">Kompetensi Ahli K3</small>
            </div>
          </div>
          <div class="flex items-center gap-3.5 p-3 rounded-2xl hover:bg-slate-50 transition">
            <span class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shadow-sm shrink-0">🛡️</span>
            <div>
              <div class="text-2xl sm:text-3xl font-extrabold text-navy font-mono leading-none tracking-tight">
                <span class="counter-number" data-target="100">0</span><span class="text-orangebrand">%</span>
              </div>
              <small class="text-slate-500 font-semibold text-xs block mt-1">Kepatuhan Regulasi</small>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="tentang" class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-5 lg:px-8 grid lg:grid-cols-2 gap-14 items-center">
        <div class="reveal relative">
          <div class="absolute -left-5 -top-5 w-28 h-28 rounded-3xl bg-orange-100"></div>
          <img src="assets/page-01.jpg" alt="Kegiatan perusahaan pada sampul profil" class="relative rounded-[2rem] shadow-soft w-full max-h-[580px] object-cover object-bottom">
          <div class="absolute -bottom-6 right-5 sm:right-10 bg-white rounded-2xl p-5 shadow-soft">
            <div class="text-3xl font-extrabold text-navy">2021</div>
            <div class="text-xs text-slate-500 mt-1">Tahun didirikan</div>
          </div>
        </div>
        <div class="reveal">
          <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Tentang Perusahaan</span>
          <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy leading-tight">Mitra strategis untuk <span class="gradient-text">keselamatan kerja.</span></h2>
          <p class="mt-6 text-slate-600 leading-8 <?= $alignTentangClass ?>">
            PT. Andrian Jaya Abadi merupakan perusahaan yang bergerak di bidang Perusahaan Jasa Keselamatan dan Kesehatan Kerja (PJK3) yang didirikan pada 25 Februari 2021 di Cilegon, Banten. Perusahaan hadir sebagai mitra strategis bagi berbagai sektor industri manufaktur, petrokimia, kelistrikan, dan maritim.
          </p>
          <p class="mt-4 text-slate-600 leading-8 <?= $alignTentangClass ?>">
            Dengan dukungan tenaga profesional yang kompeten dan berpengalaman di bidang K3, perusahaan berkomitmen memberikan layanan berkualitas tinggi yang berorientasi pada peningkatan budaya keselamatan kerja serta perlindungan terhadap tenaga kerja dan aset perusahaan.
          </p>
          <div class="mt-8 flex flex-wrap gap-4 items-center">
            <a href="<?= htmlspecialchars(getCompanyProfilePdf()) ?>" target="_blank" class="inline-flex items-center gap-2 rounded-full bg-navy text-white px-6 py-3 font-bold text-xs hover:bg-bluebrand transition">
              Unduh Company Profile (PDF) ↗
            </a>
            <a href="#dokumen" class="inline-flex items-center gap-2 text-bluebrand font-extrabold text-xs hover:text-orangebrand">
              Lihat Dokumen Legalitas Scan ↓
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Competencies / Layanan -->
    <section id="layanan" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="max-w-2xl mx-auto text-center reveal">
          <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Kompetensi & Bidang Keahlian</span>
          <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy">Fokus pada <span class="gradient-text">keselamatan industri.</span></h2>
          <p class="mt-4 text-slate-500 leading-7">Bidang kompetensi pemeriksaan, pengujian, dan sertifikasi personel resmi PT. Andrian Jaya Abadi sesuai company profile.</p>

          <!-- Interactive Competency Filter Tabs -->
          <div class="mt-8 flex flex-wrap justify-center gap-2" id="layananFilter">
            <button type="button" onclick="filterLayanan('all', this)" class="layanan-btn active rounded-full px-4 py-2 text-xs font-bold bg-navy text-white shadow-sm transition">
              Semua 8 Bidang
            </button>
            <button type="button" onclick="filterLayanan('angkat', this)" class="layanan-btn rounded-full px-4 py-2 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
              🏗️ Angkat & Elevator
            </button>
            <button type="button" onclick="filterLayanan('mesin', this)" class="layanan-btn rounded-full px-4 py-2 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
              ⚙️ Mesin & Bejana Tekan
            </button>
            <button type="button" onclick="filterLayanan('proteksi', this)" class="layanan-btn rounded-full px-4 py-2 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
              🧯 Kebakaran & Listrik
            </button>
            <button type="button" onclick="filterLayanan('inspeksi', this)" class="layanan-btn rounded-full px-4 py-2 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
              🔬 NDT & CSMS
            </button>
          </div>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-4 gap-5" id="layananGrid">
          <article class="layanan-card tilt-card reveal reveal-delay-100 rounded-3xl p-6 bg-gradient-to-br from-[#101747] to-[#1e4f91] text-white shadow-soft flex flex-col justify-between group hover:-translate-y-1.5 transition duration-300" data-service="mesin">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-white/10 grid place-items-center text-2xl group-hover:scale-110 transition">⚙</div>
              <h3 class="mt-5 text-lg font-extrabold">AK3 Pesawat Tenaga & Produksi (PTP)</h3>
              <p class="mt-2.5 text-blue-100 text-xs leading-5">Pemeriksaan dan pengujian K3 mesin perkakas, penggerak mula, transmisi tenaga & peralatan pabrik (Permenaker No. 38/2016).</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Pesawat Tenaga & Produksi (PTP)')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-orange-300 hover:text-white transition">
              Ajukan Riksa Uji PTP <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-200 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="angkat">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-600 grid place-items-center text-2xl group-hover:scale-110 transition">↕</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">AK3 Elevator & Eskalator</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Audit kelayakan dan uji beban (load test) lift penumpang, lift barang, dan eskalator gedung & industri (Permenaker No. 6/2017).</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Elevator & Eskalator')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Ajukan Uji Elevator <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-300 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="angkat">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 grid place-items-center text-2xl group-hover:scale-110 transition">🏗</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">AK3 Pesawat Angkat & Angkut (PAPA)</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Riksa uji overhead crane, mobile crane, forklift, hoist, dan alat angkut material industri (Permenaker No. 8/2020).</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Pesawat Angkat & Angkut (PAPA)')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Ajukan Uji Crane & Forklift <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-400 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="mesin">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 grid place-items-center text-2xl group-hover:scale-110 transition">♨</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">AK3 Pesawat Uap & Bejana Tekan (PUBT)</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Pemeriksaan dan pengujian boiler ketel uap, tangki timbun, air receiver tank, dan bejana tekan (Permenaker No. 37/2016).</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Bejana Tekan & Tangki Timbun (PUBT)')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Ajukan Uji Bejana & Boiler <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-100 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="proteksi">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 grid place-items-center text-2xl group-hover:scale-110 transition">🧯</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">K3 Penanggulangan Kebakaran</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Sertifikasi & lisensi spesialis proteksi kebakaran Kelas A, B (Koordinator), C (Regu), dan D (Petugas Peran Kebakaran).</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Instalasi Proteksi Kebakaran')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Ajukan Uji Hydrant & APAR <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-200 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="proteksi">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-700 grid place-items-center text-2xl group-hover:scale-110 transition">ϟ</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">K3 Kelistrikan & Penyalur Petir</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Uji resistansi grounding pembumian, instalasi penyalur petir, panel daya, dan sertifikasi teknisi K3 listrik.</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Instalasi Listrik & Penyalur Petir')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Ajukan Uji Grounding & Petir <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-300 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="inspeksi">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 grid place-items-center text-2xl group-hover:scale-110 transition">⌕</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">NDT (Non-Destructive Testing)</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Uji tak rusak bersertifikasi ASNT NDT Level II (Magnetic Particle MT & Liquid Penetrant PT) untuk integritas las & pipa.</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Uji Tak Rusak / NDT Level II')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Ajukan Inspeksi NDT <span>⚡</span>
            </a>
          </article>

          <article class="layanan-card tilt-card reveal reveal-delay-400 rounded-3xl p-6 bg-slate-50 border border-slate-100 hover:shadow-soft hover:-translate-y-1.5 transition duration-300 flex flex-col justify-between group" data-service="inspeksi">
            <div class="tilt-sheen"></div>
            <div>
              <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 grid place-items-center text-2xl group-hover:scale-110 transition">✦</div>
              <h3 class="mt-5 text-lg font-extrabold text-navy">AK3 Umum & Sertifikasi CSMS</h3>
              <p class="mt-2.5 text-slate-500 text-xs leading-5">Sistem Manajemen K3 (SMK3 PP 50/2012), CSMS PLN IP & PGAS Solution, serta pendampingan kepatuhan Ketenagakerjaan.</p>
            </div>
            <a href="#rfq" onclick="quickSelectRfq('Audit CSMS & SMK3')" class="mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand hover:text-orangebrand transition">
              Konsultasi CSMS & SMK3 <span>⚡</span>
            </a>
          </article>
        </div>

        <!-- INTERACTIVE CALCULATOR / SIMULATOR RIKSA UJI K3 -->
        <div id="kalkulatorK3" class="mt-16 bg-gradient-to-br from-slate-900 via-navy to-[#0a113b] text-white rounded-[2.5rem] p-6 sm:p-10 shadow-2xl relative overflow-hidden reveal">
          <!-- Ambient decor elements -->
          <div class="absolute -right-20 -top-20 w-72 h-72 rounded-full bg-bluebrand/20 blur-3xl pointer-events-none"></div>
          <div class="absolute -left-20 -bottom-20 w-72 h-72 rounded-full bg-orangebrand/20 blur-3xl pointer-events-none"></div>

          <div class="relative z-10">
            <div class="max-w-2xl mb-8">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-400/20 border border-orange-400/30 text-orange-300 text-xs font-extrabold uppercase tracking-widest mb-3">
                <span>🧮</span> Simulator & Estimator Interaktif
              </span>
              <h3 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                Simulasi Waktu & Tahapan <span class="text-orange-300">Riksa Uji K3</span>
              </h3>
              <p class="mt-2 text-blue-100/80 text-xs sm:text-sm leading-relaxed">
                Pilih jenis objek alat dan jumlah unit untuk melihat estimasi durasi inspeksi lapangan, acuan dasar hukum Kemnaker RI, serta berkas sertifikat yang akan diterbitkan.
              </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-8 items-start">
              <!-- Controls (Col 7) -->
              <div class="lg:col-span-7 space-y-6">
                <!-- 1. Category -->
                <div>
                  <label class="block text-xs font-bold text-blue-200 uppercase tracking-wider mb-2.5">
                    1. Pilih Jenis Peralatan / Bidang Riksa Uji:
                  </label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2" id="simServiceChips">
                    <button type="button" onclick="setSimService('angkat', this)" class="sim-chip active text-left p-2.5 rounded-xl border border-white/15 bg-white/10 hover:bg-white/20 transition text-xs font-semibold flex items-center gap-2">
                      <span>🏗️</span> <span class="truncate">Crane & Forklift</span>
                    </button>
                    <button type="button" onclick="setSimService('bejana', this)" class="sim-chip text-left p-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/20 transition text-xs font-semibold flex items-center gap-2 text-slate-300">
                      <span>♨️</span> <span class="truncate">Boiler & Bejana</span>
                    </button>
                    <button type="button" onclick="setSimService('ptp', this)" class="sim-chip text-left p-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/20 transition text-xs font-semibold flex items-center gap-2 text-slate-300">
                      <span>⚙️</span> <span class="truncate">Genset & Mesin</span>
                    </button>
                    <button type="button" onclick="setSimService('elevator', this)" class="sim-chip text-left p-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/20 transition text-xs font-semibold flex items-center gap-2 text-slate-300">
                      <span>↕️</span> <span class="truncate">Lift & Eskalator</span>
                    </button>
                    <button type="button" onclick="setSimService('listrik', this)" class="sim-chip text-left p-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/20 transition text-xs font-semibold flex items-center gap-2 text-slate-300">
                      <span>ϟ</span> <span class="truncate">Listrik & Petir</span>
                    </button>
                    <button type="button" onclick="setSimService('kebakaran', this)" class="sim-chip text-left p-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/20 transition text-xs font-semibold flex items-center gap-2 text-slate-300">
                      <span>🧯</span> <span class="truncate">Hydrant & APAR</span>
                    </button>
                  </div>
                </div>

                <!-- 2. Unit Counter -->
                <div class="grid sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-bold text-blue-200 uppercase tracking-wider mb-2">
                      2. Jumlah Unit Peralatan:
                    </label>
                    <div class="flex items-center gap-3 bg-white/10 border border-white/15 rounded-2xl p-2 w-full justify-between">
                      <button type="button" onclick="adjustSimCount(-1)" class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 active:scale-95 text-white font-extrabold text-lg flex items-center justify-center transition" aria-label="Kurangi unit">-</button>
                      <div class="text-center">
                        <span id="simCountDisplay" class="text-xl font-black font-mono text-orange-300">2</span>
                        <span class="text-xs text-blue-200 font-medium ml-1">Unit Alat</span>
                      </div>
                      <button type="button" onclick="adjustSimCount(1)" class="w-10 h-10 rounded-xl bg-orangebrand hover:bg-orange-400 active:scale-95 text-navy font-extrabold text-lg flex items-center justify-center transition" aria-label="Tambah unit">+</button>
                    </div>
                  </div>

                  <div>
                    <label class="block text-xs font-bold text-blue-200 uppercase tracking-wider mb-2">
                      3. Prioritas Pelaksanaan:
                    </label>
                    <select id="simPriority" onchange="calculateSimulator()" class="w-full px-4 py-3 rounded-2xl bg-white/10 border border-white/15 text-white text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-orangebrand">
                      <option value="reguler" class="text-navy">🟢 Reguler (Jadwal 3 - 5 Hari Kerja)</option>
                      <option value="prioritas" class="text-navy">⚡ Prioritas Cepat (1 - 2 Hari Kerja)</option>
                      <option value="darurat" class="text-navy">🚨 Urgent / Audit Segera (24 Jam Respon)</option>
                    </select>
                  </div>
                </div>

                <!-- 4. Lokasi Fasilitas -->
                <div>
                  <label class="block text-xs font-bold text-blue-200 uppercase tracking-wider mb-2">
                    4. Wilayah Lokasi Pabrik / Fasilitas:
                  </label>
                  <div class="grid grid-cols-2 sm:grid-cols-3 gap-2" id="simLocationChips">
                    <button type="button" onclick="setSimLocation('Cilegon / Banten', this)" class="sim-loc-chip active py-2 px-3 rounded-xl border border-white/15 bg-white/10 text-xs font-semibold text-center hover:bg-white/20 transition truncate">
                      🏭 Cilegon (Merak/Krakatau)
                    </button>
                    <button type="button" onclick="setSimLocation('Serang / Bojonegara', this)" class="sim-loc-chip py-2 px-3 rounded-xl border border-white/15 bg-white/5 text-xs font-semibold text-center hover:bg-white/20 transition truncate text-slate-300">
                      ⚓ Serang & Bojonegara
                    </button>
                    <button type="button" onclick="setSimLocation('Tangerang / Jabodetabek', this)" class="sim-loc-chip py-2 px-3 rounded-xl border border-white/15 bg-white/5 text-xs font-semibold text-center hover:bg-white/20 transition truncate text-slate-300">
                      🏙️ Tangerang & Jabodetabek
                    </button>
                  </div>
                </div>
              </div>

              <!-- Output Card (Col 5) -->
              <div class="lg:col-span-5 bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-6 shadow-xl relative flex flex-col justify-between">
                <div>
                  <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <span class="text-xs font-bold uppercase tracking-wider text-orange-300 flex items-center gap-1.5">
                      <span>⚡</span> Hasil Analisis Estimasi
                    </span>
                    <span id="simBadgeStatus" class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-extrabold border border-emerald-400/30">
                      Tersedia Tim Ahli
                    </span>
                  </div>

                  <!-- Dynamic Metrics -->
                  <div class="mt-4 space-y-4 text-xs">
                    <div class="bg-black/20 rounded-2xl p-3.5 border border-white/5">
                      <div class="text-[11px] text-blue-200 font-medium">Estimasi Waktu Lapangan:</div>
                      <div id="simDurationField" class="text-lg font-black text-white mt-0.5">1 Hari Kerja Pemeriksaan</div>
                      <div class="text-[10px] text-slate-400 mt-1">Uji visual, uji fungsi, & load test di lokasi pabrik</div>
                    </div>

                    <div class="bg-black/20 rounded-2xl p-3.5 border border-white/5">
                      <div class="text-[11px] text-blue-200 font-medium">Penerbitan Dokumen Resmi:</div>
                      <div id="simDurationDoc" class="text-base font-extrabold text-orange-300 mt-0.5">3 - 5 Hari Kerja (LHU + Suket K3)</div>
                      <div id="simRegulasi" class="text-[10px] text-slate-400 mt-1">Dasar Hukum: Permenaker No. 8/2020</div>
                    </div>

                    <div class="space-y-1.5 pt-1">
                      <div class="text-[11px] font-bold text-white flex items-center gap-1.5">
                        <span class="text-orange-300">✓</span> Dokumen Yang Diterbitkan:
                      </div>
                      <ul class="text-[11px] text-blue-100/80 space-y-1 pl-4 list-disc marker:text-orange-400">
                        <li>Buku Laporan Hasil Uji (LHU) resmi bernomor registrasi PJK3</li>
                        <li>Surat Keterangan K3 / Pengesahan Laik Operasi (Disnaker)</li>
                        <li>Rekomendasi teknis & perbaikan temuan keselamatan</li>
                      </ul>
                    </div>
                  </div>
                </div>

                <!-- CTA Actions -->
                <div class="mt-6 pt-4 border-t border-white/10 space-y-2.5">
                  <button type="button" onclick="transferSimToRfq()" class="w-full py-3 px-4 rounded-xl bg-orangebrand hover:bg-orange-400 active:scale-95 text-navy font-black text-xs shadow-lg transition flex items-center justify-center gap-2">
                    <span>Salin ke Form Penawaran RFQ</span> <span>↓</span>
                  </button>
                  <button type="button" onclick="sendSimToWa()" class="w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center justify-center gap-2 border border-white/15">
                    <span>Konsultasi Hasil via WhatsApp</span> <span>↗</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION: PERMOHONAN RIKSA UJI & PENAWARAN HARGA K3 ONLINE (RFQ - FASE 2) -->
    <section id="rfq" class="py-24 bg-gradient-to-b from-slate-100 via-white to-slate-50 relative overflow-hidden">
      <!-- Background subtle accents -->
      <div class="absolute -right-20 top-20 w-80 h-80 rounded-full bg-blue-100/50 blur-3xl pointer-events-none"></div>
      <div class="absolute -left-20 bottom-20 w-80 h-80 rounded-full bg-orange-100/50 blur-3xl pointer-events-none"></div>

      <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="max-w-3xl mx-auto text-center reveal mb-14">
          <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold uppercase tracking-widest mb-3">
            <span>⚡</span> Inkuiri Digital & Penawaran Cepat
          </span>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-navy leading-tight">
            Permohonan Riksa Uji & <span class="gradient-text">Penawaran K3 Online</span>
          </h2>
          <p class="mt-4 text-slate-600 text-sm sm:text-base leading-relaxed">
            Dapatkan estimasi biaya resmi, ketersediaan jadwal inspeksi, dan konsultasi teknis dari tim Ahli K3 Spesialis PT. Andrian Jaya Abadi untuk peralatan & instalasi industri perusahaan Anda.
          </p>
        </div>

        <div class="grid lg:grid-cols-[1fr_1.35fr] gap-10 items-start">
          <!-- Left: Information & Workflow -->
          <div class="space-y-6 reveal">
            <!-- Card 1: 4 Easy Steps -->
            <div class="bg-navy text-white rounded-3xl p-7 sm:p-8 shadow-xl relative overflow-hidden">
              <div class="text-xs font-bold text-orangebrand uppercase tracking-wider mb-2">Proses Transparan & Terstandar Kemnaker</div>
              <h3 class="text-xl sm:text-2xl font-extrabold mb-6">4 Langkah Pengajuan Riksa Uji K3</h3>
              
              <div class="space-y-5 text-xs sm:text-sm">
                <div class="flex items-start gap-3.5">
                  <span class="w-7 h-7 rounded-full bg-orangebrand text-navy font-black flex items-center justify-center shrink-0 text-xs">1</span>
                  <div>
                    <b class="text-white block text-sm">Isi Formulir Online (RFQ)</b>
                    <span class="text-blue-100 text-xs leading-relaxed">Lengkapi nama perusahaan, PIC, bidang pengujian K3, serta estimasi unit alat.</span>
                  </div>
                </div>

                <div class="flex items-start gap-3.5">
                  <span class="w-7 h-7 rounded-full bg-orangebrand text-navy font-black flex items-center justify-center shrink-0 text-xs">2</span>
                  <div>
                    <b class="text-white block text-sm">Terbitkan Nomor Tiket RFQ</b>
                    <span class="text-blue-100 text-xs leading-relaxed">Sistem langsung menerbitkan tiket RFQ unik dan terhubung otomatis ke WhatsApp operasional.</span>
                  </div>
                </div>

                <div class="flex items-start gap-3.5">
                  <span class="w-7 h-7 rounded-full bg-orangebrand text-navy font-black flex items-center justify-center shrink-0 text-xs">3</span>
                  <div>
                    <b class="text-white block text-sm">Penawaran Biaya & Jadwal Tim Ahli</b>
                    <span class="text-blue-100 text-xs leading-relaxed">Tim PJK3 kami mengonfirmasi ketersediaan jadwal Ahli K3 dan mengirim Surat Penawaran resmi.</span>
                  </div>
                </div>

                <div class="flex items-start gap-3.5">
                  <span class="w-7 h-7 rounded-full bg-orangebrand text-navy font-black flex items-center justify-center shrink-0 text-xs">4</span>
                  <div>
                    <b class="text-white block text-sm">Pelaksanaan Uji & Laporan Kemnaker</b>
                    <span class="text-blue-100 text-xs leading-relaxed">Inspeksi di lapangan, uji beban/fungsi, hingga penerbitan Surat Keterangan / Sertifikat Layak K3.</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 2: Contact Info & Operational Guarantee -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm space-y-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                  🛡️
                </div>
                <div>
                  <b class="text-navy text-sm block">Legalitas PJK3 Kemnaker Terjamin</b>
                  <p class="text-slate-500 text-xs">SKP PJK3 RI No. 5/104/AS.02.00/I/2022 & Personel Bersertifikat</p>
                </div>
              </div>

              <div class="border-t border-slate-100 pt-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">Butuh respons mendesak hari ini?</span>
                <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=Halo%20PT.%20Andrian%20Jaya%20Abadi,%20kami%20butuh%20riksa%20uji%20segera." target="_blank" rel="noopener" class="font-extrabold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                  <span>💬</span> Fast Track WA ↗
                </a>
              </div>
            </div>

            <!-- Card 3: Interactive Inspection Simulator (Simulasi Cepat K3) -->
            <div class="bg-gradient-to-br from-blue-50/90 via-indigo-50/60 to-white rounded-3xl p-6 sm:p-7 border border-blue-100 shadow-sm space-y-4">
              <div class="flex items-center gap-2 text-xs font-extrabold text-bluebrand uppercase tracking-wider">
                <span>🧮</span> Simulasi Cepat Kebutuhan K3
              </div>
              <h4 class="font-extrabold text-navy text-sm sm:text-base leading-snug">Pilih Objek Uji untuk Rekomendasi Cepat</h4>
              
              <div class="space-y-3 text-xs">
                <div>
                  <label class="block font-bold text-slate-700 mb-1">Objek Peralatan Industri:</label>
                  <select id="simAlatSelect" onchange="updateSimulasiK3()" class="w-full px-3 py-2.5 rounded-xl border border-blue-200 bg-white font-medium text-slate-700 text-xs focus:ring-2 focus:ring-bluebrand">
                    <option value="crane">Overhead Crane / Mobile Crane / Hoist</option>
                    <option value="forklift">Forklift / Reach Truck / Pallet Mover</option>
                    <option value="boiler">Ketel Uap Boiler / Bejana Tekan / Receiver Tank</option>
                    <option value="elevator">Elevator Penumpang / Lift Barang / Eskalator</option>
                    <option value="petir">Instalasi Penyalur Petir & Grounding</option>
                    <option value="hydrant">Instalasi Proteksi Kebakaran & Hydrant</option>
                    <option value="genset">Genset / Motor Penggerak & Turbin</option>
                    <option value="ndt">Uji Tak Rusak / NDT Sambungan Las Pipa</option>
                  </select>
                </div>

                <div class="p-3.5 bg-white rounded-2xl border border-blue-100 space-y-1.5 shadow-sm" id="simOutputBox">
                  <div class="text-[11px] text-slate-400 font-semibold">Dasar Regulasi Kemnaker RI:</div>
                  <div class="font-extrabold text-navy text-xs" id="simRegulasiText">Permenaker No. 8 Tahun 2020 (PAPA)</div>
                  <div class="text-[11px] text-slate-400 font-semibold pt-1">Metode Pengujian Utama:</div>
                  <div class="text-[11px] text-bluebrand font-semibold leading-relaxed" id="simMetodeText">Visual Inspection, NDT Hook/Weld, Uji Fungsi Safety Device & Load Test</div>
                </div>

                <button type="button" onclick="applySimulasiToRfq()" class="w-full py-3 px-4 rounded-xl bg-bluebrand hover:bg-navy text-white font-extrabold text-xs transition flex items-center justify-center gap-1.5 shadow hover:shadow-md">
                  <span>⚡ Terapkan Otomatis ke Form RFQ</span>
                </button>
              </div>
            </div>
          </div>

          <!-- Right: Interactive RFQ Form Card -->
          <div class="bg-white rounded-3xl p-7 sm:p-9 border border-slate-200/90 shadow-xl reveal relative">
            <h3 class="text-xl font-extrabold text-navy">Formulir Pengajuan Riksa Uji K3</h3>
            <p class="text-xs text-slate-500 mt-1 mb-6">Silakan lengkapi data di bawah ini untuk menerima penawaran harga resmi.</p>

            <!-- Success Alert if redirected -->
            <?php if (isset($_GET['rfq_success']) && !empty($_GET['ticket'])): ?>
              <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
                <div class="flex items-center gap-2 font-extrabold text-sm text-emerald-900 mb-1">
                  <span>✅</span> Permohonan Berhasil Didaftarkan!
                </div>
                <p>Nomor Tiket: <b class="font-mono text-navy font-extrabold"><?= htmlspecialchars($_GET['ticket']) ?></b></p>
                <p class="mt-1 text-slate-600">Tim PT. Andrian Jaya Abadi sedang memproses penawaran Anda.</p>
                <?php if (!empty($_GET['wa'])): ?>
                  <a href="<?= htmlspecialchars($_GET['wa']) ?>" target="_blank" class="mt-3 inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#20c875] text-white font-extrabold text-xs shadow hover:bg-[#17b968] transition">
                    Konfirmasi via WhatsApp Sekarang ↗
                  </a>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <form id="rfqForm" action="rfq-submit.php" method="POST" class="space-y-4">
              <input type="hidden" name="ajax" value="1">

              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Nama Perusahaan / PT / Instansi <span class="text-rose-500">*</span></label>
                  <input type="text" name="company_name" required placeholder="Contoh: PT. Krakatau Steel..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Nama Penanggung Jawab (PIC) <span class="text-rose-500">*</span></label>
                  <input type="text" name="pic_name" required placeholder="Contoh: Bpk. Bambang Wijaya" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
                </div>
              </div>

              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp / Telepon <span class="text-rose-500">*</span></label>
                  <input type="tel" name="phone" required placeholder="Contoh: 0812-3456-7890" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Email Perusahaan / PIC</label>
                  <input type="email" name="email" placeholder="pic@perusahaan.co.id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Fasilitas / Kawasan Industri</label>
                <input type="text" name="location" placeholder="Contoh: Kawasan Industri Cilegon / Bojonegara Serang" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Bidang Layanan Riksa Uji K3 <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Pesawat Angkat & Angkut (PAPA)" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Angkat & Angkut (Crane, Forklift)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Pesawat Tenaga & Produksi (PTP)" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Tenaga & Produksi (Genset, Mesin)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Bejana Tekan & Tangki Timbun (PUBT)" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Bejana Tekan (Boiler, Kompresor)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Elevator & Eskalator" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Elevator & Eskalator (Lift Penumpang/Barang)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Instalasi Proteksi Kebakaran" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Proteksi Kebakaran (Hydrant, Alarm, Sprinkler)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Instalasi Listrik & Penyalur Petir" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Listrik & Penyalur Petir (Grounding)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Uji Tak Rusak / NDT Level II" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">NDT Level II (MT & PT Weld Test)</span>
                  </label>
                  <label class="flex items-center gap-2 p-2 rounded-xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="service_type[]" value="Audit CSMS & SMK3" class="rounded text-bluebrand focus:ring-bluebrand">
                    <span class="font-medium text-slate-700 text-[11px]">Audit CSMS & SMK3 PP 50/2012</span>
                  </label>
                </div>
              </div>

              <div class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Estimasi Jumlah & Jenis Alat</label>
                  <input type="text" name="equipment_count" placeholder="Contoh: 2 Forklift 3T, 1 Crane 10T" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
                </div>
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Rencana Tanggal Pelaksanaan</label>
                  <input type="date" name="preferred_date" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50">
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan / Spesifikasi Kebutuhan</label>
                <textarea name="notes" rows="2" placeholder="Sebutkan kebutuhan seperti uji berkala tahunan, sertifikasi alat baru, uji beban, atau persiapan audit..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand bg-slate-50/50"></textarea>
              </div>

              <div id="rfqErrorMessage" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium"></div>

              <button type="submit" id="rfqSubmitBtn" class="w-full py-4 rounded-2xl bg-gradient-to-r from-orangebrand via-orange-500 to-amber-500 hover:from-orange-500 hover:to-orangebrand text-navy font-extrabold text-sm sm:text-base shadow-lg shadow-orange-500/25 transition transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                <span id="rfqBtnText">Kirim Permohonan & Buka WhatsApp ⚡</span>
                <span id="rfqBtnSpinner" class="hidden animate-spin">⏳</span>
              </button>

              <p class="text-[11px] text-center text-slate-400">
                Data Anda aman dan hanya digunakan untuk keperluan penerbitan penawaran harga & penjadwalan resmi PJK3.
              </p>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION: PERUSAHAAN REKANAN (DAFTAR PERUSAHAAN REKANAN) -->
    <section id="rekanan" class="py-24 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="max-w-3xl mx-auto text-center reveal">
          <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 text-bluebrand text-xs font-extrabold uppercase tracking-widest mb-3 border border-blue-100">
            <span>🤝</span> Kemitraan & Portofolio Klien
          </span>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-navy">
            Daftar <span class="gradient-text">Perusahaan Rekanan</span>
          </h2>
          <p class="mt-4 text-slate-600 leading-relaxed text-sm sm:text-base">
            Dipercaya oleh <b><?= count($partners) ?> perusahaan industri manufaktur, rumah sakit, petrokimia, dan BUMN nasional</b> sebagai mitra pengujian K3, audit kepatuhan, dan sertifikasi peralatan keselamatan kerja.
          </p>

          <!-- Search Box for Partners -->
          <div class="mt-8 max-w-md mx-auto relative">
            <input type="text" id="rekananSearchInput" placeholder="Cari nama rekanan (misal: Krakatau, RSUD, Molindo)..." onkeyup="searchRekanan(this.value)" class="w-full pl-11 pr-10 py-3 bg-white border border-slate-200 rounded-full text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand shadow-sm transition">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">🔍</span>
            <button type="button" id="rekananClearSearch" onclick="clearRekananSearch()" class="hidden absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 text-xs font-bold">✕</button>
          </div>

          <div id="rekananCountStatus" class="mt-3 text-xs text-slate-500 font-medium">
            Menampilkan <span id="rekananVisibleCount" class="font-extrabold text-bluebrand"><?= count($partners) ?></span> dari <?= count($partners) ?> perusahaan mitra
          </div>
        </div>

        <!-- Interactive Animated Logo Marquee Ribbon with Accessible Controls -->
        <div class="mt-12 reveal">
          <div class="flex items-center justify-between text-xs text-slate-500 mb-2.5 px-2">
            <span class="font-bold flex items-center gap-1.5 text-navy">
              <span class="w-2 h-2 rounded-full bg-bluebrand"></span> Mitra & Portofolio Industri
            </span>
            <button type="button" id="marqueeToggleBtn" onclick="toggleMarquee()" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[11px] transition shadow-xs" aria-label="Jeda atau putar animasi rekanan">
              <span id="marqueeToggleIcon">⏸️</span> <span id="marqueeToggleText">Jeda Animasi</span>
            </button>
          </div>
          
          <div class="overflow-hidden py-4 border-y border-slate-100 relative bg-white/70 backdrop-blur-sm rounded-2xl shadow-sm">
            <div id="marqueeTrackEl" class="marquee-track flex items-center gap-8 px-4">
              <?php 
                // Loop partners twice for infinite loop
                $marqueeList = array_merge($partners, $partners);
                foreach ($marqueeList as $pMarquee): 
              ?>
                <div class="flex items-center gap-2.5 px-4 py-2 rounded-xl bg-slate-50 border border-slate-100 shrink-0 hover:bg-white hover:border-blue-200 transition shadow-sm">
                  <?php if (!empty($pMarquee['logo'])): ?>
                    <img loading="lazy" src="<?= htmlspecialchars($pMarquee['logo']) ?>" alt="<?= htmlspecialchars($pMarquee['name']) ?>" class="h-8 max-w-[80px] object-contain">
                  <?php else: ?>
                    <span class="w-6 h-6 rounded-lg bg-navy text-orangebrand text-[10px] font-black flex items-center justify-center">
                      <?= strtoupper(substr($pMarquee['name'], 0, 2)) ?>
                    </span>
                  <?php endif; ?>
                  <span class="text-xs font-bold text-navy truncate max-w-[140px]"><?= htmlspecialchars($pMarquee['name']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Partners Grid: STRICTLY ONLY LOGO & COMPANY NAME WITH 3D TILT -->
        <div class="mt-10 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-4 sm:gap-6" id="rekananGrid">
          <?php foreach ($partners as $partner): ?>
            <div class="rekanan-card tilt-card reveal bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-xl hover:border-bluebrand/40 hover:-translate-y-2 transition-all duration-300 flex flex-col items-center justify-between group cursor-default text-center" data-name="<?= strtolower(htmlspecialchars($partner['name'])) ?>">
              <div class="tilt-sheen"></div>
              <!-- Big Crisp Logo Canvas -->
              <div class="w-full h-28 sm:h-32 rounded-xl bg-gradient-to-b from-slate-50/90 via-white to-slate-50/50 border border-slate-100 flex items-center justify-center p-3.5 mb-3.5 group-hover:bg-white group-hover:border-bluebrand/20 group-hover:shadow-inner transition duration-300">
                <?php if (!empty($partner['logo'])): ?>
                  <img loading="lazy" src="<?= htmlspecialchars($partner['logo']) ?>" alt="<?= htmlspecialchars($partner['name']) ?>" class="max-h-20 sm:max-h-24 max-w-[90%] object-contain group-hover:scale-110 transition-transform duration-300 filter drop-shadow-sm">
                <?php else: ?>
                  <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-navy to-bluebrand text-orangebrand font-black text-2xl flex items-center justify-center shadow-md">
                    <?= strtoupper(substr($partner['name'], 4, 2) ?: substr($partner['name'], 0, 2)) ?>
                  </div>
                <?php endif; ?>
              </div>

              <!-- Company Name Only -->
              <h3 class="font-extrabold text-navy text-xs sm:text-sm leading-snug group-hover:text-bluebrand transition line-clamp-2">
                <?= htmlspecialchars($partner['name']) ?>
              </h3>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Empty State for Search -->
        <div id="rekananEmptyState" class="hidden text-center py-12">
          <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mb-3">🔍</div>
          <h4 class="font-extrabold text-navy text-base">Tidak Ada Rekanan Ditemukan</h4>
          <p class="text-xs text-slate-500 mt-1">Silakan coba dengan kata kunci lain atau hapus filter pencarian.</p>
          <button type="button" onclick="clearRekananSearch()" class="mt-4 px-4 py-2 rounded-full bg-slate-100 hover:bg-slate-200 text-navy text-xs font-bold transition">Reset Pencarian</button>
        </div>

        <!-- Partners Trust Banner -->
        <div class="mt-14 rounded-3xl bg-navy text-white p-8 sm:p-10 shadow-xl flex flex-col md:flex-row items-center justify-between gap-6 reveal">
          <div>
            <div class="text-xs text-orange-300 font-extrabold uppercase tracking-widest">Kolaborasi Berkelanjutan</div>
            <h4 class="text-xl sm:text-2xl font-extrabold mt-1">Ingin Bergabung dalam Daftar Rekanan PT. Andrian Jaya Abadi?</h4>
            <p class="text-blue-100 text-xs sm:text-sm mt-2 max-w-xl">
              Kami siap memberikan solusi pengujian K3, audit kepatuhan regulasi, dan sertifikasi peralatan industri Anda secara profesional dan efisien.
            </p>
          </div>
          <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=Halo%20PT.%20Andrian%20Jaya%20Abadi,%20kami%20tertarik%20untuk%20kerjasama%20rekanan%20layanan%20K3." target="_blank" rel="noopener" class="px-6 py-3.5 rounded-full bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs sm:text-sm shadow-lg shrink-0 transition">
            Konsultasi Kerjasama Rekanan ↗
          </a>
        </div>
      </div>
    </section>

    <!-- SECTION: BERITA & ARTIKEL K3 TERKINI -->
    <section id="berita" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal">
          <div>
            <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Edukasi & Regulasi</span>
            <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy">
              Berita & Artikel <span class="gradient-text">K3 Terkini</span>
            </h2>
            <p class="mt-4 text-slate-500 max-w-xl leading-relaxed">
              Dapatkan informasi terkini mengenai regulasi ketenagakerjaan, tips keselamatan kerja, dan ulasan teknis inspeksi industri.
            </p>
          </div>
          <a href="berita.php" class="inline-flex shrink-0 rounded-full border border-slate-200 text-navy hover:border-navy px-6 py-3 font-bold text-xs transition">
            Lihat Semua Berita →
          </a>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <?php foreach ($newsList as $item): ?>
            <article class="reveal tilt-card bg-slate-50 rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-soft transition flex flex-col group">
              <div class="tilt-sheen"></div>
              <div class="relative h-56 bg-slate-200 overflow-hidden">
                <img loading="lazy" src="<?= !empty($item['image']) ? htmlspecialchars($item['image']) : 'assets/page-01.jpg' ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <span class="absolute top-4 left-4 rounded-full bg-white/95 px-3 py-1 text-[11px] font-extrabold text-bluebrand shadow-sm">
                  <?= htmlspecialchars($item['category']) ?>
                </span>
              </div>
              <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                <div>
                  <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                    <span>📅 <?= formatDateIndo($item['created_at']) ?></span>
                    <span>&bull;</span>
                    <span>✍ <?= htmlspecialchars($item['author']) ?></span>
                  </div>
                  <h3 class="text-lg font-extrabold text-navy leading-snug group-hover:text-bluebrand transition">
                    <a href="berita-detail.php?id=<?= $item['id'] ?>"><?= htmlspecialchars($item['title']) ?></a>
                  </h3>
                  <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 <?= $alignBeritaClass ?>">
                    <?= !empty($item['excerpt']) ? htmlspecialchars($item['excerpt']) : htmlspecialchars(substr($item['content'], 0, 150) . '...') ?>
                  </p>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-200/60 flex items-center justify-between">
                  <a href="berita-detail.php?id=<?= $item['id'] ?>" class="text-xs font-bold text-bluebrand hover:text-orangebrand flex items-center gap-1">
                    Baca Selengkapnya <span>→</span>
                  </a>
                  <span class="text-[11px] text-slate-400"><?= $item['views'] ?>x dibaca</span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- SECTION: GALERI KEGIATAN (FOTO & VIDEO) -->
    <section id="galeri" class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 reveal">
          <div>
            <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Dokumentasi Kerja</span>
            <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy">
              Galeri <span class="gradient-text">Foto & Video Kegiatan</span>
            </h2>
            <p class="mt-4 text-slate-500 max-w-xl leading-relaxed">
              Dokumentasi aktivitas riksa uji lapangan, pelatihan keselamatan kerja, dan inspeksi berkala di fasilitas rekanan.
            </p>
          </div>
          <div class="flex flex-wrap gap-2" id="galleryFilter">
            <button onclick="filterGallery('all', this)" class="gallery-btn active rounded-full px-5 py-2 text-xs font-bold bg-navy text-white transition">Semua</button>
            <button onclick="filterGallery('foto', this)" class="gallery-btn rounded-full px-5 py-2 text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition">📷 Foto Kegiatan</button>
            <button onclick="filterGallery('video', this)" class="gallery-btn rounded-full px-5 py-2 text-xs font-bold bg-white text-slate-600 border border-slate-200 hover:bg-slate-100 transition">🎬 Video Dokumentasi</button>
          </div>
        </div>

        <!-- Gallery Grid -->
        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-6" id="galleryContainer">
          <?php foreach ($galleryList as $gal): ?>
            <div class="gallery-card tilt-card reveal rounded-2xl overflow-hidden bg-white border border-slate-200/80 shadow-sm hover:shadow-soft transition flex flex-col" data-type="<?= $gal['type'] ?>">
              <div class="tilt-sheen"></div>
              <div class="relative h-60 bg-slate-900 overflow-hidden cursor-pointer" onclick="openMedia('<?= htmlspecialchars($gal['type']) ?>', '<?= htmlspecialchars($gal['media_url']) ?>', '<?= htmlspecialchars($gal['title']) ?>')">
                <img loading="lazy" src="<?= !empty($gal['thumbnail']) ? htmlspecialchars($gal['thumbnail']) : (!empty($gal['media_url']) && !str_starts_with($gal['media_url'], 'http') ? htmlspecialchars($gal['media_url']) : 'assets/page-01.jpg') ?>" alt="<?= htmlspecialchars($gal['title']) ?>" class="w-full h-full object-cover">
                
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase <?= $gal['type'] === 'video' ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white' ?> shadow">
                  <?= $gal['type'] === 'video' ? '▶ Video' : '📷 Foto' ?>
                </span>

                <?php if ($gal['type'] === 'video'): ?>
                  <div class="absolute inset-0 flex items-center justify-center bg-black/30 hover:bg-black/40 transition">
                    <div class="w-14 h-14 rounded-full bg-orangebrand text-navy flex items-center justify-center text-xl font-extrabold shadow-2xl pl-1">
                      ▶
                    </div>
                  </div>
                <?php endif; ?>

                <span class="absolute bottom-3 right-3 rounded-full bg-navy/85 backdrop-blur-sm text-white text-[11px] px-3 py-1">
                  <?= htmlspecialchars($gal['category']) ?>
                </span>
              </div>

              <div class="p-5 flex-1 flex flex-col justify-between">
                <div>
                  <h3 class="font-extrabold text-navy text-sm leading-snug"><?= htmlspecialchars($gal['title']) ?></h3>
                  <?php if (!empty($gal['description'])): ?>
                    <p class="mt-2 text-xs text-slate-500 leading-relaxed line-clamp-2"><?= htmlspecialchars($gal['description']) ?></p>
                  <?php endif; ?>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                  <span>📅 <?= formatDateIndo($gal['date_taken']) ?></span>
                  <button type="button" onclick="openMedia('<?= htmlspecialchars($gal['type']) ?>', '<?= htmlspecialchars($gal['media_url']) ?>', '<?= htmlspecialchars($gal['title']) ?>')" class="text-bluebrand font-bold hover:text-orangebrand">
                    Lihat <?= $gal['type'] === 'video' ? 'Video' : 'Foto' ?> ↗
                  </button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- SECTION: DOKUMEN SCAN (LEGALITAS & ADMINISTRASI) -->
    <section id="dokumen" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 reveal">
          <div>
            <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Legalitas Resmi</span>
            <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy">Dokumen Perusahaan & Scan Legalitas</h2>
            <p class="mt-4 text-slate-500 max-w-2xl leading-7">Pratinjau pindaian dokumen legalitas, NIB, akta, dan administrasi operasional PT. Andrian Jaya Abadi.</p>
          </div>
          <div class="flex items-center gap-3 shrink-0">
            <a href="admin/dokumen.php?action=create" class="inline-flex rounded-full border border-orangebrand text-orangebrand hover:bg-orangebrand hover:text-navy px-5 py-3 font-bold text-xs transition">
              + Upload Dokumen
            </a>
            <a href="<?= htmlspecialchars(getCompanyProfilePdf()) ?>" target="_blank" class="inline-flex rounded-full bg-navy text-white px-6 py-3 font-bold text-xs hover:bg-bluebrand transition">
              Buka PDF Lengkap ↗
            </a>
          </div>
        </div>

        <div class="mt-9 flex flex-wrap gap-2" id="docFilters">
          <button data-filter="all" class="doc-filter-btn active rounded-full px-5 py-2.5 text-xs font-bold bg-navy text-white">Semua dokumen</button>
          <button data-filter="legal" class="doc-filter-btn rounded-full px-5 py-2.5 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Legalitas</button>
          <button data-filter="company" class="doc-filter-btn rounded-full px-5 py-2.5 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Administrasi</button>
          <button data-filter="certificate" class="doc-filter-btn rounded-full px-5 py-2.5 text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200">Sertifikasi & Lisensi</button>
        </div>

        <div id="docGrid" class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <?php foreach ($docList as $doc): ?>
            <button class="doc-card tilt-card reveal group text-left rounded-2xl overflow-hidden bg-white border border-slate-200/80 shadow-sm hover:shadow-soft transition" data-category="<?= htmlspecialchars($doc['category']) ?>" onclick="openDocModal('<?= htmlspecialchars($doc['file_path']) ?>', '<?= htmlspecialchars($doc['title']) ?>', '<?= htmlspecialchars($doc['doc_number'] ?? '') ?>')">
              <div class="tilt-sheen"></div>
              <div class="relative h-64 bg-slate-100 overflow-hidden">
                <?php if (str_ends_with(strtolower($doc['file_path']), '.pdf')): ?>
                  <div class="w-full h-full flex flex-col items-center justify-center bg-rose-50 text-rose-700 p-4 text-center">
                    <span class="text-3xl mb-2">📄</span>
                    <b class="text-xs">Dokumen PDF Scan</b>
                    <span class="text-[10px] text-slate-500 mt-1">Klik untuk membuka berkas</span>
                  </div>
                <?php else: ?>
                  <img loading="lazy" src="<?= htmlspecialchars($doc['file_path']) ?>" alt="<?= htmlspecialchars($doc['title']) ?>" class="w-full h-full object-cover object-top">
                <?php endif; ?>
                <span class="absolute top-3 left-3 rounded-full bg-white/95 px-3 py-1 text-[10px] font-extrabold tracking-wide text-bluebrand shadow-sm">
                  <?= htmlspecialchars($doc['tag']) ?>
                </span>
                <?php if (!empty($doc['page_number'])): ?>
                  <span class="absolute bottom-3 right-3 rounded-full bg-navy/90 text-white text-[11px] px-3 py-1">
                    Hal. <?= $doc['page_number'] ?>
                  </span>
                <?php endif; ?>
              </div>
              <div class="p-4">
                <b class="block text-xs sm:text-sm text-navy leading-snug line-clamp-2"><?= htmlspecialchars($doc['title']) ?></b>
                <?php if (!empty($doc['doc_number'])): ?>
                  <div class="text-[10px] text-slate-400 mt-1 font-mono truncate"><?= htmlspecialchars($doc['doc_number']) ?></div>
                <?php endif; ?>
                <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-bluebrand group-hover:text-orangebrand transition">
                  Perbesar dokumen <span>↗</span>
                </span>
              </div>
            </button>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- SECTION: SERTIFIKAT & LISENSI PERSONEL K3 -->
    <section id="sertifikat" class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 reveal">
          <div>
            <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Kompetensi Terakreditasi</span>
            <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy">
              Sertifikat & Lisensi <span class="gradient-text">Ahli K3</span>
            </h2>
            <p class="mt-4 text-slate-500 max-w-2xl leading-relaxed">
              Bukti kualifikasi dan kompetensi resmi personel Ahli K3 PT. Andrian Jaya Abadi yang diterbitkan oleh Kementerian Ketenagakerjaan RI dan BNSP.
            </p>
          </div>
          <a href="admin/sertifikat.php?action=create" class="inline-flex rounded-full border border-slate-300 text-navy hover:bg-navy hover:text-white px-5 py-3 font-bold text-xs transition">
            + Upload Sertifikat Baru
          </a>
        </div>

        <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($certList as $cert): ?>
            <div class="reveal tilt-card bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm hover:shadow-soft transition flex flex-col justify-between group">
              <div class="tilt-sheen"></div>
              <div>
                <div class="flex items-center justify-between mb-4">
                  <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 text-[10px] font-extrabold tracking-wide">
                    <?= htmlspecialchars($cert['cert_type']) ?>
                  </span>
                  <span class="flex items-center gap-1.5 text-[10px] font-extrabold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> <?= htmlspecialchars($cert['status']) ?>
                  </span>
                </div>

                <h3 class="font-extrabold text-navy text-sm sm:text-base leading-snug group-hover:text-bluebrand transition">
                  <?= htmlspecialchars($cert['title']) ?>
                </h3>

                <div class="mt-4 p-3 bg-slate-50 rounded-xl space-y-1.5 text-xs text-slate-600">
                  <div class="flex justify-between">
                    <span class="text-slate-400">Pemegang:</span>
                    <b class="text-navy"><?= htmlspecialchars($cert['holder_name']) ?></b>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-slate-400">Penerbit:</span>
                    <span><?= htmlspecialchars($cert['issuer'] ?? 'Kemnaker RI') ?></span>
                  </div>
                  <?php if (!empty($cert['cert_number'])): ?>
                    <div class="flex justify-between text-[11px]">
                      <span class="text-slate-400">No. SK/Reg:</span>
                      <span class="font-mono text-slate-700"><?= htmlspecialchars($cert['cert_number']) ?></span>
                    </div>
                  <?php endif; ?>
                </div>
              </div>

              <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-[11px] text-slate-400">
                  <?= !empty($cert['valid_until']) ? 'Berlaku s/d ' . formatDateIndo($cert['valid_until']) : 'Sertifikat Aktif' ?>
                </span>
                <button type="button" onclick="openDocModal('<?= htmlspecialchars($cert['file_path']) ?>', '<?= htmlspecialchars($cert['title']) ?> (<?= htmlspecialchars($cert['holder_name']) ?>)', '<?= htmlspecialchars($cert['cert_number'] ?? '') ?>')" class="text-xs font-bold text-bluebrand hover:text-orangebrand flex items-center gap-1">
                  Lihat Sertifikat ↗
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Vision & Mission -->
    <section id="visi-misi" class="py-24 hero-bg text-white relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-5 lg:px-8 relative z-10">
        <div class="text-center reveal">
          <span class="text-orange-300 font-extrabold tracking-[.18em] text-xs uppercase">Arah & Tujuan</span>
          <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold">Visi dan Misi Perusahaan</h2>
        </div>
        <div class="mt-12 grid lg:grid-cols-[.8fr_1.2fr] gap-6">
          <div class="reveal rounded-[2rem] p-8 sm:p-10 bg-gradient-to-br from-orange-400 to-orange-200 text-navy shadow-xl">
            <div class="text-4xl">◎</div>
            <h3 class="mt-6 text-2xl font-extrabold">Visi</h3>
            <p class="mt-4 leading-8 font-semibold">
              Menjadi perusahaan jasa keselamatan dan kesehatan kerja (PJK3) yang profesional, terpercaya, dan berdaya saing nasional dalam mewujudkan budaya kerja yang aman, sehat, produktif, dan berkelanjutan.
            </p>
          </div>
          <div class="reveal rounded-[2rem] p-8 sm:p-10 glass">
            <div class="text-4xl text-orange-300">✦</div>
            <h3 class="mt-6 text-2xl font-extrabold">Misi</h3>
            <ol class="mt-5 space-y-4 text-blue-50 leading-7">
              <li class="flex gap-4"><b class="text-orange-300">01</b><span>Memberikan layanan jasa K3 yang berkualitas, profesional, dan sesuai dengan standar serta regulasi yang berlaku.</span></li>
              <li class="flex gap-4"><b class="text-orange-300">02</b><span>Membantu perusahaan meningkatkan penerapan sistem manajemen K3 secara efektif dan berkelanjutan.</span></li>
              <li class="flex gap-4"><b class="text-orange-300">03</b><span>Mengembangkan kompetensi sumber daya manusia melalui pelatihan, sertifikasi, dan pendampingan di bidang K3.</span></li>
              <li class="flex gap-4"><b class="text-orange-300">04</b><span>Membangun kemitraan jangka panjang berdasarkan integritas, kepercayaan, dan kepuasan layanan.</span></li>
              <li class="flex gap-4"><b class="text-orange-300">05</b><span>Berkontribusi menciptakan lingkungan kerja yang aman, sehat, dan produktif untuk mendukung pertumbuhan industri nasional.</span></li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Struktur Tim Organisasi -->
    <section id="tim" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="text-center reveal">
          <span class="text-bluebrand font-extrabold tracking-[.18em] text-xs uppercase">Sumber Daya Manusia</span>
          <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-navy">Struktur Organisasi & Tenaga Ahli</h2>
          <p class="mt-4 text-slate-500">Personel kompeten berlisensi Kementerian Ketenagakerjaan RI.</p>
        </div>
        <div class="mt-12 max-w-4xl mx-auto">
          <!-- Direktur -->
          <div class="mx-auto max-w-sm rounded-2xl bg-gradient-to-r from-navy to-bluebrand p-6 text-center text-white shadow-soft hover:shadow-lg transition">
            <div class="text-xs uppercase tracking-widest text-blue-100 font-bold"><?= htmlspecialchars($team['director']['title'] ?? 'Direktur') ?></div>
            <b class="block mt-2 text-xl"><?= htmlspecialchars($team['director']['name'] ?? 'Noldi Andrian, S.Kom') ?></b>
            <?php if (!empty($team['director']['subtitle'])): ?>
              <small class="text-[11px] text-blue-200 block mt-0.5"><?= htmlspecialchars($team['director']['subtitle']) ?></small>
            <?php endif; ?>
          </div>
          <div class="h-8 w-px bg-blue-200 mx-auto"></div>

          <!-- Manager HRD / Operasional -->
          <div class="mx-auto max-w-sm rounded-2xl bg-white border border-slate-200 p-5 text-center shadow-sm hover:shadow-md transition">
            <div class="text-xs uppercase tracking-widest text-bluebrand font-bold"><?= htmlspecialchars($team['hrd']['title'] ?? 'Manager HRD') ?></div>
            <b class="block mt-2 text-lg text-navy"><?= htmlspecialchars($team['hrd']['name'] ?? 'Dina Septia Rizki, SE') ?></b>
            <?php if (!empty($team['hrd']['subtitle'])): ?>
              <small class="text-[11px] text-slate-500 block mt-0.5"><?= htmlspecialchars($team['hrd']['subtitle']) ?></small>
            <?php endif; ?>
          </div>
          <div class="h-8 w-px bg-blue-200 mx-auto"></div>
          <div class="h-px bg-blue-200 max-w-5xl mx-auto"></div>

          <!-- Grid Tenaga Ahli K3 Spesialis -->
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
            <?php foreach (($team['experts'] ?? []) as $expert): ?>
              <div class="rounded-2xl bg-slate-50 p-5 border border-slate-200/90 shadow-sm text-center hover:bg-white hover:border-blue-200 hover:shadow-md hover:-translate-y-1 transition duration-200 group">
                <b class="text-navy block text-sm sm:text-base group-hover:text-bluebrand transition"><?= htmlspecialchars($expert['name']) ?></b>
                <p class="text-xs sm:text-sm text-bluebrand font-bold mt-1.5 leading-snug"><?= htmlspecialchars($expert['role']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION: FAQ INTERAKTIF (PERTANYAAN UMUM SEPUTAR PJK3) -->
    <section id="faq" class="py-24 bg-white border-t border-slate-100">
      <div class="max-w-5xl mx-auto px-5 lg:px-8">
        <div class="text-center reveal mb-14">
          <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 text-bluebrand text-xs font-extrabold uppercase tracking-widest mb-3 border border-blue-100">
            <span>💡</span> Panduan & Konsultasi Regulasi
          </span>
          <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-navy">
            Pertanyaan yang <span class="gradient-text">Sering Diajukan</span>
          </h2>
          <p class="mt-4 text-slate-500 max-w-2xl mx-auto leading-relaxed text-sm sm:text-base">
            Pelajari hal-hal penting seputar kewajiban riksa uji berkala, masa berlaku sertifikat Kemnaker, dan proses inspeksi K3 di PT. Andrian Jaya Abadi.
          </p>
        </div>

        <!-- Accordion Container -->
        <div class="space-y-4" id="faqAccordion">
          <!-- Item 1 -->
          <div class="faq-item reveal bg-slate-50 border border-slate-200/90 rounded-2xl overflow-hidden transition shadow-sm hover:border-blue-200 is-open">
            <button type="button" class="faq-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left font-extrabold text-navy text-sm sm:text-base focus:outline-none" aria-expanded="true">
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-blue-100 text-bluebrand font-black text-xs flex items-center justify-center shrink-0">01</span>
                Mengapa perusahaan wajib melakukan Pemeriksaan & Pengujian (Riksa Uji) K3 berkala?
              </span>
              <span class="faq-arrow text-slate-400 font-bold transition-transform duration-300 ml-4 shrink-0 text-lg">▾</span>
            </button>
            <div class="faq-answer px-5 sm:px-6 pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/50 pt-4">
              Pemeriksaan dan pengujian (Riksa Uji) K3 merupakan amanat undang-undang yang diatur dalam <b>UU No. 1 Tahun 1970</b> tentang Keselamatan Kerja dan peraturan turunan menteri tenaga kerja. Tujuannya adalah untuk:
              <ul class="list-disc pl-5 mt-2 space-y-1.5 text-slate-600">
                <li>Mencegah terjadinya insiden atau kecelakaan kerja fatal yang disebabkan oleh kegagalan mekanikal atau elektrikal.</li>
                <li>Memastikan peralatan industri (seperti boiler, crane, lift, bejana tekan, genset, instalasi petir) dalam kondisi aman dan prima untuk dioperasikan.</li>
                <li>Memenuhi audit kepatuhan hukum (compliance) dari Pengawas Ketenagakerjaan Pemerintah dan sertifikasi audit internasional seperti ISO 45001 dan CSMS.</li>
              </ul>
            </div>
          </div>

          <!-- Item 2 -->
          <div class="faq-item reveal bg-slate-50 border border-slate-200/90 rounded-2xl overflow-hidden transition shadow-sm hover:border-blue-200">
            <button type="button" class="faq-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left font-extrabold text-navy text-sm sm:text-base focus:outline-none" aria-expanded="false">
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-orange-100 text-orange-600 font-black text-xs flex items-center justify-center shrink-0">02</span>
                Berapa lama masa berlaku Surat Keterangan / Lisensi K3 Kemnaker RI?
              </span>
              <span class="faq-arrow text-slate-400 font-bold transition-transform duration-300 ml-4 shrink-0 text-lg">▾</span>
            </button>
            <div class="faq-answer px-5 sm:px-6 pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/50 pt-4">
              Masa berlaku Surat Keterangan (Suket) Kelayakan K3 umumnya berlaku selama <b>1 (satu) tahun</b> untuk Pesawat Angkat & Angkut (crane, forklift), Elevator, dan Instalasi Penyalur Petir, serta <b>2 (dua) tahun</b> untuk Bejana Tekan dan Tangki Timbun sesuai regulasi Permenaker masing-masing objek. Sebelum masa berlaku habis, perusahaan diwajibkan melakukan re-sertifikasi / pengujian berkala agar legalitas operasional alat tetap aktif.
            </div>
          </div>

          <!-- Item 3 -->
          <div class="faq-item reveal bg-slate-50 border border-slate-200/90 rounded-2xl overflow-hidden transition shadow-sm hover:border-blue-200">
            <button type="button" class="faq-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left font-extrabold text-navy text-sm sm:text-base focus:outline-none" aria-expanded="false">
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 font-black text-xs flex items-center justify-center shrink-0">03</span>
                Bagaimana tahapan pengajuan dari penawaran RFQ hingga penerbitan sertifikat?
              </span>
              <span class="faq-arrow text-slate-400 font-bold transition-transform duration-300 ml-4 shrink-0 text-lg">▾</span>
            </button>
            <div class="faq-answer px-5 sm:px-6 pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/50 pt-4">
              Alur kerja layanan kami sangat terstruktur dan cepat:
              <ol class="list-decimal pl-5 mt-2 space-y-1 text-slate-600">
                <li><b>Pengajuan RFQ:</b> Anda mengisi formulir online di website ini dan sistem menerbitkan tiket resmi.</li>
                <li><b>Penerbitan Surat Penawaran:</b> Tim kami mengonfirmasi rincian teknis dan mengirim penawaran biaya resmi.</li>
                <li><b>Pelaksanaan Riksa Uji Lapangan:</b> Ahli K3 Spesialis kami hadir ke lokasi industri Anda untuk melaksanakan inspeksi visual, NDT, uji fungsi, dan uji beban.</li>
                <li><b>Penyusunan Laporan & Pengesahan Kemnaker:</b> Laporan teknis resmi diserahkan ke Dinas Tenaga Kerja setempat / Kemnaker RI untuk pengesahan Surat Keterangan Layak K3.</li>
              </ol>
            </div>
          </div>

          <!-- Item 4 -->
          <div class="faq-item reveal bg-slate-50 border border-slate-200/90 rounded-2xl overflow-hidden transition shadow-sm hover:border-blue-200">
            <button type="button" class="faq-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left font-extrabold text-navy text-sm sm:text-base focus:outline-none" aria-expanded="false">
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 font-black text-xs flex items-center justify-center shrink-0">04</span>
                Apakah PT. Andrian Jaya Abadi dapat melayani inspeksi di luar wilayah Cilegon/Banten?
              </span>
              <span class="faq-arrow text-slate-400 font-bold transition-transform duration-300 ml-4 shrink-0 text-lg">▾</span>
            </button>
            <div class="faq-answer px-5 sm:px-6 pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/50 pt-4">
              <b>Tentu saja!</b> Meskipun berkantor pusat di Cilegon, Banten sebagai salah satu episentrum industri terpadat di Indonesia, tim Ahli K3 Spesialis kami siap dimobilisasi untuk melayani perusahaan di seluruh wilayah Jabodetabek, Jawa Barat, Jawa Tengah, Jawa Timur, hingga pulau Sumatera dan seluruh wilayah Indonesia.
            </div>
          </div>

          <!-- Item 5 -->
          <div class="faq-item reveal bg-slate-50 border border-slate-200/90 rounded-2xl overflow-hidden transition shadow-sm hover:border-blue-200">
            <button type="button" class="faq-trigger w-full flex items-center justify-between p-5 sm:p-6 text-left font-extrabold text-navy text-sm sm:text-base focus:outline-none" aria-expanded="false">
              <span class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-cyan-100 text-cyan-700 font-black text-xs flex items-center justify-center shrink-0">05</span>
                Apa bukti legalitas resmi penunjukan PJK3 PT. Andrian Jaya Abadi?
              </span>
              <span class="faq-arrow text-slate-400 font-bold transition-transform duration-300 ml-4 shrink-0 text-lg">▾</span>
            </button>
            <div class="faq-answer px-5 sm:px-6 pb-6 text-xs sm:text-sm text-slate-600 leading-relaxed border-t border-slate-200/50 pt-4">
              PT. Andrian Jaya Abadi memegang Surat Keputusan Penunjukan (SKP) PJK3 dari Kementerian Ketenagakerjaan RI No. <b>5/104/AS.02.00/I/2022</b>, NIB: <b>1210000300645</b>, akta pendirian resmi notaris, serta didukung Tenaga Ahli K3 Spesialis berlisensi Kemnaker dan NDT Level II ASNT. Pindaian dokumen resmi dapat diperiksa langsung pada bagian <a href="#dokumen" class="text-bluebrand font-bold underline">Dokumen Legalitas Scan</a> di website ini.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact & Kantor -->
    <section id="kontak" class="py-24 bg-slate-50">
      <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="rounded-[2.5rem] overflow-hidden shadow-soft grid lg:grid-cols-[.9fr_1.1fr]">
          <div class="hero-bg text-white p-8 sm:p-12 flex flex-col justify-between">
            <div>
              <span class="text-orange-300 text-xs font-extrabold tracking-[.18em] uppercase">Hubungi Kami</span>
              <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold leading-tight">Mari wujudkan lingkungan kerja yang lebih aman.</h2>
              <p class="mt-5 text-blue-100 leading-7">
                Silakan hubungi PT. Andrian Jaya Abadi untuk konsultasi riksa uji K3, penawaran sertifikasi peralatan, dan kerjasama rekanan industri.
              </p>
              <div class="mt-9 space-y-5">
                <a href="tel:<?= htmlspecialchars($phone) ?>" class="flex gap-4 items-center group">
                  <span class="w-12 h-12 rounded-xl glass grid place-items-center text-xl">☎</span>
                  <span>
                    <small class="block text-blue-200">Telepon</small>
                    <b class="group-hover:text-orange-300 text-sm sm:text-base"><?= htmlspecialchars($phone) ?></b>
                  </span>
                </a>
                <a href="mailto:<?= htmlspecialchars($email) ?>" class="flex gap-4 items-center group">
                  <span class="w-12 h-12 rounded-xl glass grid place-items-center text-xl">✉</span>
                  <span>
                    <small class="block text-blue-200">Email Resmi</small>
                    <b class="group-hover:text-orange-300 break-all text-sm sm:text-base"><?= htmlspecialchars($email) ?></b>
                  </span>
                </a>
              </div>
            </div>

            <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=Halo%20PT.%20Andrian%20Jaya%20Abadi,%20saya%20ingin%20berkonsultasi%20mengenai%20layanan%20K3." target="_blank" rel="noopener" class="inline-flex mt-9 rounded-full bg-[#20c875] hover:bg-[#17b968] text-white px-7 py-4 font-extrabold transition shadow-lg items-center justify-center gap-2">
              Chat WhatsApp Langsung ↗
            </a>
          </div>

          <div class="bg-white p-8 sm:p-12 flex flex-col justify-between">
            <div>
              <h3 class="text-2xl font-extrabold text-navy">Alamat Kantor</h3>
              <div class="mt-7 space-y-7">
                <div>
                  <div class="flex items-center gap-2 text-bluebrand font-extrabold">
                    <span>⌖</span> Kantor Pusat
                  </div>
                  <p class="mt-2 text-slate-600 leading-relaxed text-sm"><?= htmlspecialchars($addressCentral) ?></p>
                  <a class="inline-flex mt-2 text-xs font-bold text-bluebrand hover:text-orangebrand" target="_blank" rel="noopener" href="<?= htmlspecialchars($mapsLink) ?>">
                    Lihat petunjuk Google Maps ↗
                  </a>
                </div>
                <div class="border-t border-slate-100 pt-6">
                  <div class="flex items-center gap-2 text-bluebrand font-extrabold">
                    <span>⌖</span> Kantor Cabang
                  </div>
                  <p class="mt-2 text-slate-600 leading-relaxed text-sm"><?= htmlspecialchars($addressBranch) ?></p>
                  <a class="inline-flex mt-2 text-xs font-bold text-bluebrand hover:text-orangebrand" target="_blank" rel="noopener" href="<?= htmlspecialchars($mapsLink) ?>">
                    Lihat petunjuk lokasi ↗
                  </a>
                </div>
              </div>
            </div>

            <div class="mt-8 rounded-2xl bg-gradient-to-r from-blue-50 to-orange-50 p-5 border border-slate-100 flex items-center justify-between">
              <div>
                <b class="text-navy text-sm">PT. Andrian Jaya Abadi</b>
                <p class="text-xs text-slate-500 mt-0.5">Perusahaan Jasa Keselamatan & Kesehatan Kerja (PJK3)</p>
              </div>
              <a href="admin/login.php" class="px-3.5 py-1.5 rounded-lg bg-navy text-white text-xs font-bold hover:bg-bluebrand transition">
                Login Admin
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="bg-[#0d143d] text-white">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 py-12 flex flex-col md:flex-row gap-6 justify-between items-center border-b border-white/10">
      <div class="flex items-center gap-3">
        <img src="<?= htmlspecialchars(getSiteLogo()) ?>" class="w-12 h-12 rounded-xl bg-white p-1 object-contain" alt="Logo">
        <div>
          <b class="brand tracking-wide">PT. ANDRIAN JAYA ABADI</b>
          <p class="text-xs text-blue-200 mt-0.5">Jasa Keselamatan dan Kesehatan Kerja (PJK3) • Cilegon, Banten</p>
        </div>
      </div>
      <div class="flex flex-wrap items-center justify-center gap-5 text-xs text-blue-200">
        <a href="#tentang" class="hover:text-white">Tentang</a>
        <a href="#layanan" class="hover:text-white">Kompetensi</a>
        <a href="#rekanan" class="hover:text-white">Rekanan</a>
        <a href="#berita" class="hover:text-white">Berita</a>
        <a href="#galeri" class="hover:text-white">Galeri</a>
        <a href="#dokumen" class="hover:text-white">Dokumen</a>
        <a href="#sertifikat" class="hover:text-white">Sertifikat</a>
        <a href="#faq" class="hover:text-white">FAQ</a>
        <a href="admin/index.php" class="text-orangebrand hover:underline font-bold">🔐 Admin Panel</a>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-5 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between text-xs text-blue-300/80">
      <div>© <?= date('Y') ?> PT. Andrian Jaya Abadi. Seluruh hak cipta dilindungi.</div>
      <div class="mt-2 sm:mt-0">Sistem Portal PJK3 & Content Management</div>
    </div>
  </footer>

  <!-- Floating Action Buttons: Back to Top & WhatsApp -->
  <div class="fixed bottom-6 right-6 z-40 flex flex-col items-end gap-3 pointer-events-none">
    <!-- Back to Top Button with Circular SVG Scroll Meter -->
    <button id="backToTopBtn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" aria-label="Kembali ke atas" class="opacity-0 pointer-events-none translate-y-3 transition-all duration-300 w-12 h-12 rounded-full bg-white text-navy shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 focus:outline-none relative group border border-slate-200">
      <!-- SVG Circular Progress Ring -->
      <svg class="w-12 h-12 -rotate-90 pointer-events-none absolute inset-0" viewBox="0 0 48 48">
        <circle class="text-slate-100" stroke-width="3" stroke="currentColor" fill="none" r="20" cx="24" cy="24" />
        <circle id="scrollProgressCircle" class="text-orangebrand transition-all duration-75" stroke-dasharray="125.66" stroke-dashoffset="125.66" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none" r="20" cx="24" cy="24" />
      </svg>
      <svg class="w-5 h-5 text-navy group-hover:text-bluebrand transition relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"></path></svg>
    </button>

    <!-- Quick Consultation Drawer & Floating WhatsApp Hub -->
    <div class="pointer-events-auto relative flex flex-col items-end">
      <!-- Quick Consult Drawer (Popup) -->
      <div id="quickConsultDrawer" class="is-hidden absolute bottom-16 right-0 w-80 sm:w-96 bg-white rounded-3xl shadow-2xl border border-slate-100 p-5 mb-2 z-50 text-slate-700">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
          <div class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg">💬</span>
            <div>
              <b class="text-xs text-navy block font-extrabold leading-tight">Konsultasi Cepat K3</b>
              <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span> Tim Online Siap Melayani
              </span>
            </div>
          </div>
          <button type="button" onclick="toggleQuickConsult()" class="text-slate-400 hover:text-slate-600 p-1 text-sm font-bold" aria-label="Tutup">✕</button>
        </div>

        <p class="text-xs text-slate-500 mt-3 mb-2 font-medium">Pilih topik riksa uji untuk terhubung langsung ke WhatsApp tim teknis:</p>
        
        <div class="space-y-1.5">
          <button type="button" onclick="quickChatWa('Riksa Uji Pesawat Angkat & Angkut (Crane, Forklift)')" class="w-full text-left p-2.5 rounded-xl border border-slate-100 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition text-xs font-semibold flex items-center justify-between text-navy group">
            <span>🏗️ Uji Crane & Forklift</span>
            <span class="text-slate-400 group-hover:text-bluebrand">↗</span>
          </button>
          <button type="button" onclick="quickChatWa('Riksa Uji Bejana Tekan & Boiler (PUBT)')" class="w-full text-left p-2.5 rounded-xl border border-slate-100 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition text-xs font-semibold flex items-center justify-between text-navy group">
            <span>♨️ Uji Boiler & Bejana Tekan</span>
            <span class="text-slate-400 group-hover:text-bluebrand">↗</span>
          </button>
          <button type="button" onclick="quickChatWa('Uji Kelistrikan & Penyalur Petir')" class="w-full text-left p-2.5 rounded-xl border border-slate-100 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition text-xs font-semibold flex items-center justify-between text-navy group">
            <span>ϟ Uji Grounding & Petir</span>
            <span class="text-slate-400 group-hover:text-bluebrand">↗</span>
          </button>
          <button type="button" onclick="quickChatWa('Sertifikasi Personel Ahli K3 & CSMS')" class="w-full text-left p-2.5 rounded-xl border border-slate-100 bg-slate-50 hover:bg-blue-50 hover:border-blue-200 transition text-xs font-semibold flex items-center justify-between text-navy group">
            <span>📜 Sertifikasi Ahli K3 & CSMS</span>
            <span class="text-slate-400 group-hover:text-bluebrand">↗</span>
          </button>
        </div>

        <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
          <span class="text-[10px] text-slate-400">Respons rata-rata: &lt; 5 Menit</span>
          <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=Halo%20PT.%20Andrian%20Jaya%20Abadi,%20saya%20ingin%20konsultasi%20langsung." target="_blank" class="text-xs font-extrabold text-[#20c875] hover:underline flex items-center gap-1">
            Chat Langsung ↗
          </a>
        </div>
      </div>

      <!-- Floating WhatsApp Button with Toggle Trigger -->
      <div class="flex items-center gap-2">
        <button type="button" onclick="toggleQuickConsult()" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-white/95 backdrop-blur-md border border-slate-200/90 text-navy text-xs font-extrabold shadow-lg hover:border-bluebrand hover:bg-blue-50 transition">
          <span>💬</span> Konsultasi Cepat
        </button>
        <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=Halo%20PT.%20Andrian%20Jaya%20Abadi,%20saya%20ingin%20konsultasi%20layanan%20K3." target="_blank" rel="noopener" aria-label="WhatsApp Kami" class="w-14 h-14 rounded-full bg-[#20c875] text-white shadow-2xl flex items-center justify-center text-2xl hover:scale-110 active:scale-95 transition-transform duration-200 relative">
          <span class="absolute inset-0 rounded-full bg-[#20c875] animate-ping opacity-30 pointer-events-none"></span>
          <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.158.572 4.187 1.571 5.941l-1.571 5.828 5.998-1.573c1.701.936 3.659 1.47 5.742 1.47 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/></svg>
        </a>
      </div>
    </div>
  </div>

  <!-- Document / Certificate Image Lightbox Modal -->
  <div id="imageModal" class="modal fixed inset-0 z-50 bg-slate-950/90 items-center justify-center p-4" role="dialog" aria-modal="true">
    <button onclick="closeDocModal()" class="absolute top-5 right-5 text-white text-4xl hover:text-orangebrand transition" aria-label="Tutup">×</button>
    <div class="max-w-4xl max-h-full flex flex-col items-center">
      <img id="modalImage" src="" alt="Pratinjau berkas" class="max-h-[80vh] max-w-full object-contain rounded-xl shadow-2xl">
      <div class="text-center mt-4">
        <p id="modalCaption" class="text-white text-base font-bold"></p>
        <p id="modalSub" class="text-slate-400 text-xs mt-1 font-mono"></p>
      </div>
    </div>
  </div>

  <!-- Video Player Modal -->
  <div id="videoModal" class="modal fixed inset-0 z-50 bg-slate-950/95 items-center justify-center p-4">
    <button onclick="closeVideoModal()" class="absolute top-5 right-5 text-white text-4xl hover:text-orangebrand transition" aria-label="Tutup">×</button>
    <div class="w-full max-w-4xl max-h-[85vh] flex flex-col">
      <div id="videoPlayerContainer" class="aspect-video w-full bg-black rounded-2xl overflow-hidden shadow-2xl"></div>
      <p id="videoCaption" class="text-white text-center font-bold text-sm mt-4"></p>
    </div>
  </div>

  <!-- RFQ Success Modal (Fase 2) -->
  <div id="rfqSuccessModal" class="modal fixed inset-0 z-50 bg-slate-950/80 items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-7 sm:p-9 max-w-lg w-full shadow-2xl text-center relative animate-scaleUp">
      <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-4 font-black">
        ✓
      </div>
      <h3 class="text-xl sm:text-2xl font-extrabold text-navy">Permohonan Berhasil Terkirim!</h3>
      <p class="text-xs sm:text-sm text-slate-500 mt-2">
        Data pengajuan riksa uji K3 Anda telah masuk ke sistem PT. Andrian Jaya Abadi. Tim kami akan segera menyiapkan estimasi penawaran resmi.
      </p>

      <div class="mt-5 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-left">
        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nomor Tiket RFQ Resmi</div>
        <div class="flex items-center justify-between mt-1">
          <span id="rfqModalTicket" class="text-xl font-mono font-black text-navy">RFQ-XXXX</span>
          <button type="button" onclick="copyTicket()" class="px-2.5 py-1 rounded-lg bg-blue-50 text-bluebrand text-xs font-bold hover:bg-blue-100 transition">
            Salin 📋
          </button>
        </div>
        <div class="text-[11px] text-slate-600 mt-2 border-t border-slate-200 pt-2" id="rfqModalSummary">
          Layanan: ...
        </div>
      </div>

      <div class="mt-6 flex flex-col sm:flex-row gap-3">
        <a id="rfqModalWaBtn" href="#" target="_blank" class="flex-1 py-3.5 px-5 rounded-xl bg-[#20c875] hover:bg-[#17b968] text-white font-extrabold text-xs sm:text-sm shadow-lg flex items-center justify-center gap-2 transition">
          <span>💬</span> Konfirmasi via WhatsApp ↗
        </a>
        <button type="button" onclick="closeRfqModal()" class="py-3.5 px-5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
          Tutup
        </button>
      </div>
    </div>
  </div>

  <script>
    // 1. Document Lightbox
    function openDocModal(filePath, title, sub) {
      if (filePath.toLowerCase().endsWith('.pdf')) {
        window.open(filePath, '_blank');
        return;
      }
      document.getElementById('modalImage').src = filePath;
      document.getElementById('modalCaption').textContent = title;
      document.getElementById('modalSub').textContent = sub || '';
      document.getElementById('imageModal').classList.add('open');
      document.body.style.overflow = 'hidden';
    }

    function closeDocModal() {
      document.getElementById('imageModal').classList.remove('open');
      document.body.style.overflow = '';
    }

    // 2. Media Viewer (Photo / Video)
    function openMedia(type, url, title) {
      if (type === 'video') {
        const container = document.getElementById('videoPlayerContainer');
        if (url.includes('youtube.com') || url.includes('youtu.be')) {
          container.innerHTML = `<iframe src="${url}?autoplay=1" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
        } else {
          container.innerHTML = `<video src="${url}" controls autoplay class="w-full h-full"></video>`;
        }
        document.getElementById('videoCaption').textContent = title;
        document.getElementById('videoModal').classList.add('open');
        document.body.style.overflow = 'hidden';
      } else {
        openDocModal(url, title, '');
      }
    }

    function closeVideoModal() {
      document.getElementById('videoPlayerContainer').innerHTML = '';
      document.getElementById('videoModal').classList.remove('open');
      document.body.style.overflow = '';
    }

    // 3. Document Filter Buttons
    document.querySelectorAll('.doc-filter-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.doc-filter-btn').forEach(b => {
          b.classList.remove('bg-navy', 'text-white');
          b.classList.add('bg-slate-100', 'text-slate-600');
        });
        btn.classList.add('bg-navy', 'text-white');
        btn.classList.remove('bg-slate-100', 'text-slate-600');

        const filter = btn.dataset.filter;
        document.querySelectorAll('#docGrid .doc-card').forEach(card => {
          if (filter === 'all' || card.dataset.category === filter) {
            card.style.display = 'block';
          } else {
            card.style.display = 'none';
          }
        });
      });
    });

    // 4. Gallery Filter
    function filterGallery(type, btn) {
      document.querySelectorAll('.gallery-btn').forEach(b => {
        b.classList.remove('bg-navy', 'text-white');
        b.classList.add('bg-white', 'text-slate-600');
      });
      btn.classList.add('bg-navy', 'text-white');
      btn.classList.remove('bg-white', 'text-slate-600');

      document.querySelectorAll('#galleryContainer .gallery-card').forEach(card => {
        if (type === 'all' || card.dataset.type === type) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // 5. Layanan / Competency Filter Tabs
    function filterLayanan(category, btn) {
      document.querySelectorAll('.layanan-btn').forEach(b => {
        b.classList.remove('bg-navy', 'text-white', 'shadow-sm');
        b.classList.add('bg-slate-100', 'text-slate-600');
      });
      btn.classList.add('bg-navy', 'text-white', 'shadow-sm');
      btn.classList.remove('bg-slate-100', 'text-slate-600');

      document.querySelectorAll('#layananGrid .layanan-card').forEach(card => {
        if (category === 'all' || card.dataset.service === category) {
          card.style.display = 'flex';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // 6. Quick Select RFQ from Layanan Card
    function quickSelectRfq(serviceName) {
      const checkboxes = document.querySelectorAll('input[name="service_type[]"]');
      checkboxes.forEach(cb => {
        if (cb.value.includes(serviceName) || serviceName.includes(cb.value)) {
          cb.checked = true;
          cb.closest('label').classList.add('bg-orange-50', 'border-orangebrand');
        }
      });
    }

    // 7. Interactive Inspection Simulator
    const simDatabase = {
      crane: {
        reg: 'Permenaker No. 8 Tahun 2020 (Pesawat Angkat & Angkut)',
        methods: 'Visual Inspection, NDT Hook/Weld, Uji Fungsi Limit Switch, Deflection & Load Test 125%',
        service: 'Pesawat Angkat & Angkut (PAPA)',
        defaultCount: '1 Overhead Crane'
      },
      forklift: {
        reg: 'Permenaker No. 8 Tahun 2020 (PAPA)',
        methods: 'Pemeriksaan Garpu (Fork), Uji Mast & Chain, Uji Rem, Steering, dan Beban Operasional',
        service: 'Pesawat Angkat & Angkut (PAPA)',
        defaultCount: '2 Unit Forklift'
      },
      boiler: {
        reg: 'Permenaker No. 37 Tahun 2016 (Pesawat Uap & Bejana Tekan)',
        methods: 'Ketebalan Dinding (UT Thickness), Uji Safety Valve, Hydrostatic Test & Uji Pembakaran',
        service: 'Bejana Tekan & Tangki Timbun (PUBT)',
        defaultCount: '1 Boiler Ketel Uap'
      },
      elevator: {
        reg: 'Permenaker No. 6 Tahun 2017 (Elevator & Eskalator)',
        methods: 'Uji Governor, Safety Gear Rem Darurat, Interlock Pintu Otomatis & Uji Beban Penuh',
        service: 'Elevator & Eskalator',
        defaultCount: '2 Lift Penumpang'
      },
      petir: {
        reg: 'Permenaker No. 2 Tahun 1989 (Instalasi Penyalur Petir)',
        methods: 'Pengukuran Tahanan Pembumian (Grounding Tester max 5 Ohm), Sambungan Hantaran & Head Terminal',
        service: 'Instalasi Listrik & Penyalur Petir',
        defaultCount: '1 Sistem Penyalur Petir'
      },
      hydrant: {
        reg: 'Permenaker No. 4 Tahun 1980 & SNI Proteksi Kebakaran',
        methods: 'Uji Tekanan Aliran (Flow Rate & Static Pressure), Uji Jockey/Main Fire Pump, Nozzle & Hose Box',
        service: 'Instalasi Proteksi Kebakaran',
        defaultCount: '1 Jaringan Hydrant'
      },
      genset: {
        reg: 'Permenaker No. 38 Tahun 2016 (Pesawat Tenaga & Produksi)',
        methods: 'Pemeriksaan Governor, Emisi, Vibrasi, Safety Interlock, Insulation Test Generator',
        service: 'Pesawat Tenaga & Produksi (PTP)',
        defaultCount: '1 Genset Diesel'
      },
      ndt: {
        reg: 'Standar ASME / AWS / ASNT SNT-TC-1A Level II',
        methods: 'Magnetic Particle Testing (MT) & Liquid Penetrant Testing (PT) Sambungan Las',
        service: 'Uji Tak Rusak / NDT Level II',
        defaultCount: 'Inspeksi Titik Las Pipa'
      }
    };

    function updateSimulasiK3() {
      const select = document.getElementById('simAlatSelect');
      const val = select.value;
      const data = simDatabase[val];
      if (data) {
        document.getElementById('simRegulasiText').textContent = data.reg;
        document.getElementById('simMetodeText').textContent = data.methods;
      }
    }

    function applySimulasiToRfq() {
      const select = document.getElementById('simAlatSelect');
      const val = select.value;
      const data = simDatabase[val];
      if (!data) return;

      // Select matching checkbox in RFQ form
      const checkboxes = document.querySelectorAll('input[name="service_type[]"]');
      checkboxes.forEach(cb => {
        if (cb.value.includes(data.service) || data.service.includes(cb.value)) {
          cb.checked = true;
          cb.closest('label').classList.add('bg-orange-50', 'border-orangebrand');
        }
      });

      // Fill equipment count input if empty
      const countInput = document.querySelector('input[name="equipment_count"]');
      if (countInput && !countInput.value.trim()) {
        countInput.value = data.defaultCount;
      }

      // Smooth scroll to form
      document.getElementById('rfqForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // 8. FAQ Accordion Handler (Modern accessible intrinsic animation)
    document.querySelectorAll('.faq-trigger').forEach(btn => {
      btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        const isOpen = item.classList.contains('is-open');

        // Close others for clean accordion experience
        document.querySelectorAll('.faq-item').forEach(i => {
          i.classList.remove('is-open');
          i.querySelector('.faq-trigger')?.setAttribute('aria-expanded', 'false');
        });

        if (!isOpen) {
          item.classList.add('is-open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });

    // 9. Realtime Search for Partners (Strictly Name-Only)
    function searchRekanan(keyword) {
      const q = keyword.toLowerCase().trim();
      const clearBtn = document.getElementById('rekananClearSearch');
      if (clearBtn) {
        if (q.length > 0) clearBtn.classList.remove('hidden');
        else clearBtn.classList.add('hidden');
      }

      let count = 0;
      document.querySelectorAll('#rekananGrid .rekanan-card').forEach(card => {
        const name = card.dataset.name || '';
        if (!q || name.includes(q)) {
          card.style.display = 'flex';
          count++;
        } else {
          card.style.display = 'none';
        }
      });

      const countEl = document.getElementById('rekananVisibleCount');
      if (countEl) countEl.textContent = count;

      const emptyEl = document.getElementById('rekananEmptyState');
      if (emptyEl) {
        if (count === 0) emptyEl.classList.remove('hidden');
        else emptyEl.classList.add('hidden');
      }
    }

    function clearRekananSearch() {
      const input = document.getElementById('rekananSearchInput');
      if (input) {
        input.value = '';
        searchRekanan('');
      }
    }

    // 10. Animated Number Counters
    let countersStarted = false;
    function startCounters() {
      if (countersStarted) return;
      countersStarted = true;

      document.querySelectorAll('.counter-number').forEach(el => {
        const target = parseInt(el.dataset.target, 10) || 0;
        const duration = 1800; // ms
        const startTime = performance.now();

        function updateCount(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          // Ease out expo formula
          const easeOut = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress);
          const currentVal = Math.floor(easeOut * target);
          el.textContent = currentVal.toLocaleString('id-ID');

          if (progress < 1) {
            requestAnimationFrame(updateCount);
          } else {
            el.textContent = target.toLocaleString('id-ID');
          }
        }
        requestAnimationFrame(updateCount);
      });
    }

    const statsEl = document.getElementById('statsMetrics');
    if (statsEl) {
      const statsObserver = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
          startCounters();
          statsObserver.unobserve(statsEl);
        }
      }, { threshold: 0.2 });
      statsObserver.observe(statsEl);
    }

    // 11. Scroll Spy & Back to Top Toggle with Circular SVG Progress Ring & Header Elevation
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    const sections = [];
    navLinks.forEach(link => {
      const targetId = link.getAttribute('href');
      if (targetId && targetId !== '#') {
        const sec = document.querySelector(targetId);
        if (sec) sections.push({ link, sec });
      }
    });

    const backToTopBtn = document.getElementById('backToTopBtn');
    const scrollProgressBar = document.getElementById('scrollProgressBar');
    const scrollProgressCircle = document.getElementById('scrollProgressCircle');
    const mainHeader = document.getElementById('mainHeader');
    const circleCircumference = 125.66; // 2 * PI * 20

    function handleScrollDynamics() {
      const scrolled = window.scrollY;
      const scrollable = document.documentElement.scrollHeight - window.innerHeight;
      const ratio = scrollable > 0 ? Math.min(Math.max(scrolled / scrollable, 0), 1) : 0;

      // Top Progress bar fallback if browser lacks CSS scroll-timeline
      if (scrollProgressBar && !CSS.supports('animation-timeline', 'scroll()')) {
        scrollProgressBar.style.transform = `scaleX(${ratio})`;
      }

      // Circular SVG Progress Ring on Back to Top Button
      if (scrollProgressCircle) {
        const offset = circleCircumference - (circleCircumference * ratio);
        scrollProgressCircle.style.strokeDashoffset = offset;
      }

      // Header Dynamic Shrink & Elevation
      if (mainHeader) {
        if (scrolled > 40) {
          mainHeader.classList.add('header-scrolled');
        } else {
          mainHeader.classList.remove('header-scrolled');
        }
      }

      // Back to top button visibility
      if (scrolled > 350) {
        backToTopBtn?.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-3');
        backToTopBtn?.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
      } else {
        backToTopBtn?.classList.add('opacity-0', 'pointer-events-none', 'translate-y-3');
        backToTopBtn?.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
      }

      // Scroll Spy highlighting
      const scrollPos = scrolled + 120;
      let currentSectionId = '';
      for (let i = sections.length - 1; i >= 0; i--) {
        const { sec } = sections[i];
        if (sec.offsetTop <= scrollPos) {
          currentSectionId = sec.getAttribute('id');
          break;
        }
      }

      navLinks.forEach(link => {
        if (link.getAttribute('href') === '#' + currentSectionId) {
          link.classList.add('active-spy');
        } else {
          link.classList.remove('active-spy');
        }
      });
    }

    window.addEventListener('scroll', handleScrollDynamics, { passive: true });
    handleScrollDynamics();

    // 12. Accessible Marquee Pause & Resume Control
    let marqueeIsPaused = false;
    function toggleMarquee() {
      const track = document.getElementById('marqueeTrackEl');
      const icon = document.getElementById('marqueeToggleIcon');
      const text = document.getElementById('marqueeToggleText');
      if (!track) return;

      marqueeIsPaused = !marqueeIsPaused;
      if (marqueeIsPaused) {
        track.classList.add('is-paused');
        if (icon) icon.textContent = '▶️';
        if (text) text.textContent = 'Putar Animasi';
      } else {
        track.classList.remove('is-paused');
        if (icon) icon.textContent = '⏸️';
        if (text) text.textContent = 'Jeda Animasi';
      }
    }

    // 13. Interactive 3D Perspective Tilt with Specular Sheen
    if (matchMedia('(prefers-reduced-motion: no-preference)').matches) {
      const tiltCards = document.querySelectorAll('.tilt-card');
      tiltCards.forEach(card => {
        const sheen = card.querySelector('.tilt-sheen');
        
        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          const centerX = rect.width / 2;
          const centerY = rect.height / 2;
          
          const rotateX = ((y - centerY) / centerY) * -6; // max 6 deg
          const rotateY = ((x - centerX) / centerX) * 6;
          
          card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
          
          if (sheen) {
            sheen.style.background = `radial-gradient(circle at ${x}px ${y}px, rgba(255,255,255,0.25) 0%, transparent 60%)`;
          }
        });

        card.addEventListener('mouseleave', () => {
          card.style.transform = '';
        });
      });
    }

    // 14. Floating Quick Consultation Hub
    function toggleQuickConsult() {
      const drawer = document.getElementById('quickConsultDrawer');
      if (drawer) {
        drawer.classList.toggle('is-hidden');
      }
    }

    function quickChatWa(topic) {
      const waNum = "<?= htmlspecialchars($whatsapp) ?>";
      const msg = `Halo PT. Andrian Jaya Abadi, kami ingin konsultasi riksa uji K3 terkait: *${topic}*. Mohon informasi penawaran dan jadwal pelaksanaan.`;
      const url = `https://wa.me/${waNum}?text=${encodeURIComponent(msg)}`;
      window.open(url, '_blank');
      toggleQuickConsult();
    }

    // 15. Simulator Riksa Uji K3 Interaktif
    const k3CalculatorData = {
      angkat: {
        name: "Pesawat Angkat & Angkut (PAPA)",
        regulasi: "Permenaker No. 8 Tahun 2020",
        docDays: "3 - 5 Hari Kerja",
        notes: "Forklift, Overhead Crane, Mobile Crane, Gondola",
        checkMethod: "Pemeriksaan Visual, Uji NDT Las/Hook, Uji Fungsi Safety Device, & Load Test Dinamis/Statis"
      },
      bejana: {
        name: "Bejana Tekan & Tangki Timbun (PUBT)",
        regulasi: "Permenaker No. 37 Tahun 2016",
        docDays: "3 - 5 Hari Kerja",
        notes: "Boiler, Air Receiver Tank, Tangki Solar, Autoclave",
        checkMethod: "Visual Inspection, Ultrasonic Thickness (UT), Hydrostatic Pressure Test, & Kalibrasi Safety Valve"
      },
      ptp: {
        name: "Pesawat Tenaga & Produksi (PTP)",
        regulasi: "Permenaker No. 38 Tahun 2016",
        docDays: "3 - 4 Hari Kerja",
        notes: "Genset, Mesin Press, Bubut, Transmisi Tenaga",
        checkMethod: "Uji Fungsi Interlock, Pengukuran Kebisingan/Getaran, Pemeriksaan Gardu/Panel Mesin"
      },
      elevator: {
        name: "Elevator & Eskalator",
        regulasi: "Permenaker No. 6 Tahun 2017",
        docDays: "3 - 5 Hari Kerja",
        notes: "Lift Penumpang, Lift Barang, Dumbwaiter, Eskalator",
        checkMethod: "Uji Governor, Uji Rem Pengaman (Safety Gear), Uji Beban Berlebih (Overload), Buffer Test"
      },
      listrik: {
        name: "Instalasi Listrik & Penyalur Petir",
        regulasi: "Permenaker No. 12/2015 & Permenaker No. 2/1989",
        docDays: "2 - 4 Hari Kerja",
        notes: "Grounding Resistansi, Penangkal Petir, Panel Distribusi Listrik",
        checkMethod: "Pengukuran Earth Tester (< 5 Ohm), Thermography Infra-Red Panel, Uji Kontinuitas Konduktor"
      },
      kebakaran: {
        name: "Instalasi Proteksi Kebakaran",
        regulasi: "Permenaker No. 4/1980 & Kepmenaker No. 186/1999",
        docDays: "3 - 5 Hari Kerja",
        notes: "Hydrant Gedung/Halaman, Smoke/Heat Detector, Sprinkler, APAR",
        checkMethod: "Uji Tekanan Pompa Jockey/Diesel Hydrant, Flow Test Nozzle, Testing Alarm Bell & Panel MCFA"
      }
    };

    let currentSimState = {
      serviceKey: 'angkat',
      count: 2,
      location: 'Cilegon / Banten',
      priority: 'reguler'
    };

    function setSimService(key, btn) {
      currentSimState.serviceKey = key;
      document.querySelectorAll('#simServiceChips .sim-chip').forEach(b => {
        b.classList.remove('active', 'bg-white/10', 'text-white');
        b.classList.add('bg-white/5', 'text-slate-300');
      });
      btn.classList.add('active', 'bg-white/10', 'text-white');
      btn.classList.remove('bg-white/5', 'text-slate-300');
      calculateSimulator();
    }

    function adjustSimCount(delta) {
      currentSimState.count = Math.max(1, Math.min(50, currentSimState.count + delta));
      const displayEl = document.getElementById('simCountDisplay');
      if (displayEl) displayEl.textContent = currentSimState.count;
      calculateSimulator();
    }

    function setSimLocation(loc, btn) {
      currentSimState.location = loc;
      document.querySelectorAll('#simLocationChips .sim-loc-chip').forEach(b => {
        b.classList.remove('active', 'bg-white/10', 'text-white');
        b.classList.add('bg-white/5', 'text-slate-300');
      });
      btn.classList.add('active', 'bg-white/10', 'text-white');
      btn.classList.remove('bg-white/5', 'text-slate-300');
      calculateSimulator();
    }

    function calculateSimulator() {
      const prioSelect = document.getElementById('simPriority');
      if (prioSelect) currentSimState.priority = prioSelect.value;

      const data = k3CalculatorData[currentSimState.serviceKey] || k3CalculatorData.angkat;
      
      // Days calculation
      let fieldDays = Math.ceil(currentSimState.count / 3);
      if (currentSimState.priority === 'prioritas') {
        fieldDays = Math.max(1, Math.ceil(fieldDays * 0.7));
      }

      const fieldText = `${fieldDays} Hari Kerja Pemeriksaan (${currentSimState.count} Unit)`;
      const durationField = document.getElementById('simDurationField');
      if (durationField) durationField.textContent = fieldText;

      const durationDoc = document.getElementById('simDurationDoc');
      if (durationDoc) {
        if (currentSimState.priority === 'darurat') {
          durationDoc.textContent = '1 - 2 Hari Kerja (Jalur Cepat Prioritas)';
        } else if (currentSimState.priority === 'prioritas') {
          durationDoc.textContent = '2 - 3 Hari Kerja (LHU Cepat)';
        } else {
          durationDoc.textContent = data.docDays + ' (LHU + Suket K3)';
        }
      }

      const regulasiEl = document.getElementById('simRegulasi');
      if (regulasiEl) {
        regulasiEl.textContent = `Dasar Hukum: ${data.regulasi} • ${data.notes}`;
      }
    }

    function transferSimToRfq() {
      const data = k3CalculatorData[currentSimState.serviceKey] || k3CalculatorData.angkat;
      
      // Select checkbox in RFQ form
      const checkboxes = document.querySelectorAll('input[name="service_type[]"]');
      checkboxes.forEach(cb => {
        if (cb.value.includes(data.name) || data.name.includes(cb.value.substring(0, 10))) {
          cb.checked = true;
        }
      });

      // Populate equipment count
      const countInput = document.querySelector('input[name="equipment_count"]');
      if (countInput) {
        countInput.value = `${currentSimState.count} Unit ${data.notes} (Prioritas: ${currentSimState.priority.toUpperCase()})`;
      }

      // Populate location
      const locInput = document.querySelector('input[name="location"]');
      if (locInput && !locInput.value) {
        locInput.value = currentSimState.location;
      }

      // Smooth scroll to RFQ form
      const rfqSec = document.getElementById('rfq');
      if (rfqSec) {
        rfqSec.scrollIntoView({ behavior: 'smooth' });
        // Visual flash highlight on RFQ form
        const formCard = rfqSec.querySelector('form');
        if (formCard) {
          formCard.classList.add('ring-4', 'ring-orangebrand', 'ring-offset-4');
          setTimeout(() => formCard.classList.remove('ring-4', 'ring-orangebrand', 'ring-offset-4'), 1800);
        }
      }
    }

    function sendSimToWa() {
      const data = k3CalculatorData[currentSimState.serviceKey] || k3CalculatorData.angkat;
      const waNum = "<?= htmlspecialchars($whatsapp) ?>";
      const msg = `Halo PT. Andrian Jaya Abadi, kami telah melakukan simulasi di website untuk kebutuhan Riksa Uji K3:\n\n• Jenis Layanan: *${data.name}*\n• Jumlah Alat: *${currentSimState.count} Unit*\n• Lokasi: *${currentSimState.location}*\n• Prioritas: *${currentSimState.priority.toUpperCase()}*\n\nMohon info ketersediaan jadwal tim penguji dan penawaran resminya. Terima kasih!`;
      window.open(`https://wa.me/${waNum}?text=${encodeURIComponent(msg)}`, '_blank');
    }

    // 16. RFQ Form Ajax Handler (Fase 2)
    const rfqForm = document.getElementById('rfqForm');
    if (rfqForm) {
      rfqForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('rfqSubmitBtn');
        const btnText = document.getElementById('rfqBtnText');
        const spinner = document.getElementById('rfqBtnSpinner');
        const errBox = document.getElementById('rfqErrorMessage');

        errBox.classList.add('hidden');
        btnText.textContent = 'Memproses Pengajuan...';
        spinner.classList.remove('hidden');
        btn.disabled = true;

        try {
          const formData = new FormData(rfqForm);
          const res = await fetch('rfq-submit.php', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: formData
          });
          const data = await res.json();

          if (data.success) {
            document.getElementById('rfqModalTicket').textContent = data.ticket_no;
            document.getElementById('rfqModalSummary').textContent = data.company_name + ' • ' + data.service_type;
            document.getElementById('rfqModalWaBtn').href = data.wa_url;
            document.getElementById('rfqSuccessModal').classList.add('open');
            document.body.style.overflow = 'hidden';
            rfqForm.reset();
          } else {
            errBox.textContent = data.message || 'Gagal mengirim permohonan.';
            errBox.classList.remove('hidden');
          }
        } catch (err) {
          errBox.textContent = 'Terjadi kendala koneksi, mengalihkan ke mode pengiriman standar...';
          errBox.classList.remove('hidden');
          rfqForm.submit(); // fallback
        } finally {
          btnText.textContent = 'Kirim Permohonan & Buka WhatsApp ⚡';
          spinner.classList.add('hidden');
          btn.disabled = false;
        }
      });
    }

    function closeRfqModal() {
      const modal = document.getElementById('rfqSuccessModal');
      if (modal) modal.classList.remove('open');
      document.body.style.overflow = '';
    }

    function copyTicket() {
      const ticketEl = document.getElementById('rfqModalTicket');
      if (!ticketEl) return;
      const ticket = ticketEl.textContent.trim();
      navigator.clipboard.writeText(ticket).then(() => {
        alert('Nomor tiket berhasil disalin: ' + ticket);
      });
    }

    // Mobile Menu Toggle
    document.getElementById('menuBtn').addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.toggle('hidden');
    });
    document.querySelectorAll('#mobileMenu a').forEach(a => {
      a.addEventListener('click', () => document.getElementById('mobileMenu').classList.add('hidden'));
    });

    // Escape listener
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') {
        closeDocModal();
        closeVideoModal();
        closeRfqModal();
      }
    });

    // Scroll Reveal Observer with Fast Viewport Detection
    if (!('IntersectionObserver' in window)) {
      document.querySelectorAll('.reveal').forEach(el => el.classList.add('show'));
    } else {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('show');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.02, rootMargin: '0px 0px 80px 0px' });
      document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    }

    // Immediate fallback trigger for elements already in or near viewport on load
    function revealVisibleElements() {
      document.querySelectorAll('.reveal:not(.show)').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight + 150) {
          el.classList.add('show');
        }
      });
    }
    revealVisibleElements();
    setTimeout(revealVisibleElements, 100);
    setTimeout(revealVisibleElements, 500);
  </script>
</body>
</html>
