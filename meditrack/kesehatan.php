<?php
require __DIR__ . '/includes/config.php';
// label, ikon, satuan, min, max, cara mengukur tanpa punya alat
$m = [
    'nadi'   => ['Detak jantung', 'heart-pulse', 'bpm', 30, 220, 'Gratis: raba nadi di pergelangan, lalu ketuk tombol Hitung nadi.'],
    'tensi'  => ['Tekanan darah', 'activity', 'mmHg', 50, 260, 'Perlu tensimeter: cek di apotek, puskesmas, atau posbindu.'],
    'spo2'   => ['Saturasi oksigen', 'wind', '%', 50, 100, 'Perlu oksimeter: tersedia di klinik atau puskesmas.'],
    'suhu'   => ['Suhu tubuh', 'thermometer', '°C', 30, 45, 'Perlu termometer.'],
    'berat'  => ['Berat badan', 'scale', 'kg', 20, 300, 'Timbangan di rumah atau apotek.'],
    'tinggi' => ['Tinggi badan', 'ruler', 'cm', 80, 250, 'Cukup sekali, dipakai untuk menghitung IMT.'],
    'tidur'  => ['Tidur', 'moon', 'jam', 0.5, 24, 'Tanpa alat: perkirakan lama tidur semalam.'],
];
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    if (isset($_POST['hapus'])) {
        q('DELETE FROM kesehatan WHERE id=? AND user_id=?', [(int)$_POST['hapus'], $uid]);
    } else {
        $k = $_POST['metrik'] ?? '';
        $a = (float)($_POST['nilai'] ?? 0);
        $b = $k === 'tensi' ? (float)($_POST['nilai2'] ?? 0) : null;
        if (!isset($m[$k]) || $a < $m[$k][3] || $a > $m[$k][4] || ($k === 'tensi' && ($b < 30 || $b >= $a))) $error = 'Angka di luar rentang wajar. Cek lagi.';
        else q('INSERT INTO kesehatan (user_id,metrik,nilai,nilai2,dibuat) VALUES (?,?,?,?,?)', [$uid, $k, $a, $b, date('Y-m-d H:i:s')]);
    }
    if (!$error) { header('Location: kesehatan.php'); exit; }
}
$riwayat = q('SELECT * FROM kesehatan WHERE user_id=? ORDER BY dibuat DESC, id DESC LIMIT 200', [$uid])->fetchAll();
$akhir = [];
foreach (array_keys($m) as $k) $akhir[$k] = q('SELECT * FROM kesehatan WHERE user_id=? AND metrik=? ORDER BY dibuat DESC, id DESC LIMIT 1', [$uid, $k])->fetch();

// Acuan umum orang dewasa: [keterangan, warna]
function status($k, $a, $b) {
    $ok = '#5EEAD4'; $hati = '#FCD34D'; $bahaya = '#FCA5A5';
    switch ($k) {
        case 'nadi': return $a < 50 || $a > 120 ? ['Periksakan ke dokter', $bahaya] : ($a < 60 || $a > 100 ? ['Di luar 60–100', $hati] : ['Normal', $ok]);
        case 'tensi': if ($a >= 180 || $b >= 120) return ['Sangat tinggi, segera ke dokter', $bahaya];
            if ($a >= 140 || $b >= 90) return ['Tinggi', $bahaya];
            if ($a < 90 || $b < 60) return ['Rendah', $hati];
            return $a >= 120 || $b >= 80 ? ['Di atas normal', $hati] : ['Normal', $ok];
        case 'spo2': return $a <= 92 ? ['Rendah, segera ke dokter', $bahaya] : ($a < 95 ? ['Agak rendah', $hati] : ['Normal', $ok]);
        case 'suhu': return $a >= 39.5 ? ['Demam tinggi, ke dokter', $bahaya] : ($a > 37.5 ? ['Demam', $hati] : ($a < 36 ? ['Rendah, ukur ulang', $hati] : ['Normal', $ok]));
        case 'tidur': return $a < 7 ? ['Kurang', $hati] : ($a > 9 ? ['Berlebih', $hati] : ['Cukup', $ok]);
    }
    return ['Tersimpan', $ok];
}
$imt = $akhir['berat'] && $akhir['tinggi'] ? round($akhir['berat']['nilai'] / (($akhir['tinggi']['nilai'] / 100) ** 2), 1) : null;
$tulis = fn($r) => (float)$r['nilai'] . ($r['nilai2'] !== null ? '/' . (float)$r['nilai2'] : '');
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Data Kesehatan — MediTrack AI</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
<link rel="stylesheet" href="assets/css/pages/catat.css">
<link rel="stylesheet" href="assets/css/pages/kesehatan_mobile.css">
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head>
<body>
<div class="layout">
<?php include __DIR__ . '/includes/layout/sidebar.php'; ?>
<main class="main">
<div class="mobile-only" style="display:none;"><?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?></div>
<div class="catat sehat">
    <header class="atas"><div><h1>Data kesehatan</h1><p><?= htmlspecialchars($tanggalFormatted) ?></p></div></header>
    <div class="stat">
        <?php foreach ($m as $k => $x): if ($k === 'tinggi') continue; $r = $akhir[$k]; [$ket, $warna] = $r ? status($k, $r['nilai'], $r['nilai2']) : ['Belum diukur', '#8494AB']; ?>
        <section class="panel">
            <div class="judul"><span class="lencana"><i data-lucide="<?= $x[1] ?>"></i></span><h2><?= $x[0] ?></h2></div>
            <div><b class="besar"><?= $r ? $tulis($r) : '—' ?></b> <?= $x[2] ?>
                <small style="color:<?= $warna ?>"><?= $ket ?><?= $r ? ' · ' . date('d/m H:i', strtotime($r['dibuat'])) : '' ?></small></div>
            <?php if ($k === 'berat' && $imt): ?><small>IMT <?= $imt ?>: <?= $imt < 18.5 ? 'kurus' : ($imt <= 25 ? 'normal' : ($imt <= 27 ? 'gemuk' : 'obesitas')) ?></small><?php endif; ?>
        </section>
        <?php endforeach; ?>
    </div>
    <div class="kolom">
        <section class="panel komposer">
            <h2>Tambah pengukuran</h2>
            <?php if ($error): ?><p id="pesan"><?= $error ?></p><?php endif; ?>
            <form method="post" class="tumpuk">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <select name="metrik" id="metrik"><?php foreach ($m as $k => $x): ?><option value="<?= $k ?>" data-cara="<?= $x[5] ?>"><?= $x[0] ?> (<?= $x[2] ?>)</option><?php endforeach; ?></select>
                <small id="cara"></small>
                <input type="number" step="0.1" name="nilai" id="nilai" placeholder="Hasil" required>
                <input type="number" name="nilai2" id="nilai2" placeholder="Angka bawah (diastolik)" hidden>
                <button type="button" id="ketuk">Hitung nadi: ketuk tiap denyut</button>
                <button class="utama">Simpan</button>
            </form>
            <small>Acuan umum untuk orang dewasa, bukan diagnosis. Jika ada nyeri dada, sesak, atau pingsan, segera ke IGD.</small>
        </section>
        <section class="panel">
            <h2>Riwayat</h2>
            <?php if (!$riwayat): ?><p class="redup">Belum ada pengukuran.</p><?php endif; ?>
            <?php foreach (array_slice($riwayat, 0, 15) as $r): $x = $m[$r['metrik']]; ?>
            <form method="post" class="item" onsubmit="return confirm('Hapus data ini?')">
                <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
                <span class="nama"><b><?= $x[0] ?></b><small><?= date('d/m/Y H:i', strtotime($r['dibuat'])) ?></small></span>
                <span><?= $tulis($r) ?> <?= $x[2] ?></span>
                <button class="hapus" name="hapus" value="<?= $r['id'] ?>" aria-label="Hapus"><i data-lucide="trash-2"></i></button>
            </form>
            <?php endforeach; ?>
        </section>
    </div>
</div>
</main>
</div>
<?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
<?php include __DIR__ . '/includes/components/analisis_card.php'; ?>
<script>lucide.createIcons();</script>
<script src="assets/js/pages/kesehatan.js"></script>
</body></html>
