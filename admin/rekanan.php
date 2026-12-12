<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/helpers.php';
requireLogin();

$pdo = getDB();
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

// Handle Delete
if ($action === 'delete' && $id > 0) {
    if (verifyCSRFToken($_GET['token'] ?? '')) {
        $stmt = $pdo->prepare("SELECT logo FROM rekanan WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['logo']) && str_starts_with($row['logo'], 'assets/uploads/')) {
            $filePath = __DIR__ . '/../' . $row['logo'];
            if (file_exists($filePath)) @unlink($filePath);
        }

        $stmtDel = $pdo->prepare("DELETE FROM rekanan WHERE id = ?");
        $stmtDel->execute([$id]);
        setFlashMessage('success', 'Perusahaan rekanan berhasil dihapus.');
    } else {
        setFlashMessage('error', 'Token keamanan tidak valid.');
    }
    header('Location: ' . getAdminUrl('rekanan.php'));
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $industry = trim($_POST['industry'] ?? 'Mitra Industri');
        if (empty($industry)) $industry = 'Mitra Industri';
        $description = '';
        $website = '';
        $featured = isset($_POST['featured']) ? 1 : 0;
        $partner_id = (int)($_POST['id'] ?? 0);

        if (empty($name)) {
            $error = 'Nama perusahaan rekanan wajib diisi.';
        } else {
            try {
                $logoPath = $_POST['existing_logo'] ?? '';

                if (!empty($_FILES['logo_file']['name'])) {
                    $uploaded = handleUpload($_FILES['logo_file'], 'rekanan', ['jpg','jpeg','png','webp','svg'], 10);
                    if ($uploaded) {
                        $logoPath = $uploaded;
                    }
                }

                if ($partner_id > 0) {
                    $stmt = $pdo->prepare("UPDATE rekanan SET name = ?, logo = ?, industry = ?, description = ?, website = ?, featured = ? WHERE id = ?");
                    $stmt->execute([$name, $logoPath, $industry, $description, $website, $featured, $partner_id]);
                    setFlashMessage('success', 'Data perusahaan rekanan berhasil diperbarui.');
                } else {
                    $stmt = $pdo->prepare("INSERT INTO rekanan (name, logo, industry, description, website, featured) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $logoPath, $industry, $description, $website, $featured]);
                    setFlashMessage('success', 'Perusahaan rekanan baru berhasil ditambahkan.');
                }

                header('Location: ' . getAdminUrl('rekanan.php'));
                exit;
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    }
}

// Fetch single item if edit
$editItem = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM rekanan WHERE id = ?");
    $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}

// Fetch list
$stmt = $pdo->query("SELECT * FROM rekanan ORDER BY featured DESC, id ASC");
$list = $stmt->fetchAll();

$pageTitle = 'Perusahaan Rekanan & Klien';
$pageHeading = 'Daftar Perusahaan Rekanan';
$pageSubtitle = 'Kelola portofolio klien dan perusahaan rekanan yang bekerjasama dengan PT. Andrian Jaya Abadi';
require_once __DIR__ . '/layout/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
  <!-- Form Create / Edit -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-2xl">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
      <div>
        <h2 class="text-xl font-extrabold text-navy"><?= $action === 'edit' ? 'Sunting Perusahaan Rekanan' : 'Tambah Perusahaan Rekanan Baru' ?></h2>
        <p class="text-xs text-slate-500">Tambahkan data mitra industri, BUMN, atau perusahaan klien</p>
      </div>
      <a href="rekanan.php" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
        ← Kembali ke Daftar
      </a>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="rekanan.php" method="POST" enctype="multipart/form-data" class="space-y-6">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <input type="hidden" name="id" value="<?= $editItem['id'] ?? 0 ?>">
      <input type="hidden" name="existing_logo" value="<?= htmlspecialchars($editItem['logo'] ?? '') ?>">

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nama Perusahaan Rekanan <span class="text-rose-500">*</span></label>
        <input type="text" name="name" required placeholder="Contoh: PT. Krakatau Steel (Persero) Tbk" value="<?= htmlspecialchars($editItem['name'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        <p class="text-[11px] text-slate-400 mt-1">Nama resmi perusahaan atau institusi rekanan.</p>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Logo Perusahaan (Opsional)</label>
        <div class="flex items-center gap-4">
          <?php if (!empty($editItem['logo'])): ?>
            <div class="w-24 h-24 rounded-2xl border border-slate-200 overflow-hidden bg-slate-50 p-2.5 shrink-0 flex items-center justify-center shadow-sm">
              <img src="../<?= htmlspecialchars($editItem['logo']) ?>" alt="Logo" class="max-h-20 max-w-full object-contain">
            </div>
          <?php endif; ?>
          <input type="file" name="logo_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 cursor-pointer">
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Format: PNG, JPG, WEBP, atau SVG transparan dengan resolusi jelas.</p>
      </div>

      <div class="flex items-center gap-2">
        <input type="checkbox" id="featured" name="featured" value="1" <?= ($editItem['featured'] ?? 1) ? 'checked' : '' ?> class="w-4 h-4 rounded text-bluebrand focus:ring-bluebrand">
        <label for="featured" class="text-xs font-bold text-slate-700 cursor-pointer">Tampilkan di Bagian Utama Beranda Website (Featured Partner)</label>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="rekanan.php" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-md transition">
          <?= $action === 'edit' ? 'Simpan Perubahan' : 'Tambah Rekanan' ?>
        </button>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- List View -->
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
      <div>
        <h3 class="text-base font-extrabold text-navy">Portofolio Mitra Rekanan (<?= count($list) ?> Perusahaan)</h3>
        <p class="text-xs text-slate-400">Daftar logo dan nama perusahaan rekanan yang tampil di website</p>
      </div>

      <!-- Add Button -->
      <a href="rekanan.php?action=create" class="px-5 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
        <span>+</span> Tambah Rekanan Baru
      </a>
    </div>

    <!-- Grid / Cards: Hanya Logo & Nama PT -->
    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
      <?php if (empty($list)): ?>
        <div class="col-span-full bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200/80">
          Belum ada perusahaan rekanan. Klik <b>"Tambah Rekanan Baru"</b> untuk mulai mengisi daftar rekanan.
        </div>
      <?php else: ?>
        <?php foreach ($list as $item): ?>
          <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md hover:border-blue-200 transition flex flex-col justify-between group">
            <div>
              <div class="flex items-center justify-between mb-3 text-[11px] text-slate-400">
                <span class="font-bold text-slate-400">#<?= $item['id'] ?></span>
                <?php if ($item['featured']): ?>
                  <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-extrabold">★ Featured</span>
                <?php endif; ?>
              </div>

              <!-- Prominent Logo Canvas -->
              <div class="w-full h-24 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center p-3 mb-4 group-hover:bg-white group-hover:border-slate-200 transition shadow-inner">
                <?php if (!empty($item['logo'])): ?>
                  <img src="../<?= htmlspecialchars($item['logo']) ?>" alt="Logo" class="max-h-16 max-w-[85%] object-contain filter group-hover:scale-105 transition-transform duration-300">
                <?php else: ?>
                  <div class="w-12 h-12 rounded-xl bg-navy text-orangebrand font-black text-sm flex items-center justify-center shadow-sm">
                    <?= strtoupper(substr($item['name'], 4, 2) ?: substr($item['name'], 0, 2)) ?>
                  </div>
                <?php endif; ?>
              </div>

              <!-- Nama Perusahaan Saja -->
              <h4 class="text-navy text-sm font-extrabold leading-snug group-hover:text-bluebrand transition text-center line-clamp-2 min-h-[2.5rem]">
                <?= htmlspecialchars($item['name']) ?>
              </h4>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-center gap-4 text-xs">
              <a href="rekanan.php?action=edit&id=<?= $item['id'] ?>" class="text-slate-600 hover:text-bluebrand font-bold text-xs flex items-center gap-1">
                ✎ Edit
              </a>
              <span class="text-slate-200">|</span>
              <a href="rekanan.php?action=delete&id=<?= $item['id'] ?>&token=<?= csrfToken() ?>" onclick="return confirm('Hapus perusahaan rekanan ini?');" class="text-rose-500 hover:text-rose-700 font-bold text-xs flex items-center gap-1">
                ✕ Hapus
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
