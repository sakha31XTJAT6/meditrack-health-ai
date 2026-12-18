<?php
require __DIR__ . '/includes/config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    header('Content-Type: application/json');
    $km = round((float)($_POST['jarak'] ?? 0), 2); $detik = (int)($_POST['detik'] ?? 0);
    if ($km < 0.05 || $km > 300 || $detik < 30 || $detik > 172800 || $km / $detik > 0.012) { echo json_encode(['error' => 'Data lari tidak valid atau terlalu pendek.']); exit; }
    $berat = q('SELECT nilai FROM kesehatan WHERE user_id=? AND metrik=? ORDER BY dibuat DESC LIMIT 1', [$uid, 'berat'])->fetchColumn() ?: 65;
    $menit = max(1, (int)round($detik / 60)); $kal = (int)round($km * $berat); $kini = date('Y-m-d H:i:s');
    try {
        $db->beginTransaction();
        q('INSERT INTO entri (user_id,nama,isi,dibuat) VALUES (?,?,?,?)', [$uid, 'Lari', json_encode(['tipe' => 'aktivitas', 'nama' => 'Lari', 'jarak' => $km, 'menit' => $menit, 'kalori' => $kal]), $kini]);
        q('INSERT INTO aktivitas (user_id,judul,lokasi,jarak,menit,kalori,dibuat,entri_id) VALUES (?,?,?,?,?,?,?,?)', [$uid, 'Lari', '', $km, $menit, $kal, $kini, $db->lastInsertId()]);
        $db->commit();
        echo json_encode(['ok' => true]);
    } catch (PDOException $x) { $db->rollBack(); error_log($x->getMessage()); echo json_encode(['error' => 'Gagal menyimpan.']); }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#070B14">
<title>Rekam Lari — <?= htmlspecialchars($brand['name']) ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
<link rel="stylesheet" href="assets/css/pages/lari.css">
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head><body><div class="layout">
<?php include __DIR__ . '/includes/layout/sidebar.php'; ?>
<main class="main">
<div class="mobile-only" style="display:none;"><?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?></div>
<div class="rekam">
    <p id="info" role="status">Ketuk Mulai, lalu biarkan layar tetap menyala.</p>
    <div class="jarak"><b id="km">0.00</b><span>km</span></div>
    <div class="dua"><div><b id="waktu">00:00</b><span>Waktu</span></div><div><b id="pace">--:--</b><span>Pace /km</span></div></div>
    <canvas id="rute" width="600" height="360" aria-label="Jejak rute"></canvas>
    <div class="aksi"><button id="mulai">Mulai</button><button id="jeda" hidden>Jeda</button><button id="selesai" class="gelap" hidden>Selesai</button></div>
    <section id="hasil" hidden>
        <div class="aksi"><button id="simpan">Simpan ke Aktivitas</button></div>
        <h2>Bagikan pencapaianmu</h2>
        <label class="pilih">Pilih foto latar<input type="file" id="foto" accept="image/*" hidden></label>
        <canvas id="kartu" width="1080" height="1920"></canvas>
        <div class="aksi"><button id="bagikan">Bagikan</button><button id="baru" class="gelap">Lari baru</button></div>
    </section>
</div></main></div>
<?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
<?php include __DIR__ . '/includes/components/analisis_card.php'; ?>
<script>const CSRF = <?= json_encode($_SESSION['csrf']) ?>; lucide.createIcons();</script>
<script src="assets/js/pages/lari.js"></script>
</body></html>
