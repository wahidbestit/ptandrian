<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo = getDB();

$cat = trim($_GET['kategori'] ?? '');
$search = trim($_GET['q'] ?? '');

$query = "SELECT * FROM berita WHERE status = 'published'";
$params = [];

if (!empty($cat)) {
    $query .= " AND category = ?";
    $params[] = $cat;
}

if (!empty($search)) {
    $query .= " AND (title LIKE ? OR content LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$articles = $stmt->fetchAll();

// Fetch categories for sidebar/tabs
$categories = $pdo->query("SELECT category, COUNT(*) as count FROM berita WHERE status = 'published' GROUP BY category")->fetchAll();
$phone = getSetting('phone', '+62 859-2010-9443');
$whatsapp = getSetting('whatsapp', '6285920109443');
$alignBeritaClass = getTextAlignClass('align_berita', 'left');
$seo = getSeoSettings();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Berita & Informasi K3 | PT. Andrian Jaya Abadi</title>
  <meta name="description" content="Kumpulan berita, regulasi Kemnaker RI, wawasan K3 industri, dan artikel keselamatan kerja terbaru dari tim ahli PT. Andrian Jaya Abadi.">
  <link rel="canonical" href="<?= htmlspecialchars($seo['canonical_url']) ?>/berita.php">
  <meta property="og:type" content="article">
  <meta property="og:title" content="Berita & Informasi K3 Terkini | PT. Andrian Jaya Abadi">
  <meta property="og:description" content="Kumpulan berita, regulasi Kemnaker RI, wawasan K3 industri, dan artikel keselamatan kerja terbaru.">
  <meta property="og:image" content="<?= htmlspecialchars(rtrim($seo['canonical_url'], '/') . '/' . ltrim($seo['og_image'], '/')) ?>">

  <?php if (!empty($seo['google_analytics'])): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($seo['google_analytics']) ?>"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '<?= htmlspecialchars($seo['google_analytics']) ?>');
    </script>
  <?php endif; ?>

  <link rel="icon" href="<?= htmlspecialchars(getSiteLogo()) ?>">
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
          }
        }
      }
    }
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'DM Sans', sans-serif; color: #17213e; }
    h1, h2, h3, h4, .brand { font-family: 'Manrope', sans-serif; }
    .hero-bg {
      background: radial-gradient(circle at 80% 15%, rgba(35,137,197,.38), transparent 30%),
                  linear-gradient(125deg, #101747 0%, #14296d 54%, #0876a8 100%);
    }
  </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col justify-between">

  <!-- Header -->
  <header class="bg-white border-b border-slate-200/80 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 h-[76px] flex items-center justify-between">
      <a href="index.php" class="flex items-center gap-3">
        <span class="w-10 h-10 rounded-xl bg-white shadow-sm border border-slate-100 flex items-center justify-center overflow-hidden p-1">
          <img src="<?= htmlspecialchars(getSiteLogo()) ?>" class="w-full h-full object-contain" alt="Logo">
        </span>
        <div>
          <b class="brand block text-navy text-sm leading-tight">PT. ANDRIAN JAYA ABADI</b>
          <small class="text-slate-500 text-[10px] tracking-wide">JASA K3 & ARTIKEL KESELAMATAN</small>
        </div>
      </a>

      <div class="flex items-center gap-4">
        <a href="index.php" class="text-xs font-bold text-slate-600 hover:text-navy transition">← Kembali ke Beranda</a>
        <a href="admin/index.php" class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-navy hover:bg-slate-50">
          🔐 Admin Panel
        </a>
      </div>
    </div>
  </header>

  <!-- Banner -->
  <section class="hero-bg text-white py-14 sm:py-20 px-5">
    <div class="max-w-7xl mx-auto text-center">
      <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-orange-300 text-xs font-bold mb-4">Wawasan & Regulasi K3</span>
      <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight">Kabar & Artikel Keselamatan Kerja</h1>
      <p class="mt-4 text-blue-100 max-w-2xl mx-auto text-sm sm:text-base leading-relaxed">
        Pusat informasi, pembaruan standar operasional, dan panduan teknis penerapan K3 di kawasan industri nasional.
      </p>

      <!-- Search bar -->
      <form action="berita.php" method="GET" class="mt-8 max-w-xl mx-auto relative">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari artikel K3, regulasi, uji teknis..." class="w-full pl-12 pr-28 py-3.5 rounded-full bg-white text-navy text-xs sm:text-sm shadow-xl focus:outline-none focus:ring-2 focus:ring-orangebrand">
        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">🔍</span>
        <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-5 rounded-full bg-orangebrand hover:bg-orange-400 text-navy font-bold text-xs transition">
          Cari
        </button>
      </form>
    </div>
  </section>

  <!-- Content -->
  <main class="max-w-7xl mx-auto px-5 lg:px-8 py-16 flex-1 w-full">
    <!-- Category Pills -->
    <div class="flex flex-wrap items-center gap-2 mb-10 pb-4 border-b border-slate-200">
      <a href="berita.php" class="px-4 py-2 rounded-full text-xs font-bold transition <?= empty($cat) ? 'bg-navy text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' ?>">
        Semua Kategori
      </a>
      <?php foreach ($categories as $c): ?>
        <a href="berita.php?kategori=<?= urlencode($c['category']) ?>" class="px-4 py-2 rounded-full text-xs font-bold transition <?= $cat === $c['category'] ? 'bg-navy text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' ?>">
          <?= htmlspecialchars($c['category']) ?> (<?= $c['count'] ?>)
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Article Grid -->
    <?php if (empty($articles)): ?>
      <div class="bg-white rounded-3xl p-16 text-center border border-slate-200 shadow-sm max-w-lg mx-auto">
        <span class="text-4xl block mb-3">📰</span>
        <h3 class="font-extrabold text-navy text-base">Tidak ada artikel yang cocok</h3>
        <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci pencarian lain atau pilih kategori lain.</p>
        <a href="berita.php" class="inline-block mt-5 px-5 py-2.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition">
          Reset Pencarian
        </a>
      </div>
    <?php else: ?>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php foreach ($articles as $art): ?>
          <article class="bg-white rounded-3xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-soft transition flex flex-col group">
            <div class="relative h-56 bg-slate-100 overflow-hidden">
              <img loading="lazy" src="<?= !empty($art['image']) ? htmlspecialchars($art['image']) : 'assets/page-01.jpg' ?>" alt="<?= htmlspecialchars($art['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
              <span class="absolute top-4 left-4 rounded-full bg-white/95 px-3 py-1 text-[11px] font-extrabold text-bluebrand shadow-sm">
                <?= htmlspecialchars($art['category']) ?>
              </span>
            </div>
            <div class="p-6 flex-1 flex flex-col justify-between">
              <div>
                <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                  <span>📅 <?= formatDateIndo($art['created_at']) ?></span>
                  <span>&bull;</span>
                  <span>✍ <?= htmlspecialchars($art['author']) ?></span>
                </div>
                <h2 class="text-lg font-extrabold text-navy leading-snug group-hover:text-bluebrand transition">
                  <a href="berita-detail.php?id=<?= $art['id'] ?>"><?= htmlspecialchars($art['title']) ?></a>
                </h2>
                <p class="mt-3 text-xs sm:text-sm text-slate-600 leading-relaxed line-clamp-3 <?= $alignBeritaClass ?>">
                  <?= !empty($art['excerpt']) ? htmlspecialchars($art['excerpt']) : htmlspecialchars(substr($art['content'], 0, 150) . '...') ?>
                </p>
              </div>
              <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="berita-detail.php?id=<?= $art['id'] ?>" class="text-xs font-bold text-bluebrand hover:text-orangebrand flex items-center gap-1">
                  Baca Selengkapnya <span>→</span>
                </a>
                <span class="text-[11px] text-slate-400"><?= $art['views'] ?>x dibaca</span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <!-- Footer -->
  <footer class="bg-navy text-white py-8 border-t border-white/10 text-center text-xs text-blue-200">
    <div class="max-w-7xl mx-auto px-5 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div>© <?= date('Y') ?> PT. Andrian Jaya Abadi. Jasa K3 Profesional.</div>
      <div class="flex items-center gap-4">
        <a href="index.php" class="hover:text-white">Beranda</a>
        <a href="admin/index.php" class="text-orangebrand hover:underline font-bold">Admin Panel</a>
      </div>
    </div>
  </footer>

</body>
</html>
