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
        $stmt = $pdo->prepare("SELECT image FROM berita WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['image']) && str_starts_with($row['image'], 'assets/uploads/')) {
            $filePath = __DIR__ . '/../' . $row['image'];
            if (file_exists($filePath)) @unlink($filePath);
        }

        $stmtDel = $pdo->prepare("DELETE FROM berita WHERE id = ?");
        $stmtDel->execute([$id]);
        setFlashMessage('success', 'Berita berhasil dihapus.');
    } else {
        setFlashMessage('error', 'Token keamanan tidak valid.');
    }
    header('Location: ' . getAdminUrl('berita.php'));
    exit;
}

// Handle Form Submit (Create / Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'Umum');
        $author = trim($_POST['author'] ?? $currentUser['name']);
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status = $_POST['status'] ?? 'published';
        $post_id = (int)($_POST['id'] ?? 0);

        if (empty($title) || empty($content)) {
            $error = 'Judul berita dan konten wajib diisi.';
        } else {
            try {
                // Handle image upload
                $imagePath = $_POST['existing_image'] ?? '';
                if (!empty($_FILES['image']['name'])) {
                    $uploaded = handleUpload($_FILES['image'], 'berita', ['jpg','jpeg','png','webp']);
                    if ($uploaded) {
                        $imagePath = $uploaded;
                    }
                }

                if ($post_id > 0) {
                    // Update
                    $stmt = $pdo->prepare("UPDATE berita SET title = ?, category = ?, author = ?, excerpt = ?, content = ?, image = ?, status = ? WHERE id = ?");
                    $stmt->execute([$title, $category, $author, $excerpt, $content, $imagePath, $status, $post_id]);
                    setFlashMessage('success', 'Berita berhasil diperbarui.');
                } else {
                    // Create
                    $slugBase = slugify($title);
                    $slug = $slugBase;
                    $counter = 1;
                    while ($pdo->query("SELECT COUNT(*) FROM berita WHERE slug = " . $pdo->quote($slug))->fetchColumn() > 0) {
                        $slug = $slugBase . '-' . $counter++;
                    }

                    $stmt = $pdo->prepare("INSERT INTO berita (title, slug, category, author, excerpt, content, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $slug, $category, $author, $excerpt, $content, $imagePath, $status]);
                    setFlashMessage('success', 'Berita berhasil ditambahkan.');
                }
                header('Location: ' . getAdminUrl('berita.php'));
                exit;
            } catch (Exception $e) {
                $error = 'Terjadi kesalahan: ' . $e->getMessage();
            }
        }
    }
}

// Fetch single item if edit
$editItem = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}

// Fetch list with search
$search = trim($_GET['q'] ?? '');
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE title LIKE ? OR category LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM berita ORDER BY created_at DESC");
}
$list = $stmt->fetchAll();

$pageTitle = 'Manajemen Berita & Artikel';
$pageHeading = 'Post Berita K3';
$pageSubtitle = 'Tulis, sunting, dan publikasikan artikel atau berita seputar K3';
require_once __DIR__ . '/layout/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
  <!-- Form Create / Edit -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-4xl">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
      <div>
        <h2 class="text-xl font-extrabold text-navy"><?= $action === 'edit' ? 'Sunting Berita' : 'Tulis Berita Baru' ?></h2>
        <p class="text-xs text-slate-500">Lengkapi formulir di bawah untuk menerbitkan artikel</p>
      </div>
      <a href="berita.php" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
        ← Kembali ke Daftar
      </a>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="berita.php" method="POST" enctype="multipart/form-data" class="space-y-6">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <input type="hidden" name="id" value="<?= $editItem['id'] ?? 0 ?>">
      <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editItem['image'] ?? '') ?>">

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Judul Berita / Artikel <span class="text-rose-500">*</span></label>
        <input type="text" name="title" required placeholder="Contoh: Pentingnya Riksa Uji K3 Bejana Tekan" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Kategori Berita</label>
          <select name="category" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <?php
            $cats = ['Regulasi K3', 'Inspeksi Teknis', 'Manajemen K3', 'Sertifikasi', 'Kegiatan Perusahaan', 'Edukasi K3'];
            foreach ($cats as $c):
              $sel = ($editItem['category'] ?? '') === $c ? 'selected' : '';
              echo "<option value=\"$c\" $sel>$c</option>";
            endforeach;
            ?>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Penulis / Author</label>
          <input type="text" name="author" value="<?= htmlspecialchars($editItem['author'] ?? $currentUser['name']) ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Status Publikasi</label>
          <select name="status" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <option value="published" <?= ($editItem['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Dipublikasikan (Aktif)</option>
            <option value="draft" <?= ($editItem['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft (Simpan Sementara)</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Ringkasan Singkat (Excerpt)</label>
        <textarea name="excerpt" rows="2" placeholder="Ringkasan 1-2 kalimat untuk pratinjau kartu berita..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition"><?= htmlspecialchars($editItem['excerpt'] ?? '') ?></textarea>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Gambar Sampul (Thumbnail)</label>
        <div class="flex items-center gap-4">
          <?php if (!empty($editItem['image'])): ?>
            <div class="w-20 h-16 rounded-xl border border-slate-200 overflow-hidden bg-slate-100 shrink-0">
              <img src="../<?= htmlspecialchars($editItem['image']) ?>" alt="Preview" class="w-full h-full object-cover">
            </div>
          <?php endif; ?>
          <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-bluebrand hover:file:bg-blue-100 cursor-pointer">
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Format didukung: JPG, PNG, WEBP. Maksimal 5MB.</p>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Isi Berita Lengkap <span class="text-rose-500">*</span></label>
        <textarea name="content" rows="10" required placeholder="Tuliskan isi artikel lengkap di sini..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition font-sans"><?= htmlspecialchars($editItem['content'] ?? '') ?></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="berita.php" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-md transition">
          <?= $action === 'edit' ? 'Simpan Perubahan' : 'Terbitkan Berita' ?>
        </button>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- List View -->
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
      <!-- Search -->
      <form action="berita.php" method="GET" class="relative max-w-sm flex-1">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari judul berita atau kategori..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">🔍</span>
      </form>

      <!-- Add Button -->
      <a href="berita.php?action=create" class="px-5 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
        <span>+</span> Tulis Berita Baru
      </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
              <th class="py-3.5 px-4">Artikel</th>
              <th class="py-3.5 px-4">Kategori</th>
              <th class="py-3.5 px-4">Penulis</th>
              <th class="py-3.5 px-4">Tanggal</th>
              <th class="py-3.5 px-4">Status</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <?php if (empty($list)): ?>
              <tr>
                <td colspan="6" class="py-8 text-center text-slate-400">
                  Belum ada berita yang ditemukan. Klik <b>"Tulis Berita Baru"</b> untuk mulai menambahkan.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($list as $item): ?>
                <tr class="hover:bg-slate-50/70 transition">
                  <td class="py-3.5 px-4">
                    <div class="flex items-center gap-3">
                      <div class="w-12 h-10 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                        <img src="../<?= !empty($item['image']) ? htmlspecialchars($item['image']) : 'assets/page-01.jpg' ?>" class="w-full h-full object-cover" alt="">
                      </div>
                      <div class="min-w-0 max-w-xs sm:max-w-md">
                        <b class="text-navy block truncate"><?= htmlspecialchars($item['title']) ?></b>
                        <span class="text-[10px] text-slate-400"><?= $item['views'] ?>x dilihat</span>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-50 text-bluebrand font-bold text-[10px]"><?= htmlspecialchars($item['category']) ?></span>
                  </td>
                  <td class="py-3.5 px-4 text-slate-600 font-medium"><?= htmlspecialchars($item['author']) ?></td>
                  <td class="py-3.5 px-4 text-slate-500"><?= formatDateIndo($item['created_at']) ?></td>
                  <td class="py-3.5 px-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-extrabold <?= $item['status'] === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' ?>">
                      <?= $item['status'] === 'published' ? 'Aktif' : 'Draft' ?>
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                      <a href="berita.php?action=edit&id=<?= $item['id'] ?>" class="p-1.5 rounded-lg text-slate-500 hover:text-bluebrand hover:bg-blue-50 transition" title="Edit">
                        ✎
                      </a>
                      <a href="berita.php?action=delete&id=<?= $item['id'] ?>&token=<?= csrfToken() ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?');" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
                        🗑
                      </a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
