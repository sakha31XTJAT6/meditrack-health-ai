<?php
require __DIR__ . '/includes/config.php';
$ok = $err = '';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        cek_csrf();
        $aksi = $_POST['aksi'] ?? '';
        $hash = q('SELECT password FROM users WHERE id=?', [$uid])->fetchColumn();
        $cocok = password_verify($_POST['password'] ?? '', $hash);
        if ($aksi === 'nama') {
            $n = mb_substr(trim($_POST['nama'] ?? ''), 0, 60);
            if ($n === '') $err = 'Nama tidak boleh kosong.';
            else { q('UPDATE users SET nama=? WHERE id=?', [$n, $uid]); $ok = 'Nama diganti.'; }
        } elseif ($aksi === 'email') {
            $e = strtolower(trim($_POST['email'] ?? ''));
            if (!filter_var($e, FILTER_VALIDATE_EMAIL)) $err = 'Email tidak valid.';
            elseif (!$cocok) $err = 'Password salah, email tidak diganti.';
            elseif (q('SELECT id FROM users WHERE email=? AND id<>?', [$e, $uid])->fetch()) $err = 'Email sudah dipakai.';
            else { q('UPDATE users SET email=? WHERE id=?', [$e, $uid]); $ok = 'Email diganti.'; }
        } elseif ($aksi === 'target') {
            $k = (int)($_POST['kalori'] ?? $data['kalori_max']); $a = (float)($_POST['air'] ?? $data['air_max']); $l = (int)($_POST['langkah'] ?? $data['langkah_max']);
            if ($k < 1200 || $k > 6000 || $a < 1 || $a > 6 || $l < 1000 || $l > 50000) $err = 'Target di luar rentang.';
            else { q('REPLACE INTO target (user_id,kalori,air,langkah) VALUES (?,?,?,?)', [$uid, $k, $a, $l]); $ok = 'Target disimpan.'; }
        } elseif ($aksi === 'password') {
            $baru = $_POST['baru'] ?? '';
            if (!$cocok) $err = 'Password lama salah.';
            elseif (strlen($baru) < 8 || $baru !== ($_POST['ulang'] ?? '')) $err = 'Password baru minimal 8 karakter dan harus sama.';
            else { q('UPDATE users SET password=? WHERE id=?', [password_hash($baru, PASSWORD_DEFAULT), $uid]); session_regenerate_id(true); $ok = 'Password diganti.'; }
        } elseif ($aksi === 'memori') {
            q('DELETE FROM memori_ai WHERE user_id=?', [$uid]); $ok = 'Ingatan AI dihapus.';
        } elseif ($aksi === 'akun') {
            if (!$cocok) $err = 'Password salah, akun tidak dihapus.';
            else { q('DELETE FROM users WHERE id=?', [$uid]); $_SESSION = []; session_destroy(); header('Location: register.php'); exit; }
        }
    }
    if ($ok) { $_SESSION['pesan'] = $ok; header('Location: pengaturan.php'); exit; }
    $ok = $_SESSION['pesan'] ?? ''; unset($_SESSION['pesan']);
    $profil = q('SELECT nama,email FROM users WHERE id=?', [$uid])->fetch();
} catch (PDOException $x) {
    error_log($x->getMessage());
    $err = 'Database bermasalah. Sudah import database_pengaturan.sql?';
    $profil = q('SELECT nama,email FROM users WHERE id=?', [$uid])->fetch();
}
$h = fn($s) => htmlspecialchars((string)$s);
$token = '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
function isian($label, $name, $type, $val = '', $extra = 'required') {
    echo "<label>$label<input type=\"$type\" name=\"$name\" value=\"" . htmlspecialchars((string)$val) . "\" $extra></label>";
}
$aksi = $err ? ($_POST['aksi'] ?? '') : '';
// Baris data: nilai tampil dulu, form baru muncul setelah diklik "Ubah"
function buka($label, $nilai, $tombol, $aktif) {
    global $token;
    echo '<details name="ubah"' . ($aktif ? ' open' : '') . '><summary class="data"><span><small>' . $label . '</small><b>' . htmlspecialchars((string)$nilai)
        . '</b></span><em class="ganti">' . $tombol . '</em><em class="batal">Batal</em></summary><form method="post">' . $token;
}
function tutup($aksi) { echo "<button name=\"aksi\" value=\"$aksi\">Simpan</button></form></details>"; }
$inisial = mb_strtoupper(mb_substr($profil['nama'], 0, 1));
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#070B14">
<title>Pengaturan — <?= $h($brand['name']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
<link rel="stylesheet" href="assets/css/pages/pengaturan.css">
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head>
<body><div class="layout">
<?php include __DIR__ . '/includes/layout/sidebar.php'; ?>
<main class="main">
<div class="mobile-only" style="display:none;"><?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?></div>
<div class="container"><div class="set">

<div class="who"><span class="av"><?= $h($inisial) ?></span>
<div><h1><?= $h($profil['nama']) ?></h1><p><?= $h($profil['email']) ?></p></div></div>
<?php if ($ok) echo '<p class="toast" role="status">' . $h($ok) . '</p>'; if ($err) echo '<p class="toast err" role="alert">' . $h($err) . '</p>'; ?>

<section class="blok"><header><h2>Data pribadi</h2><p>Informasi akunmu.</p></header>
<div class="kotak"><?php
buka('Nama', $profil['nama'], 'Ganti nama', $aksi === 'nama');
isian('Nama baru', 'nama', 'text', $profil['nama'], 'maxlength="60" required'); tutup('nama');
buka('Email', $profil['email'], 'Ganti email', $aksi === 'email');
isian('Email baru', 'email', 'email', '', 'required'); isian('Password, untuk konfirmasi', 'password', 'password', '', 'autocomplete="current-password" required'); tutup('email');
?></div></section>

<section class="blok"><header><h2>Target harian</h2><p>Target yang dipakai di ringkasan harianmu.</p></header>
<div class="kotak"><?php foreach ([
    ['Kalori', 'kalori', 'kalori_max', 'kkal', 'min="1200" max="6000"'],
    ['Air minum', 'air', 'air_max', 'liter', 'min="1" max="6" step="0.1"'],
    ['Langkah', 'langkah', 'langkah_max', 'langkah', 'min="1000" max="50000"'],
] as [$label, $k, $maks, $satuan, $batas]) {
    buka($label, fmt_angka($data[$maks]) . " $satuan", 'Ubah', $aksi === 'target' && isset($_POST[$k]));
    isian("Target baru ($satuan)", $k, 'number', $data[$maks], "$batas required"); tutup('target');
} ?></div></section>

<section class="blok"><header><h2>Keamanan</h2><p>Kelola password dan sesi masuk.</p></header>
<div class="kotak"><?php
buka('Password', '••••••••', 'Ganti password', $aksi === 'password');
isian('Password lama', 'password', 'password', '', 'autocomplete="current-password" required');
isian('Password baru (minimal 8 karakter)', 'baru', 'password', '', 'autocomplete="new-password" minlength="8" required');
isian('Ulangi password baru', 'ulang', 'password', '', 'autocomplete="new-password" minlength="8" required'); tutup('password');
?>
<a class="item" href="logout.php"><i data-lucide="log-out"></i>Keluar<i data-lucide="chevron-right" class="ch"></i></a>
</div></section>

<section class="blok"><header><h2>Data AI</h2><p>Asisten hanya mengingat hal penting seperti nama dan keluhan, bukan seluruh percakapan.</p></header>
<div class="kotak"><form method="post" onsubmit="return confirm('Hapus semua ingatan AI?')"><?= $token ?>
<small>Setelah dihapus, asisten tidak lagi mengingat catatan tentangmu. Data kesehatan tidak ikut terhapus.</small>
<button class="bahaya" name="aksi" value="memori">Hapus data AI</button></form></div></section>

<section class="blok"><header><h2>Bantuan dan informasi</h2><p>Aturan layanan, privasi, dan dukungan.</p></header>
<div class="kotak"><?php foreach ([
    ['bantuan.php', 'life-buoy', 'Bantuan dan dukungan'], ['syarat.php', 'file-text', 'Syarat dan Ketentuan'],
    ['privasi.php', 'shield-check', 'Kebijakan Privasi'], ['tentang.php', 'info', 'Tentang MediTrack'],
] as [$url, $ikon, $label]) echo "<a class=\"item\" href=\"$url\"><i data-lucide=\"$ikon\"></i>$label<i data-lucide=\"chevron-right\" class=\"ch\"></i></a>"; ?></div></section>

<section class="blok"><header><h2>Zona berbahaya</h2><p>Tindakan di sini tidak bisa dibatalkan.</p></header>
<div class="kotak merah"><details<?= $aksi === 'akun' ? ' open' : '' ?>><summary><i data-lucide="trash-2"></i>Hapus akun<i data-lucide="chevron-right" class="ch"></i></summary>
<form method="post" onsubmit="return confirm('Hapus akun secara permanen?')"><?= $token ?>
<small>Akun dan seluruh catatanmu dihapus permanen.</small>
<?php isian('Password', 'password', 'password', '', 'autocomplete="current-password" required'); ?>
<button class="bahaya" name="aksi" value="akun">Hapus akun saya</button></form></details></div></section>

</div></div></main></div>
<?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
<?php include __DIR__ . '/includes/components/analisis_card.php'; ?>
<script>lucide.createIcons();
// Lembar bawah (HP): beri judul, tombol Batal, dan tutup saat area gelap diketuk
document.querySelectorAll('.set details').forEach(d => {
    const f = d.querySelector('form');
    const judul = document.createElement('strong');
    judul.className = 'judul-lembar';
    judul.textContent = d.querySelector('.ganti')?.textContent || d.querySelector('summary').textContent.trim();
    const batal = document.createElement('button');
    batal.type = 'button'; batal.className = 'tutup'; batal.textContent = 'Batal';
    batal.onclick = () => d.open = false;
    f.prepend(judul); f.append(batal);
    f.addEventListener('click', e => { if (e.target === f && e.clientY < f.getBoundingClientRect().top) d.open = false; });
});</script>
</body></html>
