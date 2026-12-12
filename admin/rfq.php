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
        $stmtDel = $pdo->prepare("DELETE FROM permohonan_rfq WHERE id = ?");
        $stmtDel->execute([$id]);
        setFlashMessage('success', 'Permohonan berhasil dihapus.');
    } else {
        setFlashMessage('error', 'Token keamanan tidak valid.');
    }
    header('Location: ' . getAdminUrl('rfq.php'));
    exit;
}

// Handle Status & Admin Notes Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $rfq_id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'Baru';
        $admin_notes = trim($_POST['admin_notes'] ?? '');

        if ($rfq_id > 0) {
            $stmt = $pdo->prepare("UPDATE permohonan_rfq SET status = ?, admin_notes = ? WHERE id = ?");
            $stmt->execute([$status, $admin_notes, $rfq_id]);
            setFlashMessage('success', 'Status permohonan berhasil diperbarui.');
            header('Location: ' . getAdminUrl('rfq.php'));
            exit;
        }
    }
}

// Fetch list with filter
$filterStatus = $_GET['status'] ?? 'all';
$search = trim($_GET['q'] ?? '');

$query = "SELECT * FROM permohonan_rfq WHERE 1=1";
$params = [];

if ($filterStatus !== 'all' && in_array($filterStatus, ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'])) {
    $query .= " AND status = ?";
    $params[] = $filterStatus;
}

if (!empty($search)) {
    $query .= " AND (company_name LIKE ? OR pic_name LIKE ? OR ticket_no LIKE ? OR service_type LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$list = $stmt->fetchAll();

// Count badges
$cntAll = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq")->fetchColumn();
$cntBaru = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq WHERE status = 'Baru'")->fetchColumn();
$cntDiproses = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq WHERE status = 'Diproses'")->fetchColumn();
$cntSelesai = $pdo->query("SELECT COUNT(*) FROM permohonan_rfq WHERE status = 'Selesai'")->fetchColumn();

$pageTitle = 'Permohonan Riksa Uji (RFQ)';
$pageHeading = 'Permohonan Riksa Uji & Penawaran K3';
$pageSubtitle = 'Kelola permohonan jadwal inspeksi dan permintaan penawaran harga dari calon klien';
require_once __DIR__ . '/layout/header.php';
?>

<div class="space-y-6">
  <!-- Top Navigation & Stats -->
  <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
    <!-- Status Filter Tabs -->
    <div class="flex flex-wrap items-center gap-1.5 bg-slate-200/60 p-1 rounded-xl text-xs font-bold">
      <a href="rfq.php" class="px-3.5 py-2 rounded-lg transition <?= $filterStatus === 'all' ? 'bg-white text-navy shadow-sm' : 'text-slate-600 hover:text-navy' ?>">
        Semua (<?= $cntAll ?>)
      </a>
      <a href="rfq.php?status=Baru" class="px-3.5 py-2 rounded-lg transition <?= $filterStatus === 'Baru' ? 'bg-white text-bluebrand shadow-sm' : 'text-slate-600 hover:text-navy' ?>">
        Baru (<?= $cntBaru ?>)
      </a>
      <a href="rfq.php?status=Diproses" class="px-3.5 py-2 rounded-lg transition <?= $filterStatus === 'Diproses' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-600 hover:text-navy' ?>">
        Diproses (<?= $cntDiproses ?>)
      </a>
      <a href="rfq.php?status=Selesai" class="px-3.5 py-2 rounded-lg transition <?= $filterStatus === 'Selesai' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-600 hover:text-navy' ?>">
        Selesai (<?= $cntSelesai ?>)
      </a>
    </div>

    <!-- Search Form -->
    <form action="rfq.php" method="GET" class="relative max-w-xs flex-1">
      <?php if ($filterStatus !== 'all'): ?>
        <input type="hidden" name="status" value="<?= htmlspecialchars($filterStatus) ?>">
      <?php endif; ?>
      <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Cari tiket, PT, atau PIC..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand">
      <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">🔍</span>
    </form>
  </div>

  <!-- Table View -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
            <th class="py-3.5 px-4">No. Tiket / Tanggal</th>
            <th class="py-3.5 px-4">Perusahaan / Lokasi</th>
            <th class="py-3.5 px-4">PIC & Kontak</th>
            <th class="py-3.5 px-4">Layanan K3 & Alat</th>
            <th class="py-3.5 px-4">Jadwal Uji</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          <?php if (empty($list)): ?>
            <tr>
              <td colspan="7" class="py-12 text-center text-slate-400">
                Belum ada permohonan riksa uji yang masuk.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($list as $item): 
              $cleanPhone = preg_replace('/[^0-9]/', '', $item['phone']);
              if (str_starts_with($cleanPhone, '0')) {
                $cleanPhone = '62' . substr($cleanPhone, 1);
              }
              $waMessage = "Halo Bapak/Ibu " . rawurlencode($item['pic_name']) . " dari " . rawurlencode($item['company_name']) . ", terima kasih telah mengajukan permohonan riksa uji K3 (" . $item['ticket_no'] . ") di PT. Andrian Jaya Abadi. Kami siap menindaklanjuti penawaran harga & jadwal untuk layanan: " . rawurlencode($item['service_type']) . ".";
            ?>
              <tr class="hover:bg-slate-50/70 transition">
                <td class="py-3.5 px-4">
                  <span class="font-mono font-extrabold text-navy text-[11px] block"><?= htmlspecialchars($item['ticket_no']) ?></span>
                  <span class="text-[10px] text-slate-400"><?= formatDateIndo($item['created_at']) ?></span>
                </td>

                <td class="py-3.5 px-4">
                  <b class="text-navy block leading-snug"><?= htmlspecialchars($item['company_name']) ?></b>
                  <span class="text-[11px] text-slate-500 flex items-center gap-1 mt-0.5">
                    <span>📍</span> <?= htmlspecialchars($item['location'] ?: 'Cilegon, Banten') ?>
                  </span>
                </td>

                <td class="py-3.5 px-4">
                  <div class="font-semibold text-slate-800"><?= htmlspecialchars($item['pic_name']) ?></div>
                  <div class="flex items-center gap-2 mt-0.5">
                    <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMessage ?>" target="_blank" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                      <span>💬</span> <?= htmlspecialchars($item['phone']) ?>
                    </a>
                  </div>
                </td>

                <td class="py-3.5 px-4 max-w-xs">
                  <span class="inline-block px-2 py-0.5 rounded-full bg-blue-50 text-bluebrand font-bold text-[10px] mb-1">
                    <?= htmlspecialchars($item['service_type']) ?>
                  </span>
                  <?php if (!empty($item['equipment_count'])): ?>
                    <div class="text-[11px] text-slate-600 line-clamp-1">Alat: <?= htmlspecialchars($item['equipment_count']) ?></div>
                  <?php endif; ?>
                </td>

                <td class="py-3.5 px-4 text-slate-600 font-medium">
                  <?= !empty($item['preferred_date']) ? formatDateIndo($item['preferred_date']) : 'Fleksibel' ?>
                </td>

                <td class="py-3.5 px-4">
                  <?php if ($item['status'] === 'Baru'): ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span> Baru
                    </span>
                  <?php elseif ($item['status'] === 'Diproses'): ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Diproses
                    </span>
                  <?php elseif ($item['status'] === 'Selesai'): ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai
                    </span>
                  <?php else: ?>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600">
                      Dibatalkan
                    </span>
                  <?php endif; ?>
                </td>

                <td class="py-3.5 px-4 text-right">
                  <div class="flex items-center justify-end gap-1.5">
                    <button type="button" onclick="showRfqDetail(<?= htmlspecialchars(json_encode($item)) ?>)" class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-bold transition" title="Lihat Detail & Perbarui Status">
                      Detail
                    </button>
                    <a href="https://wa.me/<?= $cleanPhone ?>?text=<?= $waMessage ?>" target="_blank" class="p-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg text-xs transition" title="Chat WhatsApp">
                      💬
                    </a>
                    <a href="rfq.php?action=delete&id=<?= $item['id'] ?>&token=<?= csrfToken() ?>" onclick="return confirm('Hapus permohonan ini?');" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus">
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

<!-- Modal Detail & Update RFQ -->
<div id="rfqModal" class="modal fixed inset-0 z-50 bg-slate-900/60 items-center justify-center p-4">
  <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative max-h-[90vh] overflow-y-auto">
    <button onclick="closeModal('rfqModal')" class="absolute top-5 right-5 text-slate-400 hover:text-navy text-2xl font-bold">×</button>

    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
      <span class="w-10 h-10 rounded-xl bg-orange-100 text-orangebrand flex items-center justify-center font-extrabold text-sm">RFQ</span>
      <div>
        <h3 class="font-extrabold text-navy text-base" id="modalCompany">Nama Perusahaan</h3>
        <p class="text-xs text-slate-400 font-mono" id="modalTicket">Tiket: -</p>
      </div>
    </div>

    <!-- Detail Box -->
    <div class="bg-slate-50 rounded-2xl p-4 space-y-3 text-xs mb-6 border border-slate-100">
      <div class="grid grid-cols-2 gap-2">
        <div>
          <span class="text-slate-400 block">Nama PIC:</span>
          <b class="text-navy" id="modalPic">-</b>
        </div>
        <div>
          <span class="text-slate-400 block">No. Telepon / WA:</span>
          <b class="text-emerald-700" id="modalPhone">-</b>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2">
        <div>
          <span class="text-slate-400 block">Email Perusahaan:</span>
          <span class="text-slate-700 font-mono" id="modalEmail">-</span>
        </div>
        <div>
          <span class="text-slate-400 block">Lokasi Pabrik:</span>
          <span class="text-slate-700" id="modalLocation">-</span>
        </div>
      </div>

      <div class="border-t border-slate-200/60 pt-2">
        <span class="text-slate-400 block">Layanan K3 yang Diminta:</span>
        <b class="text-bluebrand" id="modalService">-</b>
      </div>

      <div class="grid grid-cols-2 gap-2">
        <div>
          <span class="text-slate-400 block">Jumlah / Rincian Alat:</span>
          <span class="text-slate-700" id="modalEquipment">-</span>
        </div>
        <div>
          <span class="text-slate-400 block">Rencana Tanggal Uji:</span>
          <span class="text-slate-700" id="modalDate">-</span>
        </div>
      </div>

      <div class="border-t border-slate-200/60 pt-2">
        <span class="text-slate-400 block">Catatan Tambahan dari Klien:</span>
        <p class="text-slate-600 mt-0.5 leading-relaxed bg-white p-2.5 rounded-xl border border-slate-200" id="modalNotes">-</p>
      </div>
    </div>

    <!-- Form Update Status & Catatan Admin -->
    <form action="rfq.php" method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <input type="hidden" name="update_status" value="1">
      <input type="hidden" name="id" id="modalId" value="0">

      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Ubah Status</label>
          <select name="status" id="modalStatusSelect" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold focus:outline-none focus:ring-2 focus:ring-bluebrand">
            <option value="Baru">Baru (Belum Ditindaklanjuti)</option>
            <option value="Diproses">Diproses (Sedang Dihubungi / Buat Penawaran)</option>
            <option value="Selesai">Selesai (Penawaran / Riksa Uji Terlaksana)</option>
            <option value="Dibatalkan">Dibatalkan</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Tindak Lanjut Cepat</label>
          <a id="modalWaBtn" href="#" target="_blank" class="w-full py-2.5 px-3 bg-[#20c875] hover:bg-[#17b968] text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5">
            <span>💬</span> Balas via WhatsApp
          </a>
        </div>
      </div>

      <div>
        <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-1.5">Catatan Tindak Lanjut Tim PJK3 (Internal)</label>
        <textarea name="admin_notes" id="modalAdminNotes" rows="3" placeholder="Misal: Sudah dihubungi via WA, draft penawaran dikirim email oleh Pak Noldi..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-bluebrand"></textarea>
      </div>

      <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
        <button type="button" onclick="closeModal('rfqModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Tutup</button>
        <button type="submit" class="px-5 py-2 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs shadow transition">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
function showRfqDetail(data) {
  document.getElementById('modalId').value = data.id;
  document.getElementById('modalCompany').textContent = data.company_name;
  document.getElementById('modalTicket').textContent = 'Tiket: ' + data.ticket_no + ' (' + data.created_at + ')';
  document.getElementById('modalPic').textContent = data.pic_name;
  document.getElementById('modalPhone').textContent = data.phone;
  document.getElementById('modalEmail').textContent = data.email || '-';
  document.getElementById('modalLocation').textContent = data.location || '-';
  document.getElementById('modalService').textContent = data.service_type;
  document.getElementById('modalEquipment').textContent = data.equipment_count || '-';
  document.getElementById('modalDate').textContent = data.preferred_date || 'Fleksibel';
  document.getElementById('modalNotes').textContent = data.notes || '(Tidak ada catatan tambahan)';
  document.getElementById('modalStatusSelect').value = data.status;
  document.getElementById('modalAdminNotes').value = data.admin_notes || '';

  let clean = data.phone.replace(/[^0-9]/g, '');
  if (clean.startsWith('0')) clean = '62' + clean.substring(1);
  const msg = encodeURIComponent(`Halo Bapak/Ibu ${data.pic_name} dari ${data.company_name}, terima kasih telah mengajukan permohonan riksa uji K3 (${data.ticket_no}) di PT. Andrian Jaya Abadi. Kami siap menindaklanjuti estimasi biaya & jadwal untuk layanan: ${data.service_type}.`);
  document.getElementById('modalWaBtn').href = `https://wa.me/${clean}?text=${msg}`;

  openModal('rfqModal');
}
</script>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
