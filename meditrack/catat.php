<?php
require __DIR__ . '/includes/config.php';
$hari = q('SELECT id,nama,isi,dibuat FROM entri WHERE user_id=? AND dibuat>=? ORDER BY id DESC', [$uid, date('Y-m-d')])->fetchAll();
$sering = q('SELECT MAX(id) id, nama FROM entri WHERE user_id=? GROUP BY nama ORDER BY COUNT(*) DESC, id DESC LIMIT 5', [$uid])->fetchAll();
$stat = [
    ['Kalori', 'flame', $data['kalori'], $data['kalori_max'], 'kkal', '#FDBA74'],
    ['Air minum', 'droplet', $data['air'], $data['air_max'], 'L', '#7DD3FC'],
    ['Langkah', 'footprints', $data['langkah'], $data['langkah_max'], 'langkah', '#5EEAD4'],
];
$makro = [
    ['Protein', $data['protein'], $data['protein_max'], '#5EEAD4'],
    ['Karbo', $data['karbo'], $data['karbo_max'], '#93C5FD'],
    ['Lemak', $data['lemak'], $data['lemak_max'], '#FCD34D'],
    ['Gula', $data['gula_gram'], $data['gula_gram_max'], '#F9A8D4'],
];
$ikon = ['makanan' => 'utensils', 'air' => 'droplet', 'langkah' => 'footprints', 'aktivitas' => 'activity'];
$angka = fn($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#070B14">
<title>Catat — MediTrack AI</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
<link rel="stylesheet" href="assets/css/pages/catat.css">
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head>
<body>
<div class="layout">
<?php include __DIR__ . '/includes/layout/sidebar.php'; ?>
<main class="main">
<div class="mobile-only" style="display:none;"><?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?></div>
<div class="catat">
    <header class="atas">
        <div><h1>Catat hari ini</h1><p><?= htmlspecialchars($tanggalFormatted) ?></p></div>
        <span class="jumlah"><i data-lucide="check-circle-2"></i> <?= count($hari) ?> catatan</span>
    </header>

    <div class="stat">
        <?php foreach ($stat as [$label, $ik, $nilai, $maks, $satuan, $warna]): $p = pct($nilai, $maks); ?>
        <section class="panel kartu-stat" style="--w:<?= $warna ?>;--p:<?= $p ?>">
            <div class="cincin"><i data-lucide="<?= $ik ?>"></i></div>
            <div><span><?= $label ?></span><b><?= $angka($nilai) ?></b><small>dari <?= $angka($maks) ?> <?= $satuan ?></small></div>
            <em><?= $p ?>%</em>
        </section>
        <?php endforeach; ?>
    </div>

    <div class="kolom">
        <div class="tumpuk">
            <section class="panel komposer">
                <div class="judul"><span class="lencana"><i data-lucide="sparkles"></i></span>
                    <div><h2>Asisten pencatat</h2><p>Tulis atau foto, angkanya diisi otomatis.</p></div></div>
                <textarea id="teks" rows="3" aria-label="Ceritakan" placeholder="Tadi makan atau ngapain?"></textarea>
                <div class="chips">
                    <?php foreach (['Sarapan nasi uduk', 'Es teh manis', 'Air 2 gelas', 'Jalan 30 menit'] as $c): ?><button type="button" data-contoh="<?= $c ?>"><?= $c ?></button><?php endforeach; ?>
                </div>
                <label class="unggah" id="zona">
                    <input type="file" id="foto" accept="image/*">
                    <span class="lencana"><i data-lucide="image-plus"></i></span>
                    <span><b>Unggah foto makanan</b><small>Klik atau seret gambar ke sini</small></span>
                    <img id="pratinjau" alt="Foto yang dipilih" hidden>
                </label>
                <button id="analisis" class="utama"><i data-lucide="sparkles"></i> Analisis dengan AI</button>
                <p id="pesan" role="status"></p>
                <div id="hasil"></div>
                <button id="simpan" class="utama" hidden>Simpan semua</button>
            </section>

            <section class="panel">
                <h2>Riwayat hari ini</h2>
                <?php if (!$hari): ?>
                <div class="kosong"><span class="lencana"><i data-lucide="notebook-pen"></i></span><b>Belum ada catatan</b><small>Catatan pertamamu akan muncul di sini.</small></div>
                <?php endif; ?>
                <?php foreach ($hari as $h): $it = json_decode($h['isi'], true) ?: []; $tipe = $it['tipe'] ?? 'makanan'; ?>
                <div class="item">
                    <span class="lencana"><i data-lucide="<?= $ikon[$tipe] ?? 'utensils' ?>"></i></span>
                    <span class="nama"><b><?= htmlspecialchars($h['nama']) ?></b><small><?= date('H:i', strtotime($h['dibuat'])) ?></small></span>
                    <?php if (!empty($it['kalori'])): ?><span class="kal"><?= $angka((float)$it['kalori']) ?> kkal</span><?php endif; ?>
                    <button class="hapus" data-hapus="<?= $h['id'] ?>" aria-label="Hapus <?= htmlspecialchars($h['nama']) ?>"><i data-lucide="trash-2"></i></button>
                </div>
                <?php endforeach; ?>
            </section>
        </div>

        <div class="tumpuk">
            <section class="panel">
                <h2>Sekali ketuk</h2>
                <div class="cepat">
                    <button data-cepat='{"tipe":"air","nama":"Air 1 gelas","air":0.25}'><i data-lucide="glass-water"></i>Air 1 gelas</button>
                    <button data-cepat='{"tipe":"air","nama":"Air 1 botol","air":0.6}'><i data-lucide="droplets"></i>Air 1 botol</button>
                    <button data-cepat='{"tipe":"langkah","nama":"Jalan 1000 langkah","langkah":1000}'><i data-lucide="footprints"></i>1000 langkah</button>
                    <button data-cepat='{"tipe":"langkah","nama":"Jalan 5000 langkah","langkah":5000}'><i data-lucide="route"></i>5000 langkah</button>
                </div>
                <?php if ($sering): ?>
                <p class="redup">Sering kamu catat</p>
                <div class="chips"><?php foreach ($sering as $s): ?><button data-ulang="<?= $s['id'] ?>">+ <?= htmlspecialchars($s['nama']) ?></button><?php endforeach; ?></div>
                <?php endif; ?>
            </section>

            <section class="panel">
                <h2>Nutrisi hari ini</h2>
                <?php foreach ($makro as [$label, $nilai, $maks, $warna]): ?>
                <div>
                    <div class="baris"><span><?= $label ?></span><span><b><?= $angka($nilai) ?></b> / <?= $maks ?> g</span></div>
                    <div class="batang"><i style="width:<?= pct($nilai, $maks) ?>%;background:<?= $warna ?>"></i></div>
                </div>
                <?php endforeach; ?>
            </section>
        </div>
    </div>
</div>
</main>
</div>
<?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
<?php include __DIR__ . '/includes/components/analisis_card.php'; ?>
<script>const CSRF = <?= json_encode($_SESSION['csrf']) ?>; lucide.createIcons();</script>
<script src="assets/js/pages/catat.js"></script>
</body></html>
