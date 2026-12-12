<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();

$currentUser = getLoggedInUser();
$flash = getFlashMessage();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Admin Panel' ?> | PT. Andrian Jaya Abadi</title>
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
    h1, h2, h3, h4, .brand-font { font-family: 'Manrope', sans-serif; }
    .sidebar-link.active {
      background: linear-gradient(90deg, rgba(22, 117, 185, 0.2) 0%, rgba(245, 154, 35, 0.1) 100%);
      border-left: 4px solid #f59a23;
      color: #ffffff;
      font-weight: 700;
    }
  </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased flex flex-col min-h-screen">

  <div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <?php include __DIR__ . '/sidebar.php'; ?>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
      <!-- Topbar -->
      <header class="bg-white border-b border-slate-200 sticky top-0 z-30 px-6 py-4 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
          <button id="sidebarToggle" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Toggle Sidebar">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
          </button>
          <div>
            <h1 class="text-xl font-extrabold text-navy"><?= $pageHeading ?? 'Dashboard' ?></h1>
            <p class="text-xs text-slate-500 hidden sm:block"><?= $pageSubtitle ?? 'Panel Pengelolaan Konten Website Resmi PT. Andrian Jaya Abadi' ?></p>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <a href="../index.php" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-bold text-bluebrand bg-blue-50 hover:bg-blue-100 rounded-lg transition" title="Buka Website">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
            <span class="hidden md:inline">Lihat Website</span>
          </a>

          <div class="h-6 w-px bg-slate-200"></div>

          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-navy text-orangebrand font-extrabold flex items-center justify-center text-sm shadow">
              <?= strtoupper(substr($currentUser['name'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="hidden sm:block text-left">
              <span class="block text-xs font-bold text-navy leading-none"><?= htmlspecialchars($currentUser['name'] ?? 'Admin') ?></span>
              <span class="text-[10px] text-slate-500 font-medium">Administrator</span>
            </div>
            <a href="logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?');" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg transition" title="Logout">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </a>
          </div>
        </div>
      </header>

      <!-- Main Body Content -->
      <main class="flex-1 p-6 md:p-8">
        <?php if ($flash): ?>
          <div class="mb-6 p-4 rounded-xl flex items-center gap-3 <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?>">
            <span class="text-xl"><?= $flash['type'] === 'success' ? '✓' : '⚠' ?></span>
            <div class="text-sm font-semibold"><?= htmlspecialchars($flash['message']) ?></div>
          </div>
        <?php endif; ?>
