<?php
require __DIR__ . '/includes/url.php';
header('Content-Type: application/xml; charset=utf-8');
$base = url_dasar();
// Hanya halaman publik; halaman akun tidak dimasukkan
$halaman = [
    ['index.php', '', 'weekly', '1.0'],
    ['tentang.php', 'tentang.php', 'monthly', '0.7'],
    ['privasi.php', 'privasi.php', 'monthly', '0.6'],
    ['syarat.php', 'syarat.php', 'monthly', '0.6'],
    ['register.php', 'register.php', 'yearly', '0.5'],
    ['login.php', 'login.php', 'yearly', '0.4'],
];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($halaman as [$file, $path, $freq, $prio]) {
    $loc = htmlspecialchars($base . '/' . $path, ENT_XML1);
    echo "  <url><loc>$loc</loc><lastmod>" . date('Y-m-d', filemtime(__DIR__ . '/' . $file)) . "</lastmod><changefreq>$freq</changefreq><priority>$prio</priority></url>\n";
}
echo '</urlset>';
