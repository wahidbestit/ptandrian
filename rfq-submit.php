<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/auth.php';

startAppSession();
$pdo = getDB();

$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || 
          (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
          (isset($_POST['ajax']) && $_POST['ajax'] === '1');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Metode permintaan tidak valid.']);
        exit;
    }
    header('Location: index.php#rfq');
    exit;
}

$company_name = trim($_POST['company_name'] ?? '');
$pic_name = trim($_POST['pic_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$location = trim($_POST['location'] ?? '');
$service_types = $_POST['service_type'] ?? [];
$equipment_count = trim($_POST['equipment_count'] ?? '');
$preferred_date = trim($_POST['preferred_date'] ?? '');
$notes = trim($_POST['notes'] ?? '');

// Format service type if array or string
if (is_array($service_types)) {
    $service_type = implode(', ', array_filter(array_map('trim', $service_types)));
} else {
    $service_type = trim($service_types);
}

// Validation
$errors = [];
if (empty($company_name)) $errors[] = 'Nama perusahaan wajib diisi.';
if (empty($pic_name)) $errors[] = 'Nama PIC wajib diisi.';
if (empty($phone)) $errors[] = 'Nomor WhatsApp / telepon wajib diisi.';
if (empty($service_type)) $errors[] = 'Pilih minimal satu bidang layanan K3.';

if (!empty($errors)) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
        exit;
    }
    setFlashMessage('error', implode(' ', $errors));
    header('Location: index.php#rfq');
    exit;
}

// Generate unique ticket number
do {
    $ticket_no = 'RFQ-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM permohonan_rfq WHERE ticket_no = ?");
    $stmtCheck->execute([$ticket_no]);
    $exists = $stmtCheck->fetchColumn() > 0;
} while ($exists);

// Insert into DB
try {
    $stmt = $pdo->prepare("
        INSERT INTO permohonan_rfq (
            ticket_no, company_name, pic_name, phone, email, location, 
            service_type, equipment_count, preferred_date, notes, status
        ) VALUES (
            ?, ?, ?, ?, ?, ?, 
            ?, ?, ?, ?, 'Baru'
        )
    ");
    $stmt->execute([
        $ticket_no,
        $company_name,
        $pic_name,
        $phone,
        $email,
        $location ?: 'Cilegon / Banten',
        $service_type,
        $equipment_count,
        !empty($preferred_date) ? $preferred_date : null,
        $notes
    ]);

    // Construct WhatsApp pre-filled message
    $adminWa = getSetting('whatsapp', '6285920109443');
    $cleanAdminWa = preg_replace('/[^0-9]/', '', $adminWa);
    if (str_starts_with($cleanAdminWa, '0')) {
        $cleanAdminWa = '62' . substr($cleanAdminWa, 1);
    }

    $waText = "Halo Tim PJK3 PT. Andrian Jaya Abadi,\n\n"
            . "Saya *{$pic_name}* dari *{$company_name}* telah mengisi Formulir Permohonan Riksa Uji K3 & Penawaran Harga di website.\n\n"
            . "📋 *Data Permohonan:*\n"
            . "• No. Tiket: *{$ticket_no}*\n"
            . "• Perusahaan: {$company_name}\n"
            . "• PIC: {$pic_name} ({$phone})\n"
            . "• Layanan K3: {$service_type}\n"
            . ($equipment_count ? "• Estimasi Unit/Alat: {$equipment_count}\n" : "")
            . ($location ? "• Lokasi Fasilitas: {$location}\n" : "")
            . ($preferred_date ? "• Rencana Tanggal: " . formatDateIndo($preferred_date) . "\n" : "")
            . ($notes ? "• Catatan: {$notes}\n" : "")
            . "\nMohon konfirmasi ketersediaan jadwal tim ahli dan penawaran biaya resminya. Terima kasih!";

    $waUrl = "https://wa.me/{$cleanAdminWa}?text=" . rawurlencode($waText);

    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'ticket_no' => $ticket_no,
            'company_name' => $company_name,
            'service_type' => $service_type,
            'wa_url' => $waUrl,
            'message' => "Permohonan riksa uji berhasil dikirim! Nomor tiket Anda: {$ticket_no}."
        ]);
        exit;
    }

    // Set flash and redirect
    setFlashMessage('success', "Permohonan riksa uji Anda berhasil didaftarkan dengan Nomor Tiket: {$ticket_no}. Tim kami akan segera menghubungi Anda.");
    header("Location: index.php?rfq_success=1&ticket={$ticket_no}&wa=" . urlencode($waUrl) . "#rfq");
    exit;

} catch (Exception $e) {
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem saat menyimpan data: ' . $e->getMessage()]);
        exit;
    }
    setFlashMessage('error', 'Gagal memproses permohonan. Silakan coba kembali.');
    header('Location: index.php#rfq');
    exit;
}
