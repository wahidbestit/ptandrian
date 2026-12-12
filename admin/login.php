<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/helpers.php';

startAppSession();

if (isLoggedIn()) {
    header('Location: ' . getAdminUrl('index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    if (!verifyCSRFToken($token)) {
        $error = 'Validasi keamanan gagal. Silakan coba lagi.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Silakan isi nama pengguna dan kata sandi.';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];
                header('Location: ' . getAdminUrl('index.php'));
                exit;
            } else {
                $error = 'Nama pengguna atau kata sandi tidak valid.';
            }
        } catch (Exception $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Administrator | PT. Andrian Jaya Abadi</title>
  <link rel="icon" href="<?= htmlspecialchars(getSiteLogoUrl('../')) ?>">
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
    body { font-family: 'DM Sans', sans-serif; }
    h1, h2, h3, .brand { font-family: 'Manrope', sans-serif; }
    .hero-bg {
      background: radial-gradient(circle at 80% 15%, rgba(35,137,197,.38), transparent 30%),
                  radial-gradient(circle at 8% 90%, rgba(245,154,35,.2), transparent 28%),
                  linear-gradient(125deg, #101747 0%, #14296d 54%, #0876a8 100%);
    }
  </style>
</head>
<body class="min-h-screen hero-bg flex items-center justify-center p-5">
  <div class="w-full max-w-md">
    <div class="text-center mb-8">
      <div class="inline-flex w-16 h-16 rounded-2xl bg-white p-2.5 shadow-2xl items-center justify-center mb-4">
        <img src="<?= htmlspecialchars(getSiteLogoUrl('../')) ?>" alt="Logo PT Andrian Jaya Abadi" class="w-full h-full object-contain">
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">PT. ANDRIAN JAYA ABADI</h1>
      <p class="text-blue-200 text-xs sm:text-sm mt-1">Portal Masuk Administrator Website & Panel PJK3</p>
    </div>

    <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-2xl shadow-black/40 border border-white/20">
      <div class="mb-6">
        <h2 class="text-xl font-bold text-navy">Masuk ke Panel Admin</h2>
        <p class="text-xs text-slate-500 mt-1">Gunakan akun administrator Anda untuk mengelola konten web.</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
          <span>⚠</span> <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="POST" class="space-y-5">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

        <div>
          <label for="username" class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Nama Pengguna (Username)</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </span>
            <input type="text" id="username" name="username" required autofocus placeholder="Masukkan username admin" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" value="admin">
          </div>
        </div>

        <div>
          <label for="password" class="block text-xs font-bold text-navy uppercase tracking-wider mb-2">Kata Sandi (Password)</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            </span>
            <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-bluebrand focus:bg-white transition" value="admin123">
          </div>
        </div>

        <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-[11px] text-amber-800 flex items-start gap-2">
          <span class="text-amber-500 font-bold">ℹ</span>
          <div>
            <b>Akun Default Terpasang:</b><br>
            Username: <code class="bg-amber-100 px-1 py-0.5 rounded font-bold">admin</code> &bull; Password: <code class="bg-amber-100 px-1 py-0.5 rounded font-bold">admin123</code>
          </div>
        </div>

        <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-navy to-bluebrand text-white font-extrabold text-sm shadow-lg shadow-blue-900/25 hover:from-bluebrand hover:to-navy transition transform active:scale-[0.99] flex items-center justify-center gap-2">
          <span>Masuk ke Dashboard</span>
          <span>→</span>
        </button>
      </form>

      <div class="mt-6 pt-5 border-t border-slate-100 text-center">
        <a href="../index.php" class="text-xs font-bold text-slate-500 hover:text-navy transition flex items-center justify-center gap-1.5">
          <span>←</span> Kembali ke Halaman Utama
        </a>
      </div>
    </div>
  </div>
</body>
</html>
