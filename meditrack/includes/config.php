<?php
session_start();

$brand = [
    'name'    => 'MediTrack AI',
    'tagline' => 'Smart Health Monitoring',
];

date_default_timezone_set('Asia/Jakarta');
require_once __DIR__ . '/db.php';
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
function cek_csrf() {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) { http_response_code(403); exit('Sesi berakhir, muat ulang halaman.'); }
}
$uid = $_SESSION['user_id'] ?? 0;
$akun = $uid ? q('SELECT nama FROM users WHERE id=?', [$uid])->fetch() : null;
if (!$akun && !defined('PUBLIK')) { header('Location: login.php'); exit; }
$nama = $akun['nama'] ?? '';
$user = ['nama' => $nama, 'initial' => mb_strtoupper(mb_substr($nama, 0, 1)), 'plan' => 'Akun Pribadi'];

$tanggal = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
$hariMap = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$bulanMap = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
];

$tanggalFormatted = $hariMap[$tanggal->format('l')] . ', ' .
                    $tanggal->format('j') . ' ' .
                    $bulanMap[(int)$tanggal->format('n')] . ' ' .
                    $tanggal->format('Y');

$data = [
    'gula_sdt'      => 0,
    'gula_max'      => 12.5,
    'kalori'        => 0,
    'kalori_max'    => 2000,
    'langkah'       => 0,
    'langkah_max'   => 10000,
    'air'           => 0,
    'air_max'       => 2.5,
    'protein'       => 0, 'protein_max' => 75,
    'karbo'         => 0, 'karbo_max'   => 250,
    'lemak'         => 0, 'lemak_max'   => 75,
    'gula_gram'     => 0, 'gula_gram_max' => 50,
    'aktivitas'     => [],
];

// Target pribadi (bila sudah diatur)
try {
    $t = q('SELECT kalori,air,langkah FROM target WHERE user_id=?', [$uid])->fetch();
    if ($t) { $data['kalori_max'] = (int)$t['kalori']; $data['air_max'] = (float)$t['air']; $data['langkah_max'] = (int)$t['langkah']; }
} catch (PDOException $x) { error_log($x->getMessage()); }

// Total hari ini milik user yang login
$total = [];
foreach (q('SELECT jenis, SUM(nilai) t FROM catatan WHERE user_id=? AND dibuat>=? GROUP BY jenis', [$uid, date('Y-m-d')]) as $r) $total[$r['jenis']] = (float)$r['t'];
foreach (['kalori','langkah','air','protein','karbo','lemak'] as $k) $data[$k] = $total[$k] ?? 0;
$data['gula_gram'] = $total['gula'] ?? 0;
$data['gula_sdt'] = round($data['gula_gram'] / 4, 1);

// Aktivitas hari ini (maksimal 3 terbaru)
$data['aktivitas'] = q('SELECT judul, jarak, menit, kalori, dibuat FROM aktivitas WHERE user_id=? AND dibuat>=? ORDER BY dibuat DESC, id DESC LIMIT 3', [$uid, date('Y-m-d')])->fetchAll();

// Kalori 7 hari terakhir
$grafik = [];
$namaHari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
for ($i = 6; $i >= 0; $i--) {
    $t = strtotime("-$i day");
    $grafik[date('Y-m-d', $t)] = ['hari' => $namaHari[date('w', $t)], 'kalori' => 0];
}
foreach (q('SELECT DATE(dibuat) d, SUM(nilai) t FROM catatan WHERE user_id=? AND jenis=? AND dibuat>=? GROUP BY DATE(dibuat)', [$uid, 'kalori', array_key_first($grafik)]) as $r) $grafik[$r['d']]['kalori'] = (float)$r['t'];

// Format angka Indonesia: 1500 -> 1.500, 2.5 -> 2,5
function fmt_angka($n) {
    return rtrim(rtrim(number_format((float)$n, 2, ',', '.'), '0'), ',');
}

function pct($val, $max) {
    if ($max <= 0) return 0;
    return min(100, round(($val / $max) * 100));
}