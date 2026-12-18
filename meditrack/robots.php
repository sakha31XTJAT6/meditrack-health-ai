<?php
require __DIR__ . '/includes/url.php';
header('Content-Type: text/plain; charset=utf-8');
$pribadi = ['dashboard', 'aktivitas', 'aktivitas_tambah', 'catat', 'lari', 'kesehatan', 'konsultasi', 'pengaturan', 'notifikasi', 'bantuan', 'logout', 'api_catat', 'api_konsultasi'];
echo "User-agent: *\nAllow: /\n";
foreach ($pribadi as $p) echo "Disallow: /$p.php\n";
echo "Disallow: /includes/\nDisallow: /database/\n\nSitemap: " . url_dasar() . "/sitemap.xml\n";
