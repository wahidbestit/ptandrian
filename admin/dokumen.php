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
        $stmt = $pdo->prepare("SELECT file_path FROM dokumen WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['file_path']) && str_starts_with($row['file_path'], 'assets/uploads/')) {
            $filePath = __DIR__ . '/../' . $row['file_path'];
            if (file_exists($filePath)) @unlink($filePath);
        }

        $stmtDel = $pdo->prepare("DELETE FROM dokumen WHERE id = ?");
        $stmtDel->execute([$id]);
        setFlashMessage('success', 'Dokumen scan berhasil dihapus.');
    } else {
        setFlashMessage('error', 'Token keamanan tidak valid.');
    }
    header('Location: ' . getAdminUrl('dokumen.php'));
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $category = $_POST['category'] ?? 'legal';
        $tag = trim($_POST['tag'] ?? ($category === 'legal' ? 'Legalitas' : 'Administrasi'));
        $doc_number = trim($_POST['doc_number'] ?? '');
        $page_number = !empty($_POST['page_number']) ? (int)$_POST['page_number'] : null;
        $description = trim($_POST['description'] ?? '');
        $doc_id = (int)($_POST['id'] ?? 0);

        if (empty($title)) {
            $error = 'Nama atau judul dokumen wajib diisi.';
        } else {
            try {
                $filePath = $_POST['existing_file_path'] ?? '';

                if (!empty($_FILES['doc_file']['name'])) {
                    $uploaded = handleUpload($_FILES['doc_file'], 'dokumen', ['jpg','jpeg','png','webp','pdf'], 25);
                    if ($uploaded) {
                        $filePath = $uploaded;
                    }
                }

                if (empty($filePath)) {
                    throw new Exception("Silakan pilih berkas scan dokumen (gambar atau PDF).");
                }

                if ($doc_id > 0) {
                    $stmt = $pdo->prepare("UPDATE dokumen SET title = ?, category = ?, tag = ?, doc_number = ?, file_path = ?, page_number = ?, description = ? WHERE id = ?");
                    $stmt->execute([$title, $category, $tag, $doc_number, $filePath, $page_number, $description, $doc_id]);
                    setFlashMessage('success', 'Dokumen berhasil diperbarui.');
                } else {
                    $stmt = $pdo->prepare("INSERT INTO dokumen (title, category, tag, doc_number, file_path, page_number, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $category, $tag, $doc_number, $filePath, $page_number, $description]);
                    setFlashMessage('success', 'Dokumen scan baru berhasil ditambahkan.');
                }

                header('Location: ' . getAdminUrl('dokumen.php'));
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
    $stmt = $pdo->prepare("SELECT * FROM dokumen WHERE id = ?");
    $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}

// Fetch list with filter
$filterCat = $_GET['cat'] ?? 'all';
if ($filterCat === 'legal' || $filterCat === 'company' || $filterCat === 'certificate') {
    $stmt = $pdo->prepare("SELECT * FROM dokumen WHERE category = ? ORDER BY page_number ASC, id ASC");
    $stmt->execute([$filterCat]);
} else {
    $stmt = $pdo->query("SELECT * FROM dokumen ORDER BY id ASC");
}
$list = $stmt->fetchAll();

$pageTitle = 'Manajemen Dokumen Scan';
$pageHeading = 'Dokumen Scan Legalitas & Administrasi';
$pageSubtitle = 'Upload dan kelola pindaian dokumen legalitas, izin operasional, dan administrasi';
require_once __DIR__ . '/layout/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
  <!-- Form Create / Edit -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-3xl">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
      <div>
        <h2 class="text-xl font-extrabold text-navy"><?= $action === 'edit' ? 'Sunting Dokumen Scan' : 'Upload Dokumen Scan Baru' ?></h2>
        <p class="text-xs text-slate-500">Tambahkan pindaian berkas legalitas, NIB, akta, atau izin operasional</p>
      </div>
      <a href="dokumen.php" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
        ← Kembali ke Daftar
      </a>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="dokumen.php" method="POST" enctype="multipart/form-data" class="space-y-6">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <input type="hidden" name="id" value="<?= $editItem['id'] ?? 0 ?>">
      <input type="hidden" name="existing_file_path" value="<?= htmlspecialchars($editItem['file_path'] ?? '') ?>">

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nama / Judul Dokumen Scan <span class="text-rose-500">*</span></label>
        <input type="text" name="title" required placeholder="Contoh: Akta Perubahan Notaris & SK Kemenkumham RI" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Kategori</label>
          <select name="category" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <option value="legal" <?= ($editItem['category'] ?? 'legal') === 'legal' ? 'selected' : '' ?>>Legalitas Resmi</option>
            <option value="company" <?= ($editItem['category'] ?? '') === 'company' ? 'selected' : '' ?>>Administrasi & Pajak</option>
            <option value="certificate" <?= ($editItem['category'] ?? '') === 'certificate' ? 'selected' : '' ?>>Sertifikasi & Lisensi</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Label Tag</label>
          <input type="text" name="tag" placeholder="Misal: Legalitas / Administrasi" value="<?= htmlspecialchars($editItem['tag'] ?? 'Legalitas') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nomor Dokumen / SK</label>
          <input type="text" name="doc_number" placeholder="Contoh: AHU-0012948.AH.01.01" value="<?= htmlspecialchars($editItem['doc_number'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Urutan / Halaman Dokumen</label>
          <input type="number" name="page_number" placeholder="Contoh: 1, 2, 6..." value="<?= htmlspecialchars($editItem['page_number'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Upload Berkas Scan (JPG, PNG, atau PDF)</label>
          <input type="file" name="doc_file" accept="image/*,application/pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
          <?php if (!empty($editItem['file_path'])): ?>
            <p class="text-[11px] text-slate-500 mt-1">Berkas saat ini: <code class="text-indigo-600 font-bold"><?= htmlspecialchars($editItem['file_path']) ?></code></p>
          <?php endif; ?>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Keterangan Tambahan Dokumen</label>
        <textarea name="description" rows="3" placeholder="Penjelasan mengenai dokumen legalitas atau fungsi pindaian ini..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="dokumen.php" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-md transition">
          <?= $action === 'edit' ? 'Simpan Perubahan' : 'Upload Dokumen' ?>
        </button>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- List View -->
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
      <!-- Tabs -->
      <div class="flex items-center gap-2 bg-slate-200/60 p-1 rounded-xl text-xs font-bold">
        <a href="dokumen.php" class="px-4 py-2 rounded-lg <?= $filterCat === 'all' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">Semua (<?= count($list) ?>)</a>
        <a href="dokumen.php?cat=legal" class="px-4 py-2 rounded-lg <?= $filterCat === 'legal' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">Legalitas</a>
        <a href="dokumen.php?cat=company" class="px-4 py-2 rounded-lg <?= $filterCat === 'company' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">Administrasi</a>
        <a href="dokumen.php?cat=certificate" class="px-4 py-2 rounded-lg <?= $filterCat === 'certificate' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">Sertifikasi</a>
      </div>

      <!-- Add Button -->
      <a href="dokumen.php?action=create" class="px-5 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
        <span>+</span> Upload Dokumen Scan
      </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
              <th class="py-3.5 px-4">Dokumen Scan</th>
              <th class="py-3.5 px-4">Kategori / Tag</th>
              <th class="py-3.5 px-4">Nomor Dokumen</th>
              <th class="py-3.5 px-4">Hal / Ref</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <?php if (empty($list)): ?>
              <tr>
                <td colspan="5" class="py-8 text-center text-slate-400">
                  Belum ada dokumen scan. Klik <b>"Upload Dokumen Scan"</b> untuk mengunggah dokumen baru.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($list as $item): ?>
                <tr class="hover:bg-slate-50/70 transition">
                  <td class="py-3.5 px-4">
                    <div class="flex items-center gap-3">
                      <div class="w-12 h-14 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200 relative">
                        <?php if (str_ends_with(strtolower($item['file_path']), '.pdf')): ?>
                          <div class="w-full h-full flex items-center justify-center bg-rose-50 text-rose-600 font-extrabold text-[10px]">PDF</div>
                        <?php else: ?>
                          <img src="../<?= htmlspecialchars($item['file_path']) ?>" class="w-full h-full object-cover object-top" alt="">
                        <?php endif; ?>
                      </div>
                      <div class="min-w-0 max-w-xs sm:max-w-md">
                        <b class="text-navy block truncate"><?= htmlspecialchars($item['title']) ?></b>
                        <span class="text-[11px] text-slate-400 line-clamp-1"><?= htmlspecialchars($item['description'] ?? '-') ?></span>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-bold text-[10px]"><?= htmlspecialchars($item['tag']) ?></span>
                  </td>
                  <td class="py-3.5 px-4 font-mono text-slate-600"><?= htmlspecialchars($item['doc_number'] ?? '-') ?></td>
                  <td class="py-3.5 px-4 text-slate-500 font-bold"><?= $item['page_number'] ? 'Hal. ' . $item['page_number'] : '-' ?></td>
                  <td class="py-3.5 px-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                      <a href="../<?= htmlspecialchars($item['file_path']) ?>" target="_blank" class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition" title="Lihat Berkas">
                        ↗
                      </a>
                      <a href="dokumen.php?action=edit&id=<?= $item['id'] ?>" class="p-1.5 rounded-lg text-slate-500 hover:text-bluebrand hover:bg-blue-50 transition" title="Edit">
                        ✎
                      </a>
                      <a href="dokumen.php?action=delete&id=<?= $item['id'] ?>&token=<?= csrfToken() ?>" onclick="return confirm('Hapus dokumen scan ini?');" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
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
