<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';

$pdo = getDB();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slug = trim($_GET['slug'] ?? '');

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ? AND status = 'published'");
    $stmt->execute([$id]);
} elseif (!empty($slug)) {
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE slug = ? AND status = 'published'");
    $stmt->execute([$slug]);
} else {
    header('Location: berita.php');
    exit;
}

$article = $stmt->fetch();
if (!$article) {
    header('Location: berita.php');
    exit;
}

// Increment view count
$pdo->prepare("UPDATE berita SET views = views + 1 WHERE id = ?")->execute([$article['id']]);

// Fetch other recent news
$otherNews = $pdo->prepare("SELECT * FROM berita WHERE id != ? AND status = 'published' ORDER BY created_at DESC LIMIT 4");
$otherNews->execute([$article['id']]);
$recentList = $otherNews->fetchAll();

$phone = getSetting('phone', '+62 859-2010-9443');
$whatsapp = getSetting('whatsapp', '6285920109443');
$alignBeritaDetailClass = getTextAlignClass('align_berita_detail', 'justify');
$seo = getSeoSettings();
$articleDesc = !empty($article['excerpt']) ? $article['excerpt'] : substr(strip_tags($article['content']), 0, 160) . '...';
$articleImage = !empty($article['image']) ? $article['image'] : $seo['og_image'];
$articleUrl = rtrim($seo['canonical_url'], '/') . '/berita-detail.php?id=' . $article['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($article['title']) ?> | PT. Andrian Jaya Abadi</title>
  <meta name="description" content="<?= htmlspecialchars($articleDesc) ?>">
  <link rel="canonical" href="<?= htmlspecialchars($articleUrl) ?>">

  <!-- Open Graph / WhatsApp / Facebook Share -->
  <meta property="og:type" content="article">
  <meta property="og:url" content="<?= htmlspecialchars($articleUrl) ?>">
  <meta property="og:title" content="<?= htmlspecialchars($article['title']) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($articleDesc) ?>">
  <meta property="og:image" content="<?= htmlspecialchars(rtrim($seo['canonical_url'], '/') . '/' . ltrim($articleImage, '/')) ?>">

  <!-- Twitter / X -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($article['title']) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($articleDesc) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars(rtrim($seo['canonical_url'], '/') . '/' . ltrim($articleImage, '/')) ?>">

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
    .article-content p { margin-bottom: 1.5rem; line-height: 1.85; font-size: 1.05rem; color: #334155; }
    .hero-bg {
      background: linear-gradient(125deg, #101747 0%, #14296d 54%, #0876a8 100%);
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
          <small class="text-slate-500 text-[10px] tracking-wide">JASA KESELAMATAN & KESEHATAN KERJA (PJK3)</small>
        </div>
      </a>

      <div class="flex items-center gap-4">
        <a href="berita.php" class="text-xs font-bold text-slate-600 hover:text-navy transition">← Semua Berita</a>
        <a href="admin/index.php" class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-navy hover:bg-slate-50">
          🔐 Admin Panel
        </a>
      </div>
    </div>
  </header>

  <!-- Main Article Content -->
  <main class="max-w-7xl mx-auto px-5 lg:px-8 py-12 flex-1 w-full">
    <div class="grid lg:grid-cols-[1fr_360px] gap-12 items-start">
      <!-- Article Body -->
      <article class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/80 shadow-sm">
        <div class="flex items-center gap-3 mb-4">
          <span class="px-3 py-1 rounded-full bg-blue-50 text-bluebrand text-xs font-extrabold">
            <?= htmlspecialchars($article['category']) ?>
          </span>
          <span class="text-xs text-slate-400">📅 <?= formatDateIndo($article['created_at']) ?></span>
          <span class="text-xs text-slate-400">&bull; <?= $article['views'] + 1 ?>x dilihat</span>
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold text-navy leading-tight mb-6">
          <?= htmlspecialchars($article['title']) ?>
        </h1>

        <div class="flex items-center gap-3 pb-6 mb-8 border-b border-slate-100 text-xs text-slate-500">
          <div class="w-8 h-8 rounded-full bg-navy text-orangebrand font-extrabold flex items-center justify-center">
            <?= strtoupper(substr($article['author'], 0, 1)) ?>
          </div>
          <div>
            <b class="text-navy block"><?= htmlspecialchars($article['author']) ?></b>
            <span class="text-[10px]">Ahli K3 PT. Andrian Jaya Abadi</span>
          </div>
        </div>

        <?php if (!empty($article['image'])): ?>
          <div class="rounded-2xl overflow-hidden mb-8 border border-slate-200 bg-slate-100 max-h-[480px]">
            <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="w-full h-full object-cover">
          </div>
        <?php endif; ?>

        <div class="article-content leading-relaxed text-slate-700 <?= $alignBeritaDetailClass ?>">
          <?= nl2br(htmlspecialchars($article['content'])) ?>
        </div>

        <!-- Share & WhatsApp Consultation -->
        <div class="mt-12 pt-8 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50 -mx-6 -mb-6 sm:-mx-10 sm:-mb-10 p-6 sm:p-8 rounded-b-3xl">
          <div>
            <b class="text-navy block text-sm">Butuh Konsultasi K3 Mengenai Topik Ini?</b>
            <p class="text-xs text-slate-500 mt-1">Tim Ahli K3 kami siap berdiskusi langsung dengan perusahaan Anda.</p>
          </div>
          <a href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=Halo%20PT.%20Andrian%20Jaya%20Abadi,%20saya%20membaca%20artikel%20'<?= urlencode($article['title']) ?>'%20dan%20ingin%20berkonsultasi." target="_blank" rel="noopener" class="px-5 py-3 rounded-full bg-[#20c875] hover:bg-[#17b968] text-white font-extrabold text-xs shadow-md shrink-0 transition flex items-center justify-center gap-2">
            Konsultasi WhatsApp ↗
          </a>
        </div>
      </article>

      <!-- Sidebar -->
      <aside class="space-y-8">
        <!-- Recent Articles -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
          <h3 class="font-extrabold text-navy text-base pb-3 border-b border-slate-100 mb-4">Artikel Lainnya</h3>
          <div class="space-y-4">
            <?php foreach ($recentList as $r): ?>
              <div class="flex items-start gap-3 group">
                <div class="w-14 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                  <img src="<?= !empty($r['image']) ? htmlspecialchars($r['image']) : 'assets/page-01.jpg' ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition">
                </div>
                <div class="flex-1 min-w-0">
                  <span class="text-[10px] text-bluebrand font-bold"><?= htmlspecialchars($r['category']) ?></span>
                  <a href="berita-detail.php?id=<?= $r['id'] ?>" class="block font-bold text-xs text-navy group-hover:text-bluebrand transition line-clamp-2 mt-0.5 leading-snug">
                    <?= htmlspecialchars($r['title']) ?>
                  </a>
                  <span class="text-[10px] text-slate-400 mt-1 block"><?= formatDateIndo($r['created_at']) ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- PJK3 Call to Action Card -->
        <div class="hero-bg text-white rounded-3xl p-6 shadow-xl">
          <span class="text-orange-300 text-[10px] font-extrabold uppercase tracking-widest">Layanan Profesional</span>
          <h4 class="text-lg font-extrabold mt-1">Uji Kelayakan & Sertifikasi K3</h4>
          <p class="text-blue-100 text-xs mt-2 leading-relaxed">
            Pastikan seluruh peralatan produksi, elevator, bejana tekan, dan instalasi listrik pabrik Anda memenuhi ketentuan Permenaker RI.
          </p>
          <a href="index.php#kontak" class="inline-block mt-5 px-5 py-2.5 rounded-full bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs transition">
            Hubungi Tim PJK3 →
          </a>
        </div>
      </aside>
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-navy text-white py-8 border-t border-white/10 text-center text-xs text-blue-200">
    <div class="max-w-7xl mx-auto px-5 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div>© <?= date('Y') ?> PT. Andrian Jaya Abadi. Seluruh hak cipta dilindungi.</div>
      <div class="flex items-center gap-4">
        <a href="index.php" class="hover:text-white">Beranda</a>
        <a href="admin/index.php" class="text-orangebrand hover:underline font-bold">Admin Panel</a>
      </div>
    </div>
  </footer>

</body>
</html>
