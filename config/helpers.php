<?php
/**
 * Helper utilities for uploads, formatting, and sanitation
 */

require_once __DIR__ . '/database.php';

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'item-' . time() : $text;
}

function formatDateIndo(?string $dateString): string {
    if (!$dateString || $dateString === '0000-00-00') return '-';
    $timestamp = strtotime($dateString);
    if (!$timestamp) return $dateString;

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $d = date('j', $timestamp);
    $m = (int)date('n', $timestamp);
    $y = date('Y', $timestamp);

    return "$d {$bulan[$m]} $y";
}

function getSetting(string $key, string $default = ''): string {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT value FROM pengaturan WHERE key = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function updateSetting(string $key, string $value): bool {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("INSERT OR REPLACE INTO pengaturan (key, value) VALUES (?, ?)");
        return $stmt->execute([$key, $value]);
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get active website logo path
 */
function getSiteLogo(): string {
    $logo = getSetting('site_logo', 'assets/logo.png');
    if (!empty($logo) && file_exists(__DIR__ . '/../' . ltrim($logo, '/'))) {
        return ltrim($logo, '/');
    }
    return 'assets/logo.png';
}

/**
 * Get site logo with optional relative prefix (e.g. '../' for admin pages)
 */
function getSiteLogoUrl(string $prefix = ''): string {
    return $prefix . getSiteLogo();
}

/**
 * Get active Company Profile PDF path
 */
function getCompanyProfilePdf(): string {
    $pdf = getSetting('company_profile_pdf', 'company-profile-pt-andrian-jaya-abadi.pdf');
    if (!empty($pdf) && file_exists(__DIR__ . '/../' . ltrim($pdf, '/'))) {
        return ltrim($pdf, '/');
    }
    return 'company-profile-pt-andrian-jaya-abadi.pdf';
}

/**
 * Get active Company Profile PDF URL with optional relative prefix
 */
function getCompanyProfilePdfUrl(string $prefix = ''): string {
    return $prefix . getCompanyProfilePdf();
}

/**
 * Get CSS alignment class from setting
 * Values: 'left', 'justify', 'right', 'center'
 */
function getTextAlignClass(string $key, string $default = 'left'): string {
    $align = getSetting($key, $default);
    return match ($align) {
        'justify' => 'text-justify',
        'right' => 'text-right',
        'center' => 'text-center',
        default => 'text-left',
    };
}

/**
 * Handle secure file upload
 * Returns relative path e.g. "assets/uploads/berita/xyz.jpg" or null if error/no file
 */
function handleUpload(array $file, string $subfolder, array $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'mp4'], int $maxSizeMB = 50): ?string {
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    if ($file['size'] > $maxSizeMB * 1024 * 1024) {
        throw new Exception("Ukuran berkas melebihi batas maksimal {$maxSizeMB}MB.");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts)) {
        throw new Exception("Format berkas .{$ext} tidak diizinkan. Format yang diperbolehkan: " . implode(', ', $allowedExts));
    }

    $targetDir = __DIR__ . '/../assets/uploads/' . trim($subfolder, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $safeName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destination = $targetDir . '/' . $safeName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception("Gagal menyimpan berkas ke server.");
    }

    return 'assets/uploads/' . trim($subfolder, '/') . '/' . $safeName;
}

/**
 * Check if a media is a video (MP4 file or YouTube / Vimeo URL)
 */
function isVideoUrl(string $url): bool {
    $urlLower = strtolower($url);
    if (str_contains($urlLower, 'youtube.com') || str_contains($urlLower, 'youtu.be') || str_contains($urlLower, 'vimeo.com') || str_ends_with($urlLower, '.mp4') || str_ends_with($urlLower, '.webm')) {
        return true;
    }
    return false;
}

function convertToEmbedUrl(string $url): string {
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches)) {
        return 'https://www.youtube.com/embed/' . $matches[1];
    }
    return $url;
}

/**
 * Get all SEO settings with smart defaults
 */
function getSeoSettings(): array {
    $baseUrl = getSetting('seo_canonical_url', '');
    if (empty($baseUrl)) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $scriptDir = trim(str_replace('\\', '/', $scriptDir), '/');
        if ($scriptDir === '.') {
            $scriptDir = '';
        }
        if (str_ends_with($scriptDir, 'admin')) {
            $scriptDir = substr($scriptDir, 0, -5);
            $scriptDir = trim($scriptDir, '/');
        }
        $basePath = !empty($scriptDir) ? '/' . $scriptDir : '';
        $baseUrl = $protocol . $host . $basePath;
    }
    $baseUrl = rtrim($baseUrl, '/');

    return [
        'meta_title' => getSetting('seo_meta_title', 'PT. Andrian Jaya Abadi | Jasa Keselamatan & Kesehatan Kerja (PJK3) Cilegon Banten'),
        'meta_desc' => getSetting('seo_meta_desc', 'PT. Andrian Jaya Abadi — Perusahaan Jasa Keselamatan dan Kesehatan Kerja (PJK3) terpercaya di Cilegon, Banten. Pemeriksaan, pengujian riksa uji, audit, dan sertifikasi K3 profesional.'),
        'meta_keywords' => getSetting('seo_meta_keywords', 'PJK3 Cilegon, PJK3 Banten, Riksa Uji K3, Sertifikasi K3 Kemnaker, Uji Pesawat Angkat Angkut, Uji Bejana Tekan, Ahli K3 Umum, CSMS PLN, Inspeksi K3 Industri'),
        'og_title' => getSetting('seo_og_title', 'PT. Andrian Jaya Abadi — PJK3 Resmi & Profesional Cilegon Banten'),
        'og_desc' => getSetting('seo_og_desc', 'Mitra strategis keselamatan kerja industri di Banten. Layanan riksa uji pesawat angkat angkut, bejana tekan, kelistrikan, elevator, dan pelatihan K3 profesional.'),
        'og_image' => getSetting('seo_og_image', 'assets/page-01.jpg'),
        'google_verification' => getSetting('seo_google_verification', ''),
        'google_analytics' => getSetting('seo_google_analytics', ''),
        'canonical_url' => $baseUrl,
        'robots_content' => getSetting('seo_robots_content', "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /config/\nDisallow: /data/\nSitemap: {$baseUrl}/sitemap.xml"),
    ];
}

/**
 * Generate XML Sitemap and write to /sitemap.xml
 */
function generateSitemapXml(): bool {
    try {
        $seo = getSeoSettings();
        $baseUrl = rtrim($seo['canonical_url'], '/');
        $pdo = getDB();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // 1. Homepage
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$baseUrl}/index.php</loc>\n";
        $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
        $xml .= "    <changefreq>daily</changefreq>\n";
        $xml .= "    <priority>1.0</priority>\n";
        $xml .= "  </url>\n";

        // 2. Berita archive
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$baseUrl}/berita.php</loc>\n";
        $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
        $xml .= "    <changefreq>daily</changefreq>\n";
        $xml .= "    <priority>0.8</priority>\n";
        $xml .= "  </url>\n";

        // 3. Articles
        $articles = $pdo->query("SELECT id, slug, created_at FROM berita WHERE status = 'published' ORDER BY created_at DESC")->fetchAll();
        foreach ($articles as $art) {
            $lastmod = !empty($art['created_at']) ? date('Y-m-d', strtotime($art['created_at'])) : date('Y-m-d');
            $artUrl = "{$baseUrl}/berita-detail.php?id={$art['id']}";
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$artUrl}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        $dest = __DIR__ . '/../sitemap.xml';
        return file_put_contents($dest, $xml) !== false;
    } catch (Exception $e) {
        return false;
    }
}

function getDefaultTeam(): array {
    return [
        'director' => [
            'name' => 'Noldi Andrian, S.Kom',
            'title' => 'Direktur',
            'subtitle' => 'Pimpinan Perusahaan'
        ],
        'hrd' => [
            'name' => 'Dina Septia Rizki, SE',
            'title' => 'Manager HRD',
            'subtitle' => 'Manajemen SDM & Operasional'
        ],
        'experts' => [
            [
                'name' => 'Noldi Andrian, S.Kom',
                'role' => 'AK3 PTP & Penanggulangan Kebakaran'
            ],
            [
                'name' => 'Sucipto, ST',
                'role' => 'AK3 PAPA (Pesawat Angkat & Angkut)'
            ],
            [
                'name' => 'Ferry Kurniawan, Amd',
                'role' => 'AK3 Elev & Esk (Elevator & Eskalator)'
            ],
            [
                'name' => 'Ofi Sofiudin, ST',
                'role' => 'AK3 Listrik & AK3 PUBT (Pesawat Uap & Bejana Tekan)'
            ],
            [
                'name' => 'Fikar Ardiansyah',
                'role' => 'NDT (Non-Destructive Testing Level II)'
            ],
            [
                'name' => 'Diky Prayogo',
                'role' => 'Teknisi Listrik & Penanggung Jawab CSMS'
            ]
        ]
    ];
}

function getTeamStructure(): array {
    $raw = getSetting('team_structure', '');
    if (!empty($raw)) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded) && isset($decoded['director']) && isset($decoded['experts'])) {
            return $decoded;
        }
    }
    return getDefaultTeam();
}
