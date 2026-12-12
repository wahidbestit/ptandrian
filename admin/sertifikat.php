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
        $stmt = $pdo->prepare("SELECT file_path FROM sertifikat WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row && !empty($row['file_path']) && str_starts_with($row['file_path'], 'assets/uploads/')) {
            $filePath = __DIR__ . '/../' . $row['file_path'];
            if (file_exists($filePath)) @unlink($filePath);
        }

        $stmtDel = $pdo->prepare("DELETE FROM sertifikat WHERE id = ?");
        $stmtDel->execute([$id]);
        setFlashMessage('success', 'Sertifikat berhasil dihapus.');
    } else {
        setFlashMessage('error', 'Token keamanan tidak valid.');
    }
    header('Location: ' . getAdminUrl('sertifikat.php'));
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $holder_name = trim($_POST['holder_name'] ?? '');
        $cert_type = trim($_POST['cert_type'] ?? 'AK3 Umum');
        $cert_number = trim($_POST['cert_number'] ?? '');
        $issuer = trim($_POST['issuer'] ?? 'Kemnaker RI');
        $issue_date = !empty($_POST['issue_date']) ? $_POST['issue_date'] : null;
        $valid_until = !empty($_POST['valid_until']) ? $_POST['valid_until'] : null;
        $status = $_POST['status'] ?? 'Aktif';
        $cert_id = (int)($_POST['id'] ?? 0);

        if (empty($title) || empty($holder_name)) {
            $error = 'Nama sertifikat dan nama pemegang lisensi wajib diisi.';
        } else {
            try {
                $filePath = $_POST['existing_file_path'] ?? '';

                if (!empty($_FILES['cert_file']['name'])) {
                    $uploaded = handleUpload($_FILES['cert_file'], 'sertifikat', ['jpg','jpeg','png','webp','pdf'], 25);
                    if ($uploaded) {
                        $filePath = $uploaded;
                    }
                }

                if (empty($filePath)) {
                    throw new Exception("Silakan pilih berkas scan sertifikat.");
                }

                if ($cert_id > 0) {
                    $stmt = $pdo->prepare("UPDATE sertifikat SET title = ?, holder_name = ?, cert_type = ?, cert_number = ?, issuer = ?, issue_date = ?, valid_until = ?, file_path = ?, status = ? WHERE id = ?");
                    $stmt->execute([$title, $holder_name, $cert_type, $cert_number, $issuer, $issue_date, $valid_until, $filePath, $status, $cert_id]);
                    setFlashMessage('success', 'Sertifikat berhasil diperbarui.');
                } else {
                    $stmt = $pdo->prepare("INSERT INTO sertifikat (title, holder_name, cert_type, cert_number, issuer, issue_date, valid_until, file_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $holder_name, $cert_type, $cert_number, $issuer, $issue_date, $valid_until, $filePath, $status]);
                    setFlashMessage('success', 'Sertifikat baru berhasil ditambahkan.');
                }

                header('Location: ' . getAdminUrl('sertifikat.php'));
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
    $stmt = $pdo->prepare("SELECT * FROM sertifikat WHERE id = ?");
    $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}

// Fetch list with search
$search = trim($_GET['q'] ?? '');
if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM sertifikat WHERE title LIKE ? OR holder_name LIKE ? OR cert_type LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM sertifikat ORDER BY id DESC");
}
$list = $stmt->fetchAll();

$pageTitle = 'Upload Sertifikat & Lisensi Ahli K3';
$pageHeading = 'Manajemen Sertifikat Personel & PJK3';
$pageSubtitle = 'Upload dan kelola sertifikasi Ahli K3, lisensi teknisi, dan kompetensi personel';
require_once __DIR__ . '/layout/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
  <!-- Form Create / Edit -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-3xl">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
      <div>
        <h2 class="text-xl font-extrabold text-navy"><?= $action === 'edit' ? 'Sunting Sertifikat' : 'Upload Sertifikat Baru' ?></h2>
        <p class="text-xs text-slate-500">Unggah berkas pindaian sertifikat Ahli K3 atau kompetensi teknis</p>
      </div>
      <a href="sertifikat.php" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
        ← Kembali ke Daftar
      </a>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="sertifikat.php" method="POST" enctype="multipart/form-data" class="space-y-6">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <input type="hidden" name="id" value="<?= $editItem['id'] ?? 0 ?>">
      <input type="hidden" name="existing_file_path" value="<?= htmlspecialchars($editItem['file_path'] ?? '') ?>">

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nama / Judul Sertifikat <span class="text-rose-500">*</span></label>
        <input type="text" name="title" required placeholder="Contoh: Sertifikat Ahli K3 Pesawat Tenaga & Produksi (PTP)" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nama Pemegang Sertifikat <span class="text-rose-500">*</span></label>
          <input type="text" name="holder_name" required placeholder="Contoh: Noldi Andrian, S.Kom" value="<?= htmlspecialchars($editItem['holder_name'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Bidang / Jenis Kompetensi K3</label>
          <select name="cert_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <?php
            $types = ['AK3 PTP', 'AK3 Elevator & Eskalator', 'AK3 Umum', 'AK3 PAPA', 'AK3 Listrik', 'Teknisi Listrik', 'NDT', 'CSMS & K3', 'Lainnya'];
            foreach ($types as $t):
              $sel = ($editItem['cert_type'] ?? '') === $t ? 'selected' : '';
              echo "<option value=\"$t\" $sel>$t</option>";
            endforeach;
            ?>
          </select>
        </div>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nomor Sertifikat / Registrasi SK</label>
          <input type="text" name="cert_number" placeholder="Contoh: KEP.549/BINWASK3-PNK3/V/2021" value="<?= htmlspecialchars($editItem['cert_number'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Lembaga Penerbit Sertifikat</label>
          <input type="text" name="issuer" placeholder="Contoh: Kementerian Ketenagakerjaan RI / BNSP" value="<?= htmlspecialchars($editItem['issuer'] ?? 'Kemnaker RI') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Tanggal Terbit</label>
          <input type="date" name="issue_date" value="<?= htmlspecialchars($editItem['issue_date'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Masa Berlaku Hingga</label>
          <input type="date" name="valid_until" value="<?= htmlspecialchars($editItem['valid_until'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Status Lisensi</label>
          <select name="status" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <option value="Aktif" <?= ($editItem['status'] ?? 'Aktif') === 'Aktif' ? 'selected' : '' ?>>Aktif & Valid</option>
            <option value="Dalam Perpanjangan" <?= ($editItem['status'] ?? '') === 'Dalam Perpanjangan' ? 'selected' : '' ?>>Dalam Perpanjangan</option>
            <option value="Kedaluwarsa" <?= ($editItem['status'] ?? '') === 'Kedaluwarsa' ? 'selected' : '' ?>>Kedaluwarsa</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Upload Berkas Scan Sertifikat (JPG, PNG, atau PDF)</label>
        <input type="file" name="cert_file" accept="image/*,application/pdf" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 cursor-pointer">
        <?php if (!empty($editItem['file_path'])): ?>
          <p class="text-[11px] text-slate-500 mt-1">Berkas saat ini: <code class="text-amber-600 font-bold"><?= htmlspecialchars($editItem['file_path']) ?></code></p>
        <?php endif; ?>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="sertifikat.php" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-md transition">
          <?= $action === 'edit' ? 'Simpan Perubahan' : 'Upload Sertifikat' ?>
        </button>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- List View -->
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
      <!-- Search -->
      <form action="sertifikat.php" method="GET" class="relative max-w-sm flex-1">
        <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama pemegang, nomor, atau jenis sertifikat..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">🔍</span>
      </form>

      <!-- Add Button -->
      <a href="sertifikat.php?action=create" class="px-5 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
        <span>+</span> Upload Sertifikat Baru
      </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
              <th class="py-3.5 px-4">Nama Sertifikat</th>
              <th class="py-3.5 px-4">Pemegang Sertifikat</th>
              <th class="py-3.5 px-4">Jenis / Kompetensi</th>
              <th class="py-3.5 px-4">No. Registrasi / SK</th>
              <th class="py-3.5 px-4">Masa Berlaku</th>
              <th class="py-3.5 px-4">Status</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            <?php if (empty($list)): ?>
              <tr>
                <td colspan="7" class="py-8 text-center text-slate-400">
                  Belum ada data sertifikat. Klik <b>"Upload Sertifikat Baru"</b> untuk menambahkan.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($list as $item): ?>
                <tr class="hover:bg-slate-50/70 transition">
                  <td class="py-3.5 px-4">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-12 rounded-lg bg-slate-100 overflow-hidden shrink-0 border border-slate-200 relative">
                        <?php if (str_ends_with(strtolower($item['file_path']), '.pdf')): ?>
                          <div class="w-full h-full flex items-center justify-center bg-rose-50 text-rose-600 font-extrabold text-[10px]">PDF</div>
                        <?php else: ?>
                          <img src="../<?= htmlspecialchars($item['file_path']) ?>" class="w-full h-full object-cover object-top" alt="">
                        <?php endif; ?>
                      </div>
                      <div class="min-w-0 max-w-xs">
                        <b class="text-navy block truncate"><?= htmlspecialchars($item['title']) ?></b>
                        <span class="text-[10px] text-slate-400"><?= htmlspecialchars($item['issuer'] ?? 'Kemnaker RI') ?></span>
                      </div>
                    </div>
                  </td>
                  <td class="py-3.5 px-4 font-semibold text-navy"><?= htmlspecialchars($item['holder_name']) ?></td>
                  <td class="py-3.5 px-4">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 font-bold text-[10px]"><?= htmlspecialchars($item['cert_type']) ?></span>
                  </td>
                  <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600"><?= htmlspecialchars($item['cert_number'] ?? '-') ?></td>
                  <td class="py-3.5 px-4 text-slate-500 text-[11px]"><?= !empty($item['valid_until']) ? formatDateIndo($item['valid_until']) : 'Tetap' ?></td>
                  <td class="py-3.5 px-4">
                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold <?= $item['status'] === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                      <?= htmlspecialchars($item['status']) ?>
                    </span>
                  </td>
                  <td class="py-3.5 px-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                      <a href="../<?= htmlspecialchars($item['file_path']) ?>" target="_blank" class="p-1.5 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition" title="Lihat Berkas">
                        ↗
                      </a>
                      <a href="sertifikat.php?action=edit&id=<?= $item['id'] ?>" class="p-1.5 rounded-lg text-slate-500 hover:text-bluebrand hover:bg-blue-50 transition" title="Edit">
                        ✎
                      </a>
                      <a href="sertifikat.php?action=delete&id=<?= $item['id'] ?>&token=<?= csrfToken() ?>" onclick="return confirm('Hapus sertifikat ini?');" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus">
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
