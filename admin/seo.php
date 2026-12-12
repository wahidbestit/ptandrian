<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/helpers.php';
requireLogin();

$pdo = getDB();
$error = '';
$success = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'save_seo') {
            $metaTitle = trim($_POST['seo_meta_title'] ?? '');
            $metaDesc = trim($_POST['seo_meta_desc'] ?? '');
            $metaKeywords = trim($_POST['seo_meta_keywords'] ?? '');
            $canonicalUrl = trim($_POST['seo_canonical_url'] ?? '');
            $ogTitle = trim($_POST['seo_og_title'] ?? '');
            $ogDesc = trim($_POST['seo_og_desc'] ?? '');
            $googleVerification = trim($_POST['seo_google_verification'] ?? '');
            $googleAnalytics = trim($_POST['seo_google_analytics'] ?? '');

            // Handle optional OG Image upload
            if (isset($_FILES['og_image_file']) && $_FILES['og_image_file']['error'] === UPLOAD_ERR_OK) {
                try {
                    $uploaded = handleUpload($_FILES['og_image_file'], 'seo', ['jpg', 'jpeg', 'png', 'webp'], 5);
                    if ($uploaded) {
                        updateSetting('seo_og_image', $uploaded);
                    }
                } catch (Exception $e) {
                    $error = 'Gagal mengunggah gambar Open Graph: ' . $e->getMessage();
                }
            } elseif (isset($_POST['reset_og_image'])) {
                updateSetting('seo_og_image', 'assets/page-01.jpg');
            }

            if (empty($error)) {
                updateSetting('seo_meta_title', $metaTitle);
                updateSetting('seo_meta_desc', $metaDesc);
                updateSetting('seo_meta_keywords', $metaKeywords);
                updateSetting('seo_canonical_url', $canonicalUrl);
                updateSetting('seo_og_title', $ogTitle);
                updateSetting('seo_og_desc', $ogDesc);
                updateSetting('seo_google_verification', $googleVerification);
                updateSetting('seo_google_analytics', $googleAnalytics);

                // Auto refresh sitemap.xml on SEO save
                generateSitemapXml();

                setFlashMessage('success', 'Pengaturan SEO, Meta Tag & Open Graph berhasil disimpan. Berkas sitemap.xml otomatis diperbarui!');
                header('Location: ' . getAdminUrl('seo.php'));
                exit;
            }

        } elseif ($action === 'generate_sitemap') {
            if (generateSitemapXml()) {
                setFlashMessage('success', 'Berkas sitemap.xml berhasil digenerate & diperbarui dengan tautan seluruh halaman dan artikel berita aktif!');
            } else {
                setFlashMessage('error', 'Gagal memperbarui sitemap.xml. Periksa izin tulis folder root.');
            }
            header('Location: ' . getAdminUrl('seo.php'));
            exit;

        } elseif ($action === 'save_robots') {
            $robotsContent = trim($_POST['seo_robots_content'] ?? '');
            updateSetting('seo_robots_content', $robotsContent);
            $dest = __DIR__ . '/../robots.txt';
            if (file_put_contents($dest, $robotsContent) !== false) {
                setFlashMessage('success', 'Berkas robots.txt berhasil diperbarui di server!');
            } else {
                setFlashMessage('error', 'Gagal menyimpan berkas robots.txt.');
            }
            header('Location: ' . getAdminUrl('seo.php'));
            exit;
        }
    }
}

// Fetch current SEO settings
$seo = getSeoSettings();

// Count indexed articles for stats
$countArticles = $pdo->query("SELECT COUNT(*) FROM berita WHERE status = 'published'")->fetchColumn();
$sitemapPath = __DIR__ . '/../sitemap.xml';
$sitemapExists = file_exists($sitemapPath);
$sitemapModTime = $sitemapExists ? date('d M Y H:i', filemtime($sitemapPath)) : '-';

$robotsPath = __DIR__ . '/../robots.txt';
$robotsExists = file_exists($robotsPath);
$currentRobots = $robotsExists ? file_get_contents($robotsPath) : $seo['robots_content'];

// Initialize sitemap and robots if not existing
if (!$sitemapExists) {
    generateSitemapXml();
    $sitemapExists = file_exists($sitemapPath);
    $sitemapModTime = date('d M Y H:i');
}
if (!$robotsExists) {
    file_put_contents($robotsPath, $seo['robots_content']);
    $robotsExists = true;
}

$pageTitle = 'Optimasi SEO & Meta Tag Google';
$pageHeading = 'Optimasi Mesin Pencari (SEO)';
$pageSubtitle = 'Kelola meta tag Google, Open Graph WhatsApp/Sosial Media, Google Search Console, Analytics, serta Sitemap & Robots';
require_once __DIR__ . '/layout/header.php';
?>

<div class="space-y-8 max-w-5xl">
  <!-- Top Stat Cards -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
        🚀
      </div>
      <div>
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Status Indeks</span>
        <span class="text-sm font-extrabold text-navy">Siap Googlebot</span>
      </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-xl shrink-0">
        🗺️
      </div>
      <div>
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Sitemap.xml</span>
        <span class="text-sm font-extrabold text-navy"><?= $sitemapExists ? 'Aktif (' . ($countArticles + 2) . ' URL)' : 'Belum Ada' ?></span>
      </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
        🤖
      </div>
      <div>
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Robots.txt</span>
        <span class="text-sm font-extrabold text-navy"><?= $robotsExists ? 'Terpasang' : 'Belum Ada' ?></span>
      </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3">
      <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
        📰
      </div>
      <div>
        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Artikel Terindeks</span>
        <span class="text-sm font-extrabold text-navy"><?= $countArticles ?> Berita K3</span>
      </div>
    </div>
  </div>

  <?php if (!empty($error)): ?>
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
      <span>⚠</span> <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- FORM UTAMA PENGATURAN SEO -->
  <form action="seo.php" method="POST" enctype="multipart/form-data" class="space-y-8">
    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
    <input type="hidden" name="action" value="save_seo">

    <!-- 1. META TAG GOOGLE & SIMULATOR SERP -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-6">
      <div class="border-b border-slate-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-bluebrand text-xs font-extrabold mb-1">
            <span>🎯</span> Google Search Engine Optimization
          </span>
          <h3 class="text-xl font-extrabold text-navy">Meta Tag Utama & Pratinjau Google</h3>
          <p class="text-xs text-slate-500 mt-0.5">Informasi judul dan deskripsi yang akan dibaca oleh algoritma Google saat menayangkan situs Anda di hasil pencarian.</p>
        </div>
      </div>

      <!-- GOOGLE SERP SIMULATOR CARD -->
      <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-2">
        <div class="flex items-center justify-between text-xs text-slate-400 font-bold uppercase tracking-wider pb-1">
          <span class="flex items-center gap-1.5">
            <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            Simulasi Tampilan di Hasil Pencarian Google (SERP Preview)
          </span>
          <span class="text-[11px] text-bluebrand lowercase font-mono">Google Mobile & Desktop</span>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-xl border border-slate-200 shadow-sm max-w-2xl font-sans">
          <!-- Google URL line -->
          <div class="flex items-center gap-2 mb-1">
            <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center p-0.5 border border-slate-200 shrink-0">
              <img src="<?= htmlspecialchars(getSiteLogoUrl('../')) ?>" alt="Favicon" class="w-full h-full object-contain">
            </div>
            <div class="leading-tight min-w-0">
              <div class="text-xs font-semibold text-slate-800 truncate">PT. Andrian Jaya Abadi</div>
              <div id="serp-preview-url" class="text-[11px] text-slate-500 truncate"><?= htmlspecialchars($seo['canonical_url']) ?></div>
            </div>
          </div>

          <!-- Google Title line -->
          <h4 id="serp-preview-title" class="text-base sm:text-lg font-medium text-[#1a0dab] hover:underline cursor-pointer leading-snug">
            <?= htmlspecialchars($seo['meta_title']) ?>
          </h4>

          <!-- Google Snippet line -->
          <p id="serp-preview-desc" class="text-xs sm:text-sm text-[#4d5156] mt-1 leading-relaxed">
            <?= htmlspecialchars($seo['meta_desc']) ?>
          </p>
        </div>
      </div>

      <!-- INPUT FIELDS -->
      <div class="space-y-5 pt-2">
        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-bold text-navy uppercase tracking-wider">Judul Halaman Web (Meta Title Tag) <span class="text-rose-500">*</span></label>
            <span id="title-counter" class="text-[11px] font-bold text-slate-400">0 / 60 karakter</span>
          </div>
          <input type="text" id="input-meta-title" name="seo_meta_title" required value="<?= htmlspecialchars($seo['meta_title']) ?>" placeholder="PT. Andrian Jaya Abadi | Jasa Keselamatan & Kesehatan Kerja (PJK3)" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" oninput="updateGooglePreview()">
          <p class="text-[11px] text-slate-400 mt-1">Disarankan antara 50 - 60 karakter agar tidak terpotong elipsis (...) di layar ponsel Google.</p>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1.5">
            <label class="block text-xs font-bold text-navy uppercase tracking-wider">Deskripsi Penelusuran (Meta Description) <span class="text-rose-500">*</span></label>
            <span id="desc-counter" class="text-[11px] font-bold text-slate-400">0 / 160 karakter</span>
          </div>
          <textarea id="input-meta-desc" name="seo_meta_desc" rows="3" required placeholder="Deskripsi ringkas profil dan layanan PJK3 perusahaan..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" oninput="updateGooglePreview()"><?= htmlspecialchars($seo['meta_desc']) ?></textarea>
          <p class="text-[11px] text-slate-400 mt-1">Disarankan 140 - 160 karakter berisi ringkasan jelas layanan K3, lokasi Cilegon Banten, dan ajakan klik.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Kata Kunci Target (Meta Keywords)</label>
            <input type="text" name="seo_meta_keywords" value="<?= htmlspecialchars($seo['meta_keywords']) ?>" placeholder="PJK3 Cilegon, Riksa Uji K3, AK3 Umum, Sertifikasi K3" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <p class="text-[11px] text-slate-400 mt-1">Pisahkan kata kunci menggunakan tanda koma (,).</p>
          </div>

          <div>
            <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">URL Kanonikal Situs (Canonical URL)</label>
            <input type="url" id="input-canonical-url" name="seo_canonical_url" value="<?= htmlspecialchars($seo['canonical_url']) ?>" placeholder="https://ptandrianjayaabadi.co.id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" oninput="updateGooglePreview()">
            <p class="text-[11px] text-slate-400 mt-1">Mencegah duplikasi konten di Google. Masukkan domain resmi website Anda.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. OPEN GRAPH & PRATINJAU SOSIAL MEDIA / WHATSAPP -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-6">
      <div class="border-b border-slate-100 pb-4">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-extrabold mb-1">
          <span>💬</span> Open Graph & Social Sharing
        </span>
        <h3 class="text-xl font-extrabold text-navy">Pratinjau Berbagi WhatsApp & Sosial Media</h3>
        <p class="text-xs text-slate-500 mt-0.5">Tampilan kartu cuplikan saat tautan website dibagikan ke WhatsApp, Facebook, LinkedIn, Twitter/X, atau Telegram.</p>
      </div>

      <!-- WHATSAPP / SOCIAL SHARE CARD SIMULATOR -->
      <div class="p-5 rounded-2xl bg-slate-50/80 border border-slate-200/90 space-y-2">
        <div class="text-xs text-slate-400 font-bold uppercase tracking-wider pb-1">
          Simulasi Kartu Bagikan (WhatsApp / LinkedIn Share Card)
        </div>

        <div class="bg-[#e7fedb]/50 p-4 rounded-2xl border border-emerald-200 max-w-md">
          <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
            <div class="h-44 bg-slate-100 overflow-hidden relative">
              <img id="og-preview-img" src="../<?= htmlspecialchars($seo['og_image']) ?>" alt="OG Preview" class="w-full h-full object-cover">
            </div>
            <div class="p-3.5 space-y-1">
              <div id="og-preview-title" class="text-xs sm:text-sm font-extrabold text-navy leading-snug line-clamp-2">
                <?= htmlspecialchars($seo['og_title']) ?>
              </div>
              <div id="og-preview-desc" class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                <?= htmlspecialchars($seo['og_desc']) ?>
              </div>
              <div id="og-preview-domain" class="text-[10px] text-slate-400 uppercase font-mono tracking-wider pt-1">
                <?= parse_url($seo['canonical_url'], PHP_URL_HOST) ?? 'ptandrianjayaabadi.co.id' ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- OG INPUT FIELDS -->
      <div class="space-y-5 pt-2">
        <div class="grid sm:grid-cols-2 gap-5">
          <div>
            <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Judul Open Graph (og:title)</label>
            <input type="text" id="input-og-title" name="seo_og_title" value="<?= htmlspecialchars($seo['og_title']) ?>" placeholder="PT. Andrian Jaya Abadi — PJK3 Resmi & Profesional" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" oninput="updateSocialPreview()">
          </div>

          <div>
            <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Gambar Thumbnail Share (og:image)</label>
            <input type="file" name="og_image_file" accept="image/png,image/jpeg,image/webp" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-bluebrand transition" onchange="previewUploadedOg(this)">
            <p class="text-[11px] text-slate-400 mt-1">Ukuran optimal: 1200 x 630 pixel (JPG/PNG). Gambar saat ini: <code><?= htmlspecialchars($seo['og_image']) ?></code></p>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Deskripsi Ringkas Bagikan (og:description)</label>
          <textarea id="input-og-desc" name="seo_og_desc" rows="2" placeholder="Ringkasan singkat yang menarik minat calon klien ketika melihat tautan di WhatsApp..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" oninput="updateSocialPreview()"><?= htmlspecialchars($seo['og_desc']) ?></textarea>
        </div>
      </div>
    </div>

    <!-- 3. GOOGLE SEARCH CONSOLE & ANALYTICS -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-6">
      <div class="border-b border-slate-100 pb-4">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-extrabold mb-1">
          <span>📊</span> Integrasi Webmaster & Pelacakan
        </span>
        <h3 class="text-xl font-extrabold text-navy">Google Search Console & Analytics</h3>
        <p class="text-xs text-slate-500 mt-0.5">Hubungkan website dengan alat analitik Google untuk memantau performa kata kunci dan jumlah pengunjung.</p>
      </div>

      <div class="grid sm:grid-cols-2 gap-5">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Kode Verifikasi Google Search Console</label>
          <input type="text" name="seo_google_verification" value="<?= htmlspecialchars($seo['google_verification']) ?>" placeholder="Contoh: vL7x_a1B2C3d4E5f6G7h8I9j0K..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition font-mono">
          <p class="text-[11px] text-slate-400 mt-1">Hanya masukkan kode token di dalam atribut <code>content="..."</code> dari tag meta Google.</p>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Google Analytics 4 (GA4 ID)</label>
          <input type="text" name="seo_google_analytics" value="<?= htmlspecialchars($seo['google_analytics']) ?>" placeholder="Contoh: G-XXXXXXXXXX" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition font-mono">
          <p class="text-[11px] text-slate-400 mt-1">Script pelacakan gtag.js akan otomatis disematkan di seluruh halaman publik bila diisi.</p>
        </div>
      </div>

      <div class="pt-4 flex items-center justify-between border-t border-slate-100">
        <p class="text-xs text-slate-400">Pastikan data yang Anda isi sudah benar sebelum menekan tombol simpan.</p>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-navy hover:bg-bluebrand text-white font-bold text-xs shadow-sm transition flex items-center gap-2">
          <span>Simpan Konfigurasi SEO 💾</span>
        </button>
      </div>
    </div>
  </form>

  <!-- 4. PENGELOLAAN SITEMAP.XML & ROBOTS.TXT -->
  <div class="grid lg:grid-cols-2 gap-8">
    <!-- Sitemap.xml Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5 flex flex-col justify-between">
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-extrabold">
            <span>🗺️</span> Peta Situs XML
          </span>
          <span class="text-xs text-slate-400 font-mono"><?= $sitemapModTime ?></span>
        </div>
        <h4 class="text-lg font-extrabold text-navy">Peta Situs (sitemap.xml)</h4>
        <p class="text-xs text-slate-500 leading-relaxed">
          Sitemap XML membantu perayap Googlebot mengindeks seluruh halaman beranda, profil, dan artikel berita K3 Anda secara teratur dan cepat.
        </p>

        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-1">
          <div class="flex justify-between text-slate-600">
            <span>Lokasi Berkas:</span>
            <code class="font-bold text-navy">/sitemap.xml</code>
          </div>
          <div class="flex justify-between text-slate-600">
            <span>Total Tautan Terdaftar:</span>
            <b class="text-emerald-600"><?= $countArticles + 2 ?> URL</b>
          </div>
        </div>
      </div>

      <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
        <a href="../sitemap.xml" target="_blank" class="text-xs font-bold text-bluebrand hover:underline flex items-center gap-1">
          Buka sitemap.xml ↗
        </a>
        <form action="seo.php" method="POST">
          <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
          <input type="hidden" name="action" value="generate_sitemap">
          <button type="submit" class="px-4 py-2 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-bold text-xs shadow-sm transition">
            Perbarui Sitemap ⚡
          </button>
        </form>
      </div>
    </div>

    <!-- Robots.txt Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-extrabold">
            <span>🤖</span> Aturan Bot Mesin Pencari
          </span>
          <a href="../robots.txt" target="_blank" class="text-xs font-bold text-bluebrand hover:underline">
            Buka robots.txt ↗
          </a>
        </div>
        <h4 class="text-lg font-extrabold text-navy">Konfigurasi robots.txt</h4>
        <p class="text-xs text-slate-500 leading-relaxed">
          Mengontrol direktori mana yang diizinkan untuk dirayapi oleh mesin pencari Google dan bot lainnya.
        </p>
      </div>

      <form action="seo.php" method="POST" class="space-y-3">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="action" value="save_robots">
        <textarea name="seo_robots_content" rows="6" class="w-full p-3 font-mono text-xs bg-slate-900 text-emerald-400 rounded-xl focus:outline-none focus:ring-2 focus:ring-bluebrand leading-relaxed"><?= htmlspecialchars($currentRobots) ?></textarea>

        <div class="flex justify-end">
          <button type="submit" class="px-4 py-2 rounded-xl bg-navy hover:bg-bluebrand text-white font-bold text-xs shadow-sm transition">
            Simpan robots.txt 💾
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JAVASCRIPT LIVE PREVIEWS -->
<script>
  function updateGooglePreview() {
    const title = document.getElementById('input-meta-title').value || 'PT. Andrian Jaya Abadi | Jasa Keselamatan & Kesehatan Kerja (PJK3)';
    const desc = document.getElementById('input-meta-desc').value || 'Perusahaan Jasa Keselamatan dan Kesehatan Kerja (PJK3) resmi terpercaya di Cilegon, Banten.';
    const url = document.getElementById('input-canonical-url').value || 'https://ptandrianjayaabadi.co.id';

    // Update SERP preview
    document.getElementById('serp-preview-title').textContent = title;
    document.getElementById('serp-preview-desc').textContent = desc;
    document.getElementById('serp-preview-url').textContent = url;

    // Update counters
    const titleCounter = document.getElementById('title-counter');
    titleCounter.textContent = title.length + ' / 60 karakter';
    if (title.length > 60) {
      titleCounter.classList.add('text-amber-500');
    } else {
      titleCounter.classList.remove('text-amber-500');
    }

    const descCounter = document.getElementById('desc-counter');
    descCounter.textContent = desc.length + ' / 160 karakter';
    if (desc.length > 160) {
      descCounter.classList.add('text-amber-500');
    } else {
      descCounter.classList.remove('text-amber-500');
    }
  }

  function updateSocialPreview() {
    const title = document.getElementById('input-og-title').value || document.getElementById('input-meta-title').value;
    const desc = document.getElementById('input-og-desc').value || document.getElementById('input-meta-desc').value;

    document.getElementById('og-preview-title').textContent = title;
    document.getElementById('og-preview-desc').textContent = desc;
  }

  function previewUploadedOg(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('og-preview-img').src = e.target.result;
      };
      reader.readAsDataURL(input.files[0]);
    }
  }

  // Initial call on page load
  document.addEventListener('DOMContentLoaded', () => {
    updateGooglePreview();
    updateSocialPreview();
  });
</script>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
