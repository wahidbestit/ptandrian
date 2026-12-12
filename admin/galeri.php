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
        $stmt = $pdo->prepare("SELECT media_url, thumbnail FROM galeri WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            if (!empty($row['media_url']) && str_starts_with($row['media_url'], 'assets/uploads/')) {
                $filePath = __DIR__ . '/../' . $row['media_url'];
                if (file_exists($filePath)) @unlink($filePath);
            }
            if (!empty($row['thumbnail']) && str_starts_with($row['thumbnail'], 'assets/uploads/')) {
                $thumbPath = __DIR__ . '/../' . $row['thumbnail'];
                if (file_exists($thumbPath)) @unlink($thumbPath);
            }
        }

        $stmtDel = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
        $stmtDel->execute([$id]);
        setFlashMessage('success', 'Item galeri berhasil dihapus.');
    } else {
        setFlashMessage('error', 'Token keamanan tidak valid.');
    }
    header('Location: ' . getAdminUrl('galeri.php'));
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $type = $_POST['type'] ?? 'foto';
        $category = trim($_POST['category'] ?? 'Kegiatan');
        $video_url = trim($_POST['video_url'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $date_taken = $_POST['date_taken'] ?? date('Y-m-d');
        $item_id = (int)($_POST['id'] ?? 0);

        if (empty($title)) {
            $error = 'Judul kegiatan galeri wajib diisi.';
        } else {
            try {
                $media_url = $_POST['existing_media_url'] ?? '';
                $thumbnail = $_POST['existing_thumbnail'] ?? '';

                if ($type === 'foto') {
                    // Check foto_file or fallback media_file
                    $fileToUpload = (!empty($_FILES['foto_file']['name'])) ? $_FILES['foto_file'] : ((!empty($_FILES['media_file']['name'])) ? $_FILES['media_file'] : null);
                    if ($fileToUpload && $fileToUpload['error'] === UPLOAD_ERR_OK) {
                        $uploaded = handleUpload($fileToUpload, 'galeri', ['jpg','jpeg','png','webp']);
                        if ($uploaded) {
                            $media_url = $uploaded;
                            $thumbnail = $uploaded;
                        }
                    }
                } else {
                    // Video
                    $videoToUpload = (!empty($_FILES['video_file']['name'])) ? $_FILES['video_file'] : ((!empty($_FILES['media_file']['name'])) ? $_FILES['media_file'] : null);
                    if ($videoToUpload && $videoToUpload['error'] === UPLOAD_ERR_OK) {
                        $uploaded = handleUpload($videoToUpload, 'galeri', ['mp4','webm']);
                        if ($uploaded) {
                            $media_url = $uploaded;
                        }
                    } elseif (!empty($video_url)) {
                        $media_url = convertToEmbedUrl($video_url);
                    }

                    // Optional video thumbnail
                    if (!empty($_FILES['thumbnail_file']['name']) && $_FILES['thumbnail_file']['error'] === UPLOAD_ERR_OK) {
                        $uploadedThumb = handleUpload($_FILES['thumbnail_file'], 'galeri', ['jpg','jpeg','png','webp']);
                        if ($uploadedThumb) {
                            $thumbnail = $uploadedThumb;
                        }
                    }
                }

                if (empty($media_url)) {
                    throw new Exception("Silakan upload berkas gambar/video atau masukkan tautan video.");
                }

                if ($item_id > 0) {
                    $stmt = $pdo->prepare("UPDATE galeri SET title = ?, type = ?, category = ?, media_url = ?, thumbnail = ?, description = ?, date_taken = ? WHERE id = ?");
                    $stmt->execute([$title, $type, $category, $media_url, $thumbnail, $description, $date_taken, $item_id]);
                    setFlashMessage('success', 'Galeri berhasil diperbarui.');
                } else {
                    $stmt = $pdo->prepare("INSERT INTO galeri (title, type, category, media_url, thumbnail, description, date_taken) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $type, $category, $media_url, $thumbnail, $description, $date_taken]);
                    setFlashMessage('success', 'Galeri baru berhasil ditambahkan.');
                }

                header('Location: ' . getAdminUrl('galeri.php'));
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
    $stmt = $pdo->prepare("SELECT * FROM galeri WHERE id = ?");
    $stmt->execute([$id]);
    $editItem = $stmt->fetch();
}

// Fetch list with filter
$filterType = $_GET['type'] ?? 'all';
if ($filterType === 'foto' || $filterType === 'video') {
    $stmt = $pdo->prepare("SELECT * FROM galeri WHERE type = ? ORDER BY date_taken DESC, id DESC");
    $stmt->execute([$filterType]);
} else {
    $stmt = $pdo->query("SELECT * FROM galeri ORDER BY date_taken DESC, id DESC");
}
$list = $stmt->fetchAll();

$pageTitle = 'Galeri Foto & Video';
$pageHeading = 'Galeri Kegiatan K3';
$pageSubtitle = 'Kelola dokumentasi foto dan video kegiatan, inspeksi, dan pelatihan';
require_once __DIR__ . '/layout/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
  <!-- Form Create / Edit -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 max-w-3xl">
    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
      <div>
        <h2 class="text-xl font-extrabold text-navy"><?= $action === 'edit' ? 'Sunting Item Galeri' : 'Upload Galeri Baru' ?></h2>
        <p class="text-xs text-slate-500">Unggah foto kegiatan lapangan atau video dokumentasi K3</p>
      </div>
      <a href="galeri.php" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
        ← Kembali ke Daftar
      </a>
    </div>

    <?php if (!empty($error)): ?>
      <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="galeri.php" method="POST" enctype="multipart/form-data" class="space-y-6">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <input type="hidden" name="id" value="<?= $editItem['id'] ?? 0 ?>">
      <input type="hidden" name="existing_media_url" value="<?= htmlspecialchars($editItem['media_url'] ?? '') ?>">
      <input type="hidden" name="existing_thumbnail" value="<?= htmlspecialchars($editItem['thumbnail'] ?? '') ?>">

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Judul Dokumentasi Kegiatan <span class="text-rose-500">*</span></label>
        <input type="text" name="title" required placeholder="Contoh: Inspeksi K3 Crane Pelabuhan di Merak" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
      </div>

      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Tipe Media</label>
          <select id="mediaTypeSelect" name="type" onchange="toggleMediaType(this.value)" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <option value="foto" <?= ($editItem['type'] ?? 'foto') === 'foto' ? 'selected' : '' ?>>Foto Kegiatan</option>
            <option value="video" <?= ($editItem['type'] ?? '') === 'video' ? 'selected' : '' ?>>Video Dokumentasi</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Kategori Kegiatan</label>
          <select name="category" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <?php
            $cats = ['Inspeksi & Uji', 'Pelatihan K3', 'Sertifikasi', 'Sosialisasi K3', 'Kegiatan Lapangan', 'NDT & Kalibrasi', 'Inspeksi Listrik'];
            foreach ($cats as $c):
              $sel = ($editItem['category'] ?? '') === $c ? 'selected' : '';
              echo "<option value=\"$c\" $sel>$c</option>";
            endforeach;
            ?>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Tanggal Kegiatan</label>
          <input type="date" name="date_taken" value="<?= htmlspecialchars($editItem['date_taken'] ?? date('Y-m-d')) ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>
      </div>

      <!-- Foto Upload Section -->
      <div id="fotoUploadSection" class="<?= ($editItem['type'] ?? 'foto') === 'video' ? 'hidden' : '' ?>">
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Upload Berkas Foto</label>
        <div class="flex items-center gap-4">
          <div class="w-20 h-16 rounded-xl border border-slate-200 overflow-hidden bg-slate-100 shrink-0 flex items-center justify-center">
            <img id="fotoPreviewImg" src="../<?= !empty($editItem['media_url']) && ($editItem['type'] ?? 'foto') === 'foto' ? htmlspecialchars($editItem['media_url']) : 'assets/logo.png' ?>" alt="Preview" class="w-full h-full object-cover">
          </div>
          <input type="file" id="fotoFileInput" name="foto_file" accept="image/*" onchange="previewSelectedImage(this, 'fotoPreviewImg')" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP. Maks 10MB.</p>
      </div>

      <!-- Video Section -->
      <div id="videoUploadSection" class="<?= ($editItem['type'] ?? 'foto') === 'video' ? '' : 'hidden' ?> space-y-4">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Tautan Video YouTube / Link Embed</label>
          <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." value="<?= htmlspecialchars(($editItem['type'] ?? '') === 'video' && str_starts_with($editItem['media_url'] ?? '', 'http') ? $editItem['media_url'] : '') ?>" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
          <p class="text-[11px] text-slate-400 mt-1">Masukkan URL YouTube langsung (misal: https://www.youtube.com/watch?v=...) atau link embed.</p>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">ATAU Upload Berkas Video (MP4)</label>
          <input type="file" id="videoFileInput" name="video_file" accept="video/mp4,video/webm" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-50 file:text-rose-700 hover:file:bg-rose-100 cursor-pointer">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Thumbnail Video (Gambar Pratinjau)</label>
          <input type="file" name="thumbnail_file" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-bluebrand hover:file:bg-blue-100 cursor-pointer">
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Deskripsi / Keterangan Dokumentasi</label>
        <textarea name="description" rows="3" placeholder="Jelaskan secara singkat kegiatan atau objek inspeksi pada dokumentasi ini..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
        <a href="galeri.php" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">Batal</a>
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-md transition">
          <?= $action === 'edit' ? 'Simpan Perubahan' : 'Upload Galeri' ?>
        </button>
      </div>
    </form>
  </div>

  <script>
    function toggleMediaType(type) {
      const fotoSec = document.getElementById('fotoUploadSection');
      const videoSec = document.getElementById('videoUploadSection');
      const fotoInput = document.getElementById('fotoFileInput');
      const videoInput = document.getElementById('videoFileInput');

      if (type === 'video') {
        fotoSec.classList.add('hidden');
        videoSec.classList.remove('hidden');
        if (fotoInput) fotoInput.disabled = true;
        if (videoInput) videoInput.disabled = false;
      } else {
        fotoSec.classList.remove('hidden');
        videoSec.classList.add('hidden');
        if (fotoInput) fotoInput.disabled = false;
        if (videoInput) videoInput.disabled = true;
      }
    }

    function previewSelectedImage(input, imgId) {
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          const img = document.getElementById(imgId);
          if (img) img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    // Init toggle state on load
    document.addEventListener('DOMContentLoaded', () => {
      const sel = document.getElementById('mediaTypeSelect');
      if (sel) toggleMediaType(sel.value);
    });
  </script>

<?php else: ?>
  <!-- List View -->
  <div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
      <!-- Tabs -->
      <div class="flex items-center gap-2 bg-slate-200/60 p-1 rounded-xl text-xs font-bold">
        <a href="galeri.php" class="px-4 py-2 rounded-lg <?= $filterType === 'all' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">Semua (<?= count($list) ?>)</a>
        <a href="galeri.php?type=foto" class="px-4 py-2 rounded-lg <?= $filterType === 'foto' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">📷 Foto</a>
        <a href="galeri.php?type=video" class="px-4 py-2 rounded-lg <?= $filterType === 'video' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">🎬 Video</a>
      </div>

      <!-- Add Button -->
      <a href="galeri.php?action=create" class="px-5 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2">
        <span>+</span> Upload Galeri Baru
      </a>
    </div>

    <!-- Gallery Grid -->
    <div class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
      <?php if (empty($list)): ?>
        <div class="col-span-full bg-white rounded-2xl p-12 text-center text-slate-400 border border-slate-200/80">
          Belum ada dokumentasi galeri. Klik <b>"Upload Galeri Baru"</b> untuk menambahkan foto atau video kegiatan.
        </div>
      <?php else: ?>
        <?php foreach ($list as $item): ?>
          <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col group hover:shadow-md transition">
            <div class="relative h-44 bg-slate-100 overflow-hidden">
              <img src="../<?= !empty($item['thumbnail']) ? htmlspecialchars($item['thumbnail']) : (!empty($item['media_url']) && !str_starts_with($item['media_url'], 'http') ? htmlspecialchars($item['media_url']) : 'assets/page-01.jpg') ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="">
              <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase <?= $item['type'] === 'video' ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white' ?>">
                <?= $item['type'] === 'video' ? '▶ Video' : '📷 Foto' ?>
              </span>
              <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-md bg-navy/80 backdrop-blur-sm text-white text-[10px] font-semibold">
                <?= htmlspecialchars($item['category']) ?>
              </span>
            </div>

            <div class="p-4 flex-1 flex flex-col justify-between">
              <div>
                <b class="text-navy text-xs sm:text-sm block line-clamp-2 leading-snug"><?= htmlspecialchars($item['title']) ?></b>
                <?php if (!empty($item['description'])): ?>
                  <p class="text-[11px] text-slate-500 mt-1 line-clamp-2"><?= htmlspecialchars($item['description']) ?></p>
                <?php endif; ?>
              </div>

              <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span><?= formatDateIndo($item['date_taken']) ?></span>
                <div class="flex items-center gap-2">
                  <a href="galeri.php?action=edit&id=<?= $item['id'] ?>" class="text-slate-500 hover:text-bluebrand font-bold" title="Edit">✎ Edit</a>
                  <span>&bull;</span>
                  <a href="galeri.php?action=delete&id=<?= $item['id'] ?>&token=<?= csrfToken() ?>" onclick="return confirm('Hapus item galeri ini?');" class="text-rose-500 hover:text-rose-700 font-bold" title="Hapus">Hapus</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
