<?php
require __DIR__ . '/includes/config.php';
// Notifikasi dihitung langsung dari catatan hari ini
$n = [];
$ada = fn($t) => q("SELECT 1 FROM $t WHERE user_id=? AND dibuat>=? LIMIT 1", [$uid, date('Y-m-d')])->fetchColumn();
if (!$ada('entri')) $n[] = ['notebook-pen', 'Belum ada catatan hari ini', 'Catat makan atau minummu.', 'catat.php'];
if ($data['air'] < $data['air_max']) $n[] = ['droplet', 'Target air belum tercapai', 'Kurang ' . fmt_angka($data['air_max'] - $data['air']) . ' liter lagi.', 'catat.php'];
else $n[] = ['party-popper', 'Target air tercapai', 'Bagus, pertahankan.', 'dashboard.php'];
if ($data['gula_gram'] > $data['gula_gram_max']) $n[] = ['candy', 'Gula melebihi acuan', fmt_angka($data['gula_gram']) . ' g hari ini.', 'dashboard.php'];
if ($data['kalori'] > $data['kalori_max']) $n[] = ['flame', 'Kalori melebihi target', fmt_angka($data['kalori']) . ' kkal hari ini.', 'dashboard.php'];
if (!$data['aktivitas']) $n[] = ['footprints', 'Belum bergerak hari ini', 'Coba jalan atau lari ringan.', 'lari.php'];
if (!$ada('kesehatan')) $n[] = ['heart-pulse', 'Belum ada pengukuran', 'Perbarui data kesehatanmu.', 'kesehatan.php'];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Notifikasi — MediTrack AI</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
<link rel="stylesheet" href="assets/css/pages/pengaturan.css">
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head><body><div class="layout">
<?php include __DIR__ . '/includes/layout/sidebar.php'; ?>
<main class="main">
<div class="mobile-only" style="display:none;"><?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?></div>
<div class="container"><div class="set"><h1 style="color:#fff;font-size:1.3rem">Notifikasi</h1>
<div class="kotak"><?php foreach ($n as [$ikon, $judul, $isi, $url]): ?>
<a class="item" href="<?= $url ?>"><i data-lucide="<?= $ikon ?>"></i><span><b><?= $judul ?></b><br><small><?= $isi ?></small></span></a>
<?php endforeach; ?></div></div></div></main></div>
<?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
<?php include __DIR__ . '/includes/components/analisis_card.php'; ?>
<script>lucide.createIcons();</script>
</body></html>
