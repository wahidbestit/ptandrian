<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/helpers.php';
requireLogin();

$pdo = getDB();
$currentUser = getLoggedInUser();
$error = '';
$activeTab = $_GET['tab'] ?? 'navbar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } else {
        $section = $_POST['section'] ?? '';

        if ($section === 'logo') {
            // Handle Reset or Upload Logo
            if (isset($_POST['reset_logo'])) {
                updateSetting('site_logo', 'assets/logo.png');
                setFlashMessage('success', 'Logo berhasil dikembalikan ke logo default PT. Andrian Jaya Abadi.');
                header('Location: ' . getAdminUrl('pengaturan.php?tab=logo'));
                exit;
            }

            try {
                if (!isset($_FILES['logo_file']) || $_FILES['logo_file']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception("Pilih berkas gambar logo terlebih dahulu untuk diunggah.");
                }

                $uploaded = handleUpload($_FILES['logo_file'], 'logo', ['png', 'jpg', 'jpeg', 'webp', 'svg'], 10);
                if ($uploaded) {
                    updateSetting('site_logo', $uploaded);
                    setFlashMessage('success', 'Logo website dan halaman login berhasil diperbarui dan diterapkan ke seluruh sistem!');
                    header('Location: ' . getAdminUrl('pengaturan.php?tab=logo'));
                    exit;
                } else {
                    throw new Exception("Gagal mengunggah berkas logo.");
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }

        } elseif ($section === 'navbar') {
            // Save Navbar Visibility & Mode
            $navTentang = isset($_POST['nav_tentang']) ? '1' : '0';
            $navLayanan = isset($_POST['nav_layanan']) ? '1' : '0';
            $navRfq = isset($_POST['nav_rfq']) ? '1' : '0';
            $navRekanan = isset($_POST['nav_rekanan']) ? '1' : '0';
            $navBerita = isset($_POST['nav_berita']) ? '1' : '0';
            $navGaleri = isset($_POST['nav_galeri']) ? '1' : '0';
            $navDokumen = isset($_POST['nav_dokumen']) ? '1' : '0';
            $navSertifikat = isset($_POST['nav_sertifikat']) ? '1' : '0';
            $navKontak = isset($_POST['nav_kontak']) ? '1' : '0';

            $navBtnRfq = isset($_POST['nav_btn_rfq']) ? '1' : '0';
            $navBtnAdmin = isset($_POST['nav_btn_admin']) ? '1' : '0';
            $navBtnWa = isset($_POST['nav_btn_wa']) ? '1' : '0';

            $navMode = in_array($_POST['nav_mode'] ?? '', ['grouped', 'flat']) ? $_POST['nav_mode'] : 'grouped';

            updateSetting('nav_tentang', $navTentang);
            updateSetting('nav_layanan', $navLayanan);
            updateSetting('nav_rfq', $navRfq);
            updateSetting('nav_rekanan', $navRekanan);
            updateSetting('nav_berita', $navBerita);
            updateSetting('nav_galeri', $navGaleri);
            updateSetting('nav_dokumen', $navDokumen);
            updateSetting('nav_sertifikat', $navSertifikat);
            updateSetting('nav_kontak', $navKontak);

            updateSetting('nav_btn_rfq', $navBtnRfq);
            updateSetting('nav_btn_admin', $navBtnAdmin);
            updateSetting('nav_btn_wa', $navBtnWa);
            updateSetting('nav_mode', $navMode);

            setFlashMessage('success', 'Pengaturan tampilan menu Navbar berhasil disimpan.');
            header('Location: ' . getAdminUrl('pengaturan.php?tab=navbar'));
            exit;

        } elseif ($section === 'account') {
            // Update admin account
            $name = trim($_POST['name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($name) || empty($username)) {
                $error = 'Nama dan username wajib diisi.';
            } else {
                try {
                    if (!empty($newPassword)) {
                        if ($newPassword !== $confirmPassword) {
                            throw new Exception("Konfirmasi kata sandi baru tidak cocok.");
                        }
                        if (strlen($newPassword) < 6) {
                            throw new Exception("Kata sandi baru minimal 6 karakter.");
                        }
                        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE users SET name = ?, username = ?, email = ?, password = ? WHERE id = ?");
                        $stmt->execute([$name, $username, $email, $hashed, $currentUser['id']]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE users SET name = ?, username = ?, email = ? WHERE id = ?");
                        $stmt->execute([$name, $username, $email, $currentUser['id']]);
                    }

                    $_SESSION['admin_user']['name'] = $name;
                    $_SESSION['admin_user']['username'] = $username;
                    $_SESSION['admin_user']['email'] = $email;

                    setFlashMessage('success', 'Informasi akun admin berhasil diperbarui.');
                    header('Location: ' . getAdminUrl('pengaturan.php?tab=account'));
                    exit;
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        } elseif ($section === 'company') {
            // Update company settings
            $phone = trim($_POST['phone'] ?? '');
            $whatsapp = trim($_POST['whatsapp'] ?? '');
            $compEmail = trim($_POST['email'] ?? '');
            $addressCentral = trim($_POST['address_central'] ?? '');
            $addressBranch = trim($_POST['address_branch'] ?? '');
            $mapsLink = trim($_POST['maps_link'] ?? '');

            updateSetting('phone', $phone);
            updateSetting('whatsapp', $whatsapp);
            updateSetting('email', $compEmail);
            updateSetting('address_central', $addressCentral);
            updateSetting('address_branch', $addressBranch);
            updateSetting('maps_link', $mapsLink);

            setFlashMessage('success', 'Data kontak perusahaan berhasil disimpan.');
            header('Location: ' . getAdminUrl('pengaturan.php?tab=company'));
            exit;
        } elseif ($section === 'text_layout') {
            $alignTentang = in_array($_POST['align_tentang'] ?? '', ['left', 'justify', 'right', 'center']) ? $_POST['align_tentang'] : 'left';
            $alignBerita = in_array($_POST['align_berita'] ?? '', ['left', 'justify', 'right', 'center']) ? $_POST['align_berita'] : 'left';
            $alignBeritaDetail = in_array($_POST['align_berita_detail'] ?? '', ['left', 'justify', 'right', 'center']) ? $_POST['align_berita_detail'] : 'justify';

            updateSetting('align_tentang', $alignTentang);
            updateSetting('align_berita', $alignBerita);
            updateSetting('align_berita_detail', $alignBeritaDetail);

            setFlashMessage('success', 'Pengaturan tata letak dan perataan teks berhasil disimpan.');
            header('Location: ' . getAdminUrl('pengaturan.php?tab=text'));
            exit;
        } elseif ($section === 'pdf') {
            if (isset($_POST['reset_pdf'])) {
                updateSetting('company_profile_pdf', 'company-profile-pt-andrian-jaya-abadi.pdf');
                setFlashMessage('success', 'File Company Profile berhasil dikembalikan ke dokumen bawaan resmi.');
                header('Location: ' . getAdminUrl('pengaturan.php?tab=pdf'));
                exit;
            }

            try {
                if (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
                    throw new Exception("Pilih berkas dokumen PDF Company Profile terlebih dahulu untuk diunggah.");
                }

                $uploaded = handleUpload($_FILES['pdf_file'], 'docs', ['pdf'], 50);
                if ($uploaded) {
                    updateSetting('company_profile_pdf', $uploaded);
                    setFlashMessage('success', 'File PDF Company Profile berhasil diperbarui dan diterapkan ke seluruh tombol unduh di website!');
                    header('Location: ' . getAdminUrl('pengaturan.php?tab=pdf'));
                    exit;
                } else {
                    throw new Exception("Gagal mengunggah berkas PDF.");
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        } elseif ($section === 'team_structure') {
            if (isset($_POST['reset_team'])) {
                updateSetting('team_structure', '');
                setFlashMessage('success', 'Struktur Organisasi & Tenaga Ahli berhasil dikembalikan ke susunan data bawaan resmi.');
                header('Location: ' . getAdminUrl('pengaturan.php?tab=tim'));
                exit;
            }

            $directorName = trim($_POST['director_name'] ?? '');
            $directorTitle = trim($_POST['director_title'] ?? 'Direktur');
            $directorSubtitle = trim($_POST['director_subtitle'] ?? '');

            $hrdName = trim($_POST['hrd_name'] ?? '');
            $hrdTitle = trim($_POST['hrd_title'] ?? 'Manager HRD');
            $hrdSubtitle = trim($_POST['hrd_subtitle'] ?? '');

            $expertNames = $_POST['expert_name'] ?? [];
            $expertRoles = $_POST['expert_role'] ?? [];

            $experts = [];
            for ($i = 0; $i < count($expertNames); $i++) {
                $eName = trim($expertNames[$i] ?? '');
                $eRole = trim($expertRoles[$i] ?? '');
                if (!empty($eName) && !empty($eRole)) {
                    $experts[] = [
                        'name' => $eName,
                        'role' => $eRole
                    ];
                }
            }

            $teamData = [
                'director' => [
                    'name' => !empty($directorName) ? $directorName : 'Noldi Andrian, S.Kom',
                    'title' => !empty($directorTitle) ? $directorTitle : 'Direktur',
                    'subtitle' => $directorSubtitle
                ],
                'hrd' => [
                    'name' => !empty($hrdName) ? $hrdName : 'Dina Septia Rizki, SE',
                    'title' => !empty($hrdTitle) ? $hrdTitle : 'Manager HRD',
                    'subtitle' => $hrdSubtitle
                ],
                'experts' => $experts
            ];

            updateSetting('team_structure', json_encode($teamData, JSON_UNESCAPED_UNICODE));
            setFlashMessage('success', 'Struktur Organisasi & Daftar Tenaga Ahli K3 berhasil diperbarui dan diterapkan ke website!');
            header('Location: ' . getAdminUrl('pengaturan.php?tab=tim'));
            exit;
        }
    }
}

// Fetch current user fresh
$stmtU = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmtU->execute([$currentUser['id']]);
$userFresh = $stmtU->fetch();

// Fetch company settings
$phone = getSetting('phone', '+62 859-2010-9443');
$whatsapp = getSetting('whatsapp', '6285920109443');
$compEmail = getSetting('email', 'pt.andrianjayaabadi@gmail.com');
$addressCentral = getSetting('address_central', 'Link Bebulak Timur RT. 01 RW. 11, Kebon Dalem, Purwakarta, Cilegon, Banten');
$addressBranch = getSetting('address_branch', 'Perumahan Chrysant Resinden Blok A14 No. 6 & No. 28, RT. 002 RW. 007, Sukmajaya, Jombang, Cilegon, Banten');
$mapsLink = getSetting('maps_link', 'https://www.google.com/maps/search/?api=1&query=Link+Bebulak+Timur+Kebon+Dalem+Purwakarta+Cilegon+Banten');

// Fetch current logo
$currentLogo = getSiteLogoUrl('../');
$isDefaultLogo = (getSetting('site_logo', 'assets/logo.png') === 'assets/logo.png');

// Fetch navbar settings
$navTentang = getSetting('nav_tentang', '1') === '1';
$navLayanan = getSetting('nav_layanan', '1') === '1';
$navRfq = getSetting('nav_rfq', '1') === '1';
$navRekanan = getSetting('nav_rekanan', '1') === '1';
$navBerita = getSetting('nav_berita', '1') === '1';
$navGaleri = getSetting('nav_galeri', '1') === '1';
$navDokumen = getSetting('nav_dokumen', '1') === '1';
$navSertifikat = getSetting('nav_sertifikat', '1') === '1';
$navKontak = getSetting('nav_kontak', '1') === '1';

$navBtnRfq = getSetting('nav_btn_rfq', '1') === '1';
$navBtnAdmin = getSetting('nav_btn_admin', '1') === '1';
$navBtnWa = getSetting('nav_btn_wa', '1') === '1';
$navMode = getSetting('nav_mode', 'grouped');

// Fetch text alignment settings
$alignTentang = getSetting('align_tentang', 'left');
$alignBerita = getSetting('align_berita', 'left');
$alignBeritaDetail = getSetting('align_berita_detail', 'justify');

// Fetch Company Profile PDF info
$currentPdf = getCompanyProfilePdf();
$currentPdfPath = __DIR__ . '/../' . ltrim($currentPdf, '/');
$pdfExists = file_exists($currentPdfPath);
$pdfSizeMB = $pdfExists ? round(filesize($currentPdfPath) / (1024 * 1024), 2) . ' MB' : '-';
$pdfModTime = $pdfExists ? date('d M Y H:i', filemtime($currentPdfPath)) : '-';
$isDefaultPdf = ($currentPdf === 'company-profile-pt-andrian-jaya-abadi.pdf');

// Fetch Team & Organizational Structure
$teamStructure = getTeamStructure();
$isDefaultTeam = empty(getSetting('team_structure', ''));

$pageTitle = 'Pengaturan Logo, PDF Profil, Navbar & Sistem';
$pageHeading = 'Pengaturan Sistem';
$pageSubtitle = 'Kelola logo website, file PDF company profile, navigasi menu, dan informasi perusahaan';
require_once __DIR__ . '/layout/header.php';
?>

<div class="space-y-6 max-w-5xl">
  <!-- Tabs Navigation -->
  <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3">
    <a href="pengaturan.php?tab=navbar" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'navbar' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>🧭</span> Navigasi Navbar & Menu
    </a>
    <a href="pengaturan.php?tab=logo" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'logo' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>🎨</span> Ubah Logo Website & Login
      <?php if (!$isDefaultLogo): ?>
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
      <?php endif; ?>
    </a>
    <a href="pengaturan.php?tab=pdf" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'pdf' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>📄</span> PDF Company Profile
      <?php if (!$isDefaultPdf): ?>
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
      <?php endif; ?>
    </a>
    <a href="pengaturan.php?tab=text" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'text' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>✍️</span> Tata Letak Teks
    </a>
    <a href="pengaturan.php?tab=tim" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'tim' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>👥</span> Struktur & Tenaga Ahli
    </a>
    <a href="seo.php" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 bg-white text-slate-600 hover:text-navy border border-slate-200">
      <span>🎯</span> Optimasi SEO Google
    </a>
    <a href="pengaturan.php?tab=company" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'company' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>🏢</span> Kontak Perusahaan
    </a>
    <a href="pengaturan.php?tab=account" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold transition flex items-center gap-2 <?= $activeTab === 'account' ? 'bg-navy text-white shadow-sm' : 'bg-white text-slate-600 hover:text-navy border border-slate-200' ?>">
      <span>👤</span> Akun Administrator
    </a>
  </div>

  <?php if (!empty($error)): ?>
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
      <span>⚠</span> <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- TAB: UBAH LOGO WEBSITE & HALAMAN LOGIN -->
  <?php if ($activeTab === 'logo'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-8">
      <div class="border-b border-slate-100 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold mb-2">
            <span>🎨</span> Identitas Visual Terpusat
          </span>
          <h3 class="text-xl font-extrabold text-navy">Ubah Logo Website & Halaman Login</h3>
          <p class="text-xs text-slate-500 mt-1">
            Logo yang diunggah di sini akan otomatis diterapkan pada **Header Website Publik**, **Footer**, **Favicon Tab Browser**, **Halaman Login Admin**, serta **Sidebar Panel Admin**.
          </p>
        </div>

        <?php if (!$isDefaultLogo): ?>
          <form action="pengaturan.php?tab=logo" method="POST" onsubmit="return confirm('Kembalikan logo ke logo default resmi PT. Andrian Jaya Abadi?');">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <input type="hidden" name="section" value="logo">
            <input type="hidden" name="reset_logo" value="1">
            <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition flex items-center gap-1.5">
              <span>↺</span> Reset ke Logo Default
            </button>
          </form>
        <?php endif; ?>
      </div>

      <!-- Live Mockup Previews Side by Side -->
      <div class="grid md:grid-cols-2 gap-6">
        <!-- 1. Preview Header Website -->
        <div class="rounded-2xl border border-slate-200 p-5 bg-slate-50/50 space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-navy uppercase tracking-wider">Pratinjau di Header Website Publik</span>
            <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 font-bold">Latar Terang</span>
          </div>

          <!-- Mock Header Bar -->
          <div class="bg-white rounded-xl p-3.5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl bg-white shadow-sm border border-slate-100 flex items-center justify-center overflow-hidden p-1">
                <img src="<?= htmlspecialchars($currentLogo) ?>" alt="Logo" class="logo-preview-img w-full h-full object-contain">
              </div>
              <div>
                <b class="text-xs sm:text-sm font-extrabold text-navy block leading-tight">PT. ANDRIAN JAYA ABADI</b>
                <span class="text-[10px] text-slate-400">JASA KESELAMATAN & KESEHATAN KERJA</span>
              </div>
            </div>
            <div class="hidden sm:flex items-center gap-2 text-[10px] text-slate-400 font-semibold">
              <span>Tentang</span>
              <span>•</span>
              <span>Layanan</span>
            </div>
          </div>
          <p class="text-[11px] text-slate-400">Tampilan logo di navbar atas beranda dan halaman artikel.</p>
        </div>

        <!-- 2. Preview Login Page -->
        <div class="rounded-2xl border border-slate-200 p-5 bg-slate-50/50 space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-navy uppercase tracking-wider">Pratinjau di Halaman Login Admin</span>
            <span class="text-[10px] px-2 py-0.5 rounded-full bg-navy text-blue-200 font-bold">Latar Gelap</span>
          </div>

          <!-- Mock Login Hero Card -->
          <div class="rounded-xl p-4 bg-gradient-to-r from-navy via-[#14296d] to-bluebrand text-white shadow-md flex items-center gap-3.5">
            <div class="w-14 h-14 rounded-2xl bg-white p-2 shadow-xl flex items-center justify-center shrink-0">
              <img src="<?= htmlspecialchars($currentLogo) ?>" alt="Logo" class="logo-preview-img w-full h-full object-contain">
            </div>
            <div>
              <b class="text-xs sm:text-sm font-extrabold block tracking-tight text-white">PT. ANDRIAN JAYA ABADI</b>
              <span class="text-[10px] text-blue-200 block">Portal Masuk Administrator Website & Panel PJK3</span>
            </div>
          </div>
          <p class="text-[11px] text-slate-400">Tampilan kartu logo pada halaman `admin/login.php`.</p>
        </div>
      </div>

      <!-- Upload Form -->
      <form action="pengaturan.php?tab=logo" method="POST" enctype="multipart/form-data" class="space-y-6 pt-4 border-t border-slate-100">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="logo">

        <div>
          <label class="block text-xs font-extrabold uppercase tracking-wider text-navy mb-2">
            Pilih Berkas Logo Baru (PNG / WEBP / SVG / JPG)
          </label>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <label class="flex-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 hover:bg-slate-100/70 hover:border-orangebrand cursor-pointer transition text-center group">
              <span class="text-3xl mb-1 group-hover:scale-110 transition">📤</span>
              <span class="text-xs font-bold text-navy">Klik untuk memilih berkas logo dari komputer</span>
              <span class="text-[11px] text-slate-400 mt-1">Format: PNG transparan, WEBP, SVG, atau JPG (Maks. 10MB)</span>
              <input type="file" name="logo_file" id="logoFileInput" accept=".png,.webp,.svg,.jpg,.jpeg" class="hidden" onchange="previewNewLogo(this)">
            </label>
          </div>
          <p id="fileNameNotice" class="hidden text-xs font-bold text-emerald-600 mt-2 flex items-center gap-1.5">
            <span>✅</span> <span></span>
          </p>
        </div>

        <div class="bg-blue-50/60 rounded-2xl p-4 border border-blue-100 text-xs text-blue-900 space-y-1">
          <b class="block font-bold">💡 Tips Ukuran & Tampilan Logo Terbaik:</b>
          <p>• Disarankan menggunakan format <b>PNG dengan latar belakang transparan</b> atau <b>SVG</b> agar serasi di latar terang maupun latar gelap.</p>
          <p>• Rasio disarankan berbentuk <b>persegi (1:1)</b> atau proporsional dengan dimensi minimal <b>256 x 256 piksel</b> atau <b>512 x 512 piksel</b> agar tajam di layar Retina / Smartphone.</p>
        </div>

        <div class="pt-4 flex items-center justify-between">
          <a href="../admin/login.php" target="_blank" class="text-xs font-bold text-bluebrand hover:underline flex items-center gap-1">
            <span>🔐</span> Cek Tampilan Halaman Login ↗
          </a>
          <button type="submit" class="px-7 py-3 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs sm:text-sm shadow-lg transition">
            Unggah & Terapkan Logo Baru 💾
          </button>
        </div>
      </form>
    </div>

    <script>
      function previewNewLogo(input) {
        if (input.files && input.files[0]) {
          const file = input.files[0];
          const reader = new FileReader();
          reader.onload = function(e) {
            document.querySelectorAll('.logo-preview-img').forEach(img => {
              img.src = e.target.result;
            });
            const notice = document.getElementById('fileNameNotice');
            notice.querySelector('span:last-child').textContent = 'Berkas dipilih: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB) — Pratinjau langsung di atas telah diperbarui!';
            notice.classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        }
      }
    </script>

  <!-- TAB: UBAH FILE PDF COMPANY PROFILE -->
  <?php elseif ($activeTab === 'pdf'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-8">
      <div class="border-b border-slate-100 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-bluebrand text-xs font-extrabold mb-2">
            <span>📄</span> Dokumen Profil Perusahaan Resmi
          </span>
          <h3 class="text-xl font-extrabold text-navy">Ubah Berkas PDF Company Profile</h3>
          <p class="text-xs text-slate-500 mt-1">
            Unggah berkas PDF Company Profile terbaru PT. Andrian Jaya Abadi. Berkas ini otomatis dijadikan rujukan saat pengunjung mengklik tombol <b>"Unduh Company Profile (PDF)"</b> di Beranda dan bagian Dokumen Legalitas.
          </p>
        </div>
        <a href="../<?= htmlspecialchars($currentPdf) ?>" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-navy transition self-start sm:self-auto shrink-0">
          <span>👁️</span> Buka PDF Saat Ini ↗
        </a>
      </div>

      <!-- Current PDF Info Box -->
      <div class="rounded-2xl border border-slate-200 p-6 bg-slate-50/70 space-y-4">
        <div class="flex items-center justify-between flex-wrap gap-2">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl font-black border border-rose-100 shadow-sm shrink-0">
              PDF
            </div>
            <div>
              <span class="text-xs text-slate-400 font-bold uppercase tracking-wider block">Berkas Aktif di Website:</span>
              <b class="text-sm sm:text-base text-navy font-mono break-all"><?= htmlspecialchars(basename($currentPdf)) ?></b>
            </div>
          </div>
          <div>
            <?php if ($isDefaultPdf): ?>
              <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">Dokumen Bawaan Resmi</span>
            <?php else: ?>
              <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Dokumen Kustom Terbaru
              </span>
            <?php endif; ?>
          </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2 text-xs">
          <div class="p-3 bg-white rounded-xl border border-slate-200">
            <span class="text-slate-400 block text-[11px]">Ukuran Berkas:</span>
            <b class="text-navy font-semibold"><?= $pdfSizeMB ?></b>
          </div>
          <div class="p-3 bg-white rounded-xl border border-slate-200">
            <span class="text-slate-400 block text-[11px]">Terakhir Diperbarui:</span>
            <b class="text-navy font-semibold"><?= $pdfModTime ?></b>
          </div>
          <div class="p-3 bg-white rounded-xl border border-slate-200 col-span-2 sm:col-span-1">
            <span class="text-slate-400 block text-[11px]">Lokasi Server:</span>
            <code class="text-bluebrand text-[11px] font-bold"><?= htmlspecialchars($currentPdf) ?></code>
          </div>
        </div>
      </div>

      <!-- Upload Form -->
      <form action="pengaturan.php?tab=pdf" method="POST" enctype="multipart/form-data" class="space-y-6 pt-2">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="pdf">

        <div>
          <label class="block text-xs font-extrabold uppercase tracking-wider text-navy mb-2">
            Pilih Berkas PDF Company Profile Baru
          </label>
          <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
            <label class="flex-1 flex flex-col items-center justify-center p-8 border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 hover:bg-slate-100/70 hover:border-orangebrand cursor-pointer transition text-center group">
              <span class="text-4xl mb-2 group-hover:scale-110 transition">📤</span>
              <span class="text-sm font-bold text-navy">Klik untuk memilih berkas dokumen PDF dari komputer</span>
              <span class="text-xs text-slate-400 mt-1">Format wajib: Dokumen <code>.PDF</code> (Ukuran maksimal hingga 50 MB)</span>
              <input type="file" name="pdf_file" id="pdfFileInput" accept=".pdf,application/pdf" class="hidden" onchange="previewNewPdf(this)">
            </label>
          </div>
          <div id="pdfFileNameNotice" class="hidden mt-3 p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-bluebrand text-xs font-semibold flex items-center gap-2">
            <span>📄</span>
            <span>Berkas siap diunggah</span>
          </div>
        </div>

        <div class="p-4 bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-800 flex items-start gap-3">
          <span class="text-lg">ℹ️</span>
          <div>
            <b>Catatan Penting:</b><br>
            Setelah berkas PDF baru disimpan, seluruh tautan dan tombol unduh di halaman utama (bagian <i>Tentang Perusahaan</i> dan bagian <i>Legalitas Resmi</i>) akan langsung mengarahkan pengunjung ke dokumen PDF baru ini.
          </div>
        </div>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100">
          <?php if (!$isDefaultPdf): ?>
            <button type="submit" name="reset_pdf" value="1" onclick="return confirm('Apakah Anda yakin ingin mengembalikan Company Profile ke file bawaan resmi?');" class="px-4 py-2.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition">
              Kembalikan ke PDF Bawaan 🔄
            </button>
          <?php else: ?>
            <span class="text-xs text-slate-400">File saat ini menggunakan dokumen resmi bawaan.</span>
          <?php endif; ?>

          <button type="submit" class="w-full sm:w-auto px-7 py-3 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs sm:text-sm shadow-md transition flex items-center justify-center gap-2">
            <span>Unggah & Terapkan PDF Baru 💾</span>
          </button>
        </div>
      </form>
    </div>

    <script>
      function previewNewPdf(input) {
        if (input.files && input.files[0]) {
          const file = input.files[0];
          const notice = document.getElementById('pdfFileNameNotice');
          notice.querySelector('span:last-child').textContent = 'Berkas dipilih: ' + file.name + ' (' + (file.size / (1024 * 1024)).toFixed(2) + ' MB) — Siap disimpan!';
          notice.classList.remove('hidden');
        }
      }
    </script>

  <!-- TAB: PENGATURAN NAVBAR & MENU (SOLUSI NAVBAR TERLALU RAMAI) -->
  <?php elseif ($activeTab === 'navbar'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-8">
      <div class="border-b border-slate-100 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-bluebrand text-xs font-extrabold mb-2">
            <span>✨</span> Solusi Tampilan Rapi & Fleksibel
          </span>
          <h3 class="text-xl font-extrabold text-navy">Pengaturan Visibilitas Menu Navbar</h3>
          <p class="text-xs text-slate-500 mt-1">
            Atur menu dan tombol mana saja yang ingin ditampilkan atau disembunyikan di header website publik agar tidak berdesakan.
          </p>
        </div>

        <!-- Preset Quick Actions -->
        <div class="flex items-center gap-2 shrink-0">
          <button type="button" onclick="presetMinimal()" class="px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-600">
            Sederhana
          </button>
          <button type="button" onclick="presetAll()" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-bold text-navy">
            Pilih Semua
          </button>
        </div>
      </div>

      <form action="pengaturan.php?tab=navbar" method="POST" class="space-y-8">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="navbar">

        <!-- 1. Mode Tata Letak Navbar -->
        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
          <label class="block text-xs font-extrabold uppercase tracking-wider text-navy">
            Pilih Mode Tampilan Navbar
          </label>
          <p class="text-xs text-slate-500">
            Tentukan bagaimana menu navigasi ditata di layar desktop komputer/laptop:
          </p>

          <div class="grid sm:grid-cols-2 gap-4 pt-1">
            <!-- Mode Grouped (Recommended) -->
            <label class="relative flex items-start gap-3 p-4 rounded-xl border-2 transition cursor-pointer <?= $navMode === 'grouped' ? 'border-bluebrand bg-blue-50/40' : 'border-slate-200 bg-white hover:border-slate-300' ?>">
              <input type="radio" name="nav_mode" value="grouped" <?= $navMode === 'grouped' ? 'checked' : '' ?> class="mt-1 text-bluebrand focus:ring-bluebrand">
              <div>
                <b class="text-xs sm:text-sm text-navy block font-extrabold">Mode Dikelompokkan / Dropdown Rapi (Direkomendasikan)</b>
                <span class="text-[11px] text-slate-500 leading-relaxed block mt-1">
                  Mengelompokkan 9 menu menjadi 4–5 kategori utama (Profil & Legalitas ▾, Layanan & RFQ ▾, Rekanan, Media ▾, Kontak). Sangat bersih, elegan, dan anti-penuh.
                </span>
              </div>
            </label>

            <!-- Mode Flat -->
            <label class="relative flex items-start gap-3 p-4 rounded-xl border-2 transition cursor-pointer <?= $navMode === 'flat' ? 'border-bluebrand bg-blue-50/40' : 'border-slate-200 bg-white hover:border-slate-300' ?>">
              <input type="radio" name="nav_mode" value="flat" <?= $navMode === 'flat' ? 'checked' : '' ?> class="mt-1 text-bluebrand focus:ring-bluebrand">
              <div>
                <b class="text-xs sm:text-sm text-navy block font-extrabold">Mode Tautan Sejajar (Flat Horizontal)</b>
                <span class="text-[11px] text-slate-500 leading-relaxed block mt-1">
                  Menampilkan tautan mendatar satu per satu. Hanya menu yang dicentang aktif di bawah yang akan tampil di navbar.
                </span>
              </div>
            </label>
          </div>
        </div>

        <!-- 2. Centang Menu yang Ditampilkan -->
        <div class="space-y-4">
          <div class="flex items-center justify-between">
            <div>
              <h4 class="text-sm font-extrabold text-navy">Pilih Menu yang Ingin Ditampilkan</h4>
              <p class="text-xs text-slate-500">Hilangkan tanda centang pada menu yang ingin disembunyikan dari navbar publik.</p>
            </div>
          </div>

          <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-3.5" id="menuCheckboxes">
            <!-- 1. Tentang -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_tentang" value="1" <?= $navTentang ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Tentang Perusahaan</b>
                <span class="text-[10px] text-slate-400">Tautan `#tentang`</span>
              </div>
            </label>

            <!-- 2. Layanan / Kompetensi -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_layanan" value="1" <?= $navLayanan ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Kompetensi Layanan</b>
                <span class="text-[10px] text-slate-400">Tautan `#layanan`</span>
              </div>
            </label>

            <!-- 3. Permohonan RFQ -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_rfq" value="1" <?= $navRfq ? 'checked' : '' ?> class="mt-0.5 rounded text-orangebrand focus:ring-orangebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Permohonan RFQ ⚡</b>
                <span class="text-[10px] text-slate-400">Tautan `#rfq`</span>
              </div>
            </label>

            <!-- 4. Rekanan -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_rekanan" value="1" <?= $navRekanan ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Perusahaan Rekanan</b>
                <span class="text-[10px] text-slate-400">Tautan `#rekanan` (39 Mitra)</span>
              </div>
            </label>

            <!-- 5. Berita -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_berita" value="1" <?= $navBerita ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Berita & Edukasi K3</b>
                <span class="text-[10px] text-slate-400">Tautan `#berita`</span>
              </div>
            </label>

            <!-- 6. Galeri -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_galeri" value="1" <?= $navGaleri ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Galeri Foto & Video</b>
                <span class="text-[10px] text-slate-400">Tautan `#galeri`</span>
              </div>
            </label>

            <!-- 7. Dokumen Scan -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_dokumen" value="1" <?= $navDokumen ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Dokumen Scan Legalitas</b>
                <span class="text-[10px] text-slate-400">Tautan `#dokumen`</span>
              </div>
            </label>

            <!-- 8. Sertifikat -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_sertifikat" value="1" <?= $navSertifikat ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Sertifikat Ahli K3</b>
                <span class="text-[10px] text-slate-400">Tautan `#sertifikat`</span>
              </div>
            </label>

            <!-- 9. Kontak -->
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_kontak" value="1" <?= $navKontak ? 'checked' : '' ?> class="mt-0.5 rounded text-bluebrand focus:ring-bluebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Kontak Kantor</b>
                <span class="text-[10px] text-slate-400">Tautan `#kontak`</span>
              </div>
            </label>
          </div>
        </div>

        <!-- 3. Tombol Aksi di Sisi Kanan Header -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
          <div>
            <h4 class="text-sm font-extrabold text-navy">Tombol Aksi Cepat (Header Sebelah Kanan)</h4>
            <p class="text-xs text-slate-500">Pilih tombol aksi yang ingin dimunculkan di samping navigasi:</p>
          </div>

          <div class="grid sm:grid-cols-3 gap-3.5">
            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_btn_rfq" value="1" <?= $navBtnRfq ? 'checked' : '' ?> class="mt-0.5 rounded text-orangebrand focus:ring-orangebrand w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Tombol "Minta Penawaran"</b>
                <span class="text-[10px] text-slate-400">Shortcut tombol oranye ke form RFQ</span>
              </div>
            </label>

            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_btn_admin" value="1" <?= $navBtnAdmin ? 'checked' : '' ?> class="mt-0.5 rounded text-navy focus:ring-navy w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Tombol "Admin Panel"</b>
                <span class="text-[10px] text-slate-400">Tautan masuk ke dashboard CMS</span>
              </div>
            </label>

            <label class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 cursor-pointer transition">
              <input type="checkbox" name="nav_btn_wa" value="1" <?= $navBtnWa ? 'checked' : '' ?> class="mt-0.5 rounded text-emerald-600 focus:ring-emerald-500 w-4 h-4">
              <div>
                <b class="text-xs text-navy block font-bold">Tombol "WhatsApp"</b>
                <span class="text-[10px] text-slate-400">Tautan langsung ke WhatsApp resmi</span>
              </div>
            </label>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
          <a href="../index.php" target="_blank" class="text-xs font-bold text-bluebrand hover:underline flex items-center gap-1">
            <span>👁️</span> Pratinjau Website Publik ↗
          </a>
          <button type="submit" class="px-7 py-3 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs sm:text-sm shadow-lg transition">
            Simpan Pengaturan Navbar 💾
          </button>
        </div>
      </form>
    </div>

    <script>
      function presetAll() {
        document.querySelectorAll('#menuCheckboxes input[type="checkbox"]').forEach(cb => cb.checked = true);
        document.querySelector('input[name="nav_btn_rfq"]').checked = true;
        document.querySelector('input[name="nav_btn_admin"]').checked = true;
        document.querySelector('input[name="nav_btn_wa"]').checked = true;
      }

      function presetMinimal() {
        // Only keep core essential links: Tentang, Layanan, Rekanan, Kontak
        document.querySelectorAll('#menuCheckboxes input[type="checkbox"]').forEach(cb => cb.checked = false);
        document.querySelector('input[name="nav_tentang"]').checked = true;
        document.querySelector('input[name="nav_layanan"]').checked = true;
        document.querySelector('input[name="nav_rekanan"]').checked = true;
        document.querySelector('input[name="nav_kontak"]').checked = true;
        document.querySelector('input[name="nav_btn_rfq"]').checked = true;
        document.querySelector('input[name="nav_btn_admin"]').checked = true;
      }
    </script>

  <!-- TAB: KONTAK PERUSAHAAN -->
  <?php elseif ($activeTab === 'company'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-6">
      <div class="pb-4 border-b border-slate-100">
        <h3 class="text-xl font-extrabold text-navy">Informasi Kontak Perusahaan</h3>
        <p class="text-xs text-slate-400">Pengaturan nomor kontak, alamat kantor pusat/cabang, dan nomor WhatsApp resmi</p>
      </div>

      <form action="pengaturan.php?tab=company" method="POST" class="space-y-5">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="company">

        <div class="grid sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Telepon Resmi</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
          </div>
          <div>
            <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nomor WhatsApp (Format: 628xxx)</label>
            <input type="text" name="whatsapp" value="<?= htmlspecialchars($whatsapp) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Email Perusahaan</label>
          <input type="email" name="email" value="<?= htmlspecialchars($compEmail) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Alamat Kantor Pusat (Cilegon)</label>
          <textarea name="address_central" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition"><?= htmlspecialchars($addressCentral) ?></textarea>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Alamat Kantor Cabang</label>
          <textarea name="address_branch" rows="2" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition"><?= htmlspecialchars($addressBranch) ?></textarea>
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Tautan Google Maps</label>
          <input type="text" name="maps_link" value="<?= htmlspecialchars($mapsLink) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div class="pt-4 flex justify-end">
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-bold text-xs shadow transition">
            Simpan Kontak Perusahaan 💾
          </button>
        </div>
      </form>
    </div>

  <!-- TAB: TATA LETAK & PERATAAN TEKS -->
  <?php elseif ($activeTab === 'text'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-8">
      <div class="border-b border-slate-100 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-extrabold mb-2">
            <span>✍️</span> Tipografi & Perataan Teks
          </span>
          <h3 class="text-xl font-extrabold text-navy">Pengaturan Tata Letak Tulisan</h3>
          <p class="text-xs text-slate-500 mt-1">Atur perataan tulisan (rata kiri, rata kanan-kiri / justify, atau rata kanan) untuk bagian Tentang Perusahaan dan Berita.</p>
        </div>
        <a href="../index.php#tentang" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-navy hover:bg-slate-50 transition self-start sm:self-auto">
          <span>👁️</span> Lihat Website Asli ↗
        </a>
      </div>

      <form action="pengaturan.php?tab=text" method="POST" class="space-y-8">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="text_layout">

        <!-- 1. TENTANG PERUSAHAAN -->
        <div class="p-6 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-4">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
              <h4 class="text-sm font-extrabold text-navy flex items-center gap-2">
                <span>🏢</span> Perataan Teks Bagian "Tentang Perusahaan"
              </h4>
              <p class="text-xs text-slate-500 mt-0.5">Berlaku untuk paragraf penjelasan profil perusahaan di section <code>#tentang</code> pada halaman Beranda.</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-600">
              Pilihan Saat Ini: <b class="text-navy uppercase"><?= htmlspecialchars($alignTentang) ?></b>
            </span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignTentang === 'left' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_tentang" value="left" class="sr-only" <?= $alignTentang === 'left' ? 'checked' : '' ?> onchange="updatePreview('tentang', 'text-left')">
              <span class="text-lg mb-1">⏮️</span>
              <span class="text-xs font-bold text-navy">Rata Kiri</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Left Align</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignTentang === 'justify' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_tentang" value="justify" class="sr-only" <?= $alignTentang === 'justify' ? 'checked' : '' ?> onchange="updatePreview('tentang', 'text-justify')">
              <span class="text-lg mb-1">↔️</span>
              <span class="text-xs font-bold text-navy">Rata Kanan Kiri</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Justify (Rata Penuh)</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignTentang === 'right' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_tentang" value="right" class="sr-only" <?= $alignTentang === 'right' ? 'checked' : '' ?> onchange="updatePreview('tentang', 'text-right')">
              <span class="text-lg mb-1">⏭️</span>
              <span class="text-xs font-bold text-navy">Rata Kanan</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Right Align</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignTentang === 'center' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_tentang" value="center" class="sr-only" <?= $alignTentang === 'center' ? 'checked' : '' ?> onchange="updatePreview('tentang', 'text-center')">
              <span class="text-lg mb-1">⏸️</span>
              <span class="text-xs font-bold text-navy">Rata Tengah</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Center Align</span>
            </label>
          </div>

          <!-- Live Preview Box Tentang -->
          <div class="mt-3 p-4 bg-white rounded-xl border border-dashed border-slate-300">
            <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
              <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Live Preview Teks Tentang Perusahaan:</span>
              <span id="label-preview-tentang" class="text-[11px] font-bold text-bluebrand"><?= $alignTentang ?></span>
            </div>
            <p id="preview-tentang" class="text-xs sm:text-sm text-slate-600 leading-relaxed <?= getTextAlignClass('align_tentang', 'left') ?>">
              PT. Andrian Jaya Abadi merupakan perusahaan yang bergerak di bidang Perusahaan Jasa Keselamatan dan Kesehatan Kerja (PJK3) yang didirikan pada 25 Februari 2021 di Cilegon, Banten. Perusahaan hadir sebagai mitra strategis bagi berbagai sektor industri manufaktur, petrokimia, kelistrikan, dan maritim dengan komitmen memberikan layanan berkualitas tinggi yang berorientasi pada keselamatan kerja.
            </p>
          </div>
        </div>

        <!-- 2. RINGKASAN BERITA (KARTU BERANDA & BERITA.PHP) -->
        <div class="p-6 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-4">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
              <h4 class="text-sm font-extrabold text-navy flex items-center gap-2">
                <span>📰</span> Perataan Teks Ringkasan Berita (Kartu Beranda & Arsip)
              </h4>
              <p class="text-xs text-slate-500 mt-0.5">Berlaku untuk cuplikan atau deskripsi singkat pada kartu artikel berita di halaman Beranda dan <code>berita.php</code>.</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-600">
              Pilihan Saat Ini: <b class="text-navy uppercase"><?= htmlspecialchars($alignBerita) ?></b>
            </span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBerita === 'left' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita" value="left" class="sr-only" <?= $alignBerita === 'left' ? 'checked' : '' ?> onchange="updatePreview('berita', 'text-left')">
              <span class="text-lg mb-1">⏮️</span>
              <span class="text-xs font-bold text-navy">Rata Kiri</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Left Align</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBerita === 'justify' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita" value="justify" class="sr-only" <?= $alignBerita === 'justify' ? 'checked' : '' ?> onchange="updatePreview('berita', 'text-justify')">
              <span class="text-lg mb-1">↔️</span>
              <span class="text-xs font-bold text-navy">Rata Kanan Kiri</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Justify (Rata Penuh)</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBerita === 'right' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita" value="right" class="sr-only" <?= $alignBerita === 'right' ? 'checked' : '' ?> onchange="updatePreview('berita', 'text-right')">
              <span class="text-lg mb-1">⏭️</span>
              <span class="text-xs font-bold text-navy">Rata Kanan</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Right Align</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBerita === 'center' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita" value="center" class="sr-only" <?= $alignBerita === 'center' ? 'checked' : '' ?> onchange="updatePreview('berita', 'text-center')">
              <span class="text-lg mb-1">⏸️</span>
              <span class="text-xs font-bold text-navy">Rata Tengah</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Center Align</span>
            </label>
          </div>

          <!-- Live Preview Box Berita Ringkasan -->
          <div class="mt-3 p-4 bg-white rounded-xl border border-dashed border-slate-300 max-w-lg">
            <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
              <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Live Preview Kartu Berita:</span>
              <span id="label-preview-berita" class="text-[11px] font-bold text-bluebrand"><?= $alignBerita ?></span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
              <span class="text-[10px] font-extrabold text-bluebrand bg-white px-2 py-0.5 rounded-md border border-slate-100">Riksa Uji</span>
              <b class="block text-xs font-bold text-navy mt-1.5">Inspeksi Rutin Pesawat Angkat & Angkut di Kawasan Industri Cilegon</b>
              <p id="preview-berita" class="mt-2 text-xs text-slate-600 leading-relaxed <?= getTextAlignClass('align_berita', 'left') ?>">
                Tim penguji ahli K3 PT. Andrian Jaya Abadi melaksanakan riksa uji menyeluruh pada unit crane dan forklift guna memastikan kelayakan operasi serta keselamatan kerja para pekerja sesuai Permenaker Nomor 8 Tahun 2020.
              </p>
            </div>
          </div>
        </div>

        <!-- 3. ISI LENGKAP ARTIKEL BERITA (BERITA-DETAIL.PHP) -->
        <div class="p-6 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-4">
          <div class="flex items-center justify-between flex-wrap gap-2">
            <div>
              <h4 class="text-sm font-extrabold text-navy flex items-center gap-2">
                <span>📖</span> Perataan Teks Isi Lengkap Artikel (Halaman Berita Detail)
              </h4>
              <p class="text-xs text-slate-500 mt-0.5">Berlaku untuk seluruh paragraf bacaan artikel berita pada halaman pembaca <code>berita-detail.php</code>.</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-slate-600">
              Pilihan Saat Ini: <b class="text-navy uppercase"><?= htmlspecialchars($alignBeritaDetail) ?></b>
            </span>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBeritaDetail === 'justify' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita_detail" value="justify" class="sr-only" <?= $alignBeritaDetail === 'justify' ? 'checked' : '' ?> onchange="updatePreview('berita_detail', 'text-justify')">
              <span class="text-lg mb-1">↔️</span>
              <span class="text-xs font-bold text-navy">Rata Kanan Kiri</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Justify (Standar Berita)</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBeritaDetail === 'left' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita_detail" value="left" class="sr-only" <?= $alignBeritaDetail === 'left' ? 'checked' : '' ?> onchange="updatePreview('berita_detail', 'text-left')">
              <span class="text-lg mb-1">⏮️</span>
              <span class="text-xs font-bold text-navy">Rata Kiri</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Left Align</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBeritaDetail === 'right' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita_detail" value="right" class="sr-only" <?= $alignBeritaDetail === 'right' ? 'checked' : '' ?> onchange="updatePreview('berita_detail', 'text-right')">
              <span class="text-lg mb-1">⏭️</span>
              <span class="text-xs font-bold text-navy">Rata Kanan</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Right Align</span>
            </label>

            <label class="cursor-pointer relative flex flex-col items-center p-3.5 rounded-xl border-2 transition bg-white <?= $alignBeritaDetail === 'center' ? 'border-navy shadow-sm bg-blue-50/30' : 'border-slate-200 hover:border-slate-300' ?>">
              <input type="radio" name="align_berita_detail" value="center" class="sr-only" <?= $alignBeritaDetail === 'center' ? 'checked' : '' ?> onchange="updatePreview('berita_detail', 'text-center')">
              <span class="text-lg mb-1">⏸️</span>
              <span class="text-xs font-bold text-navy">Rata Tengah</span>
              <span class="text-[10px] text-slate-400 mt-0.5">Center Align</span>
            </label>
          </div>

          <!-- Live Preview Box Berita Detail -->
          <div class="mt-3 p-4 bg-white rounded-xl border border-dashed border-slate-300">
            <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100">
              <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Live Preview Paragraf Artikel Detail:</span>
              <span id="label-preview-berita_detail" class="text-[11px] font-bold text-bluebrand"><?= $alignBeritaDetail ?></span>
            </div>
            <div id="preview-berita_detail" class="text-xs sm:text-sm text-slate-700 leading-relaxed space-y-2 <?= getTextAlignClass('align_berita_detail', 'justify') ?>">
              <p>Pemeriksaan dan pengujian berkala terhadap sarana keselamatan kerja merupakan salah satu instrumen terpenting dalam mencegah kecelakaan kerja berat dan kerugian operasional di sektor industri.</p>
              <p>Dengan menerapkan standar evaluasi terstandarisasi Kementerian Ketenagakerjaan RI, setiap potensi risiko dapat diidentifikasi sedini mungkin, memberikan kepastian hukum dan kenyamanan bagi seluruh pekerja lapangan.</p>
            </div>
          </div>
        </div>

        <div class="pt-4 flex items-center justify-between border-t border-slate-100">
          <p class="text-xs text-slate-400">Perubahan akan langsung terlihat di website tanpa perlu restart server.</p>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-bold text-xs shadow-sm transition">
            Simpan Perataan Teks 💾
          </button>
        </div>
      </form>
    </div>

    <script>
      function updatePreview(type, cssClass) {
        const el = document.getElementById('preview-' + type);
        const label = document.getElementById('label-preview-' + type);
        if (el) {
          el.classList.remove('text-left', 'text-justify', 'text-right', 'text-center');
          el.classList.add(cssClass);
        }
        if (label) {
          label.textContent = cssClass.replace('text-', '');
        }

        // Highlight selected radio card
        const radios = document.querySelectorAll(`input[name="align_${type}"]`);
        radios.forEach(r => {
          const card = r.closest('label');
          if (r.checked) {
            card.classList.add('border-navy', 'shadow-sm', 'bg-blue-50/30');
            card.classList.remove('border-slate-200');
          } else {
            card.classList.remove('border-navy', 'shadow-sm', 'bg-blue-50/30');
            card.classList.add('border-slate-200');
          }
        });
      }
    </script>

  <!-- TAB: STRUKTUR ORGANISASI & TENAGA AHLI -->
  <?php elseif ($activeTab === 'tim'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-8">
      <div class="border-b border-slate-100 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-extrabold mb-2">
            <span>👥</span> Manajemen Personel & Tim Ahli
          </span>
          <h3 class="text-xl font-extrabold text-navy">Kelola Struktur Organisasi & Tenaga Ahli</h3>
          <p class="text-xs text-slate-500 mt-1">Ubah nama Direktur, Manager HRD, serta daftar nama dan spesialisasi Tenaga Ahli K3 yang tampil di beranda website resmi.</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
          <a href="../index.php#tim" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-navy hover:bg-slate-50 transition">
            <span>👁️</span> Lihat di Website ↗
          </a>
        </div>
      </div>

      <form action="pengaturan.php?tab=tim" method="POST" class="space-y-8">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="team_structure">

        <!-- 1. Jajaran Pimpinan & Manajemen -->
        <div class="space-y-4">
          <div class="flex items-center gap-2 text-sm font-extrabold text-navy">
            <span class="w-6 h-6 rounded-lg bg-navy text-white text-xs flex items-center justify-center">1</span>
            Jajaran Direksi & Manajemen
          </div>

          <div class="grid md:grid-cols-2 gap-6">
            <!-- Box Direktur -->
            <div class="p-5 rounded-2xl bg-gradient-to-br from-blue-50/70 to-slate-50 border border-blue-100 space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold text-bluebrand uppercase tracking-wider">Posisi Direktur Utama</span>
                <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-bold">Pimpinan Tertinggi</span>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan / Sebutan Posisi</label>
                <input type="text" name="director_title" value="<?= htmlspecialchars($teamStructure['director']['title'] ?? 'Direktur') ?>" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-navy focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                <input type="text" name="director_name" value="<?= htmlspecialchars($teamStructure['director']['name'] ?? 'Noldi Andrian, S.Kom') ?>" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-navy focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Subtitle (Opsional)</label>
                <input type="text" name="director_subtitle" value="<?= htmlspecialchars($teamStructure['director']['subtitle'] ?? '') ?>" placeholder="Contoh: Pimpinan Perusahaan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
              </div>
            </div>

            <!-- Box Manager HRD -->
            <div class="p-5 rounded-2xl bg-gradient-to-br from-indigo-50/70 to-slate-50 border border-indigo-100 space-y-3">
              <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold text-indigo-600 uppercase tracking-wider">Manager HRD & Operasional</span>
                <span class="text-[10px] bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full font-bold">Manajemen SDM</span>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan / Sebutan Posisi</label>
                <input type="text" name="hrd_title" value="<?= htmlspecialchars($teamStructure['hrd']['title'] ?? 'Manager HRD') ?>" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-navy focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap & Gelar <span class="text-rose-500">*</span></label>
                <input type="text" name="hrd_name" value="<?= htmlspecialchars($teamStructure['hrd']['name'] ?? 'Dina Septia Rizki, SE') ?>" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-navy focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Subtitle (Opsional)</label>
                <input type="text" name="hrd_subtitle" value="<?= htmlspecialchars($teamStructure['hrd']['subtitle'] ?? '') ?>" placeholder="Contoh: Manajemen SDM & Operasional" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-600 focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Daftar Tenaga Ahli K3 Spesialis -->
        <div class="space-y-4 pt-4 border-t border-slate-100">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
              <div class="flex items-center gap-2 text-sm font-extrabold text-navy">
                <span class="w-6 h-6 rounded-lg bg-orangebrand text-navy text-xs flex items-center justify-center font-black">2</span>
                Daftar Tenaga Ahli K3 Spesialis & Personel Teknis
              </div>
              <p class="text-xs text-slate-400 mt-0.5">Kelola nama dan bidang keahlian personel bersertifikasi resmi Kemnaker RI.</p>
            </div>
            <button type="button" onclick="addExpertRow()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 text-bluebrand hover:bg-blue-100 font-bold text-xs transition">
              <span>+</span> Tambah Tenaga Ahli
            </button>
          </div>

          <div id="expertListContainer" class="space-y-3">
            <?php foreach (($teamStructure['experts'] ?? []) as $idx => $exp): ?>
              <div class="expert-row p-4 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-slate-300 transition flex flex-col sm:flex-row items-start sm:items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-navy/10 text-navy font-mono font-bold text-xs flex items-center justify-center shrink-0">
                  <?= $idx + 1 ?>
                </div>

                <div class="flex-1 w-full sm:w-auto">
                  <label class="block text-[11px] font-bold text-slate-500 mb-1 sm:hidden">Nama Lengkap & Gelar</label>
                  <input type="text" name="expert_name[]" value="<?= htmlspecialchars($exp['name']) ?>" required placeholder="Nama Lengkap & Gelar (misal: Sucipto, ST)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-navy focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
                </div>

                <div class="flex-1 w-full sm:w-auto">
                  <label class="block text-[11px] font-bold text-slate-500 mb-1 sm:hidden">Spesialisasi / Lisensi K3</label>
                  <input type="text" name="expert_role[]" value="<?= htmlspecialchars($exp['role']) ?>" required placeholder="Spesialisasi (misal: AK3 PAPA Pesawat Angkat & Angkut)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-bluebrand focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
                </div>

                <button type="button" onclick="removeExpertRow(this)" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition shrink-0" title="Hapus Baris Ini">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Tombol Aksi Simpan & Reset -->
        <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
          <div>
            <?php if (!$isDefaultTeam): ?>
              <button type="submit" name="reset_team" value="1" onclick="return confirm('Apakah Anda yakin ingin mengembalikan struktur organisasi ke data bawaan resmi?');" class="px-4 py-2.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs transition">
                ↺ Kembalikan ke Data Bawaan
              </button>
            <?php endif; ?>
          </div>

          <div class="flex items-center gap-3">
            <button type="submit" class="px-7 py-3 rounded-xl bg-orangebrand hover:bg-orange-400 text-navy font-extrabold text-xs sm:text-sm shadow-lg transition flex items-center gap-2">
              <span>Simpan Perubahan Struktur Organisasi 💾</span>
            </button>
          </div>
        </div>
      </form>
    </div>

    <script>
      function addExpertRow() {
        const container = document.getElementById('expertListContainer');
        const count = container.querySelectorAll('.expert-row').length + 1;
        const div = document.createElement('div');
        div.className = 'expert-row p-4 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-slate-300 transition flex flex-col sm:flex-row items-start sm:items-center gap-3 animate-fadeIn';
        div.innerHTML = `
          <div class="w-7 h-7 rounded-lg bg-navy/10 text-navy font-mono font-bold text-xs flex items-center justify-center shrink-0">
            ${count}
          </div>
          <div class="flex-1 w-full sm:w-auto">
            <input type="text" name="expert_name[]" required placeholder="Nama Lengkap & Gelar (misal: Bpk. Ahmad, ST)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-bold text-navy focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
          </div>
          <div class="flex-1 w-full sm:w-auto">
            <input type="text" name="expert_role[]" required placeholder="Bidang Keahlian / AK3 (misal: AK3 Kebakaran)" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-bluebrand focus:outline-none focus:ring-2 focus:ring-bluebrand bg-white">
          </div>
          <button type="button" onclick="removeExpertRow(this)" class="p-2.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition shrink-0" title="Hapus Baris Ini">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
          </button>
        `;
        container.appendChild(div);
      }

      function removeExpertRow(btn) {
        const row = btn.closest('.expert-row');
        const container = document.getElementById('expertListContainer');
        if (container.querySelectorAll('.expert-row').length <= 1) {
          alert('Minimal harus ada 1 tenaga ahli terdaftar.');
          return;
        }
        row.remove();
        // Re-index numbering
        container.querySelectorAll('.expert-row').forEach((r, idx) => {
          r.querySelector('.font-mono').textContent = idx + 1;
        });
      }
    </script>

  <!-- TAB: AKUN ADMINISTRATOR -->
  <?php elseif ($activeTab === 'account'): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-9 space-y-6 max-w-2xl">
      <div class="pb-4 border-b border-slate-100">
        <h3 class="text-xl font-extrabold text-navy">Akun Administrator</h3>
        <p class="text-xs text-slate-400">Ubah profil dan kata sandi akses panel</p>
      </div>

      <form action="pengaturan.php?tab=account" method="POST" class="space-y-5">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <input type="hidden" name="section" value="account">

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nama Lengkap</label>
          <input type="text" name="name" required value="<?= htmlspecialchars($userFresh['name']) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Username Login</label>
          <input type="text" name="username" required value="<?= htmlspecialchars($userFresh['username']) ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div>
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Email Admin</label>
          <input type="email" name="email" value="<?= htmlspecialchars($userFresh['email'] ?? '') ?>" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
        </div>

        <div class="pt-2 border-t border-slate-100">
          <label class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Ganti Kata Sandi (Kosongkan bila tidak diganti)</label>
          <div class="grid sm:grid-cols-2 gap-3">
            <input type="password" name="new_password" placeholder="Kata sandi baru (min 6 karakter)" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
            <input type="password" name="confirm_password" placeholder="Ulangi kata sandi baru" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition">
          </div>
        </div>

        <div class="pt-4 flex justify-end">
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-navy hover:bg-bluebrand text-white font-bold text-xs shadow transition">
            Perbarui Akun Admin 💾
          </button>
        </div>
      </form>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout/footer.php'; ?>
