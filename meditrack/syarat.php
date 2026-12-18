<?php
define('PUBLIK', true);
require __DIR__ . '/includes/config.php';
$isi = [
    'Layanan' => 'MediTrack AI membantu mencatat dan memantau kebiasaan sehat. Ini bukan alat medis, dan jawaban AI bukan diagnosis atau resep.',
    'Keadaan darurat' => 'Jangan mengandalkan aplikasi ini saat darurat. Segera ke IGD atau hubungi 119.',
    'Akun' => 'Isi data dengan benar, jaga kerahasiaan password, dan jangan memakai akun orang lain.',
    'Penggunaan' => 'Dilarang merusak layanan, mengakses data pengguna lain, atau mengunggah konten yang melanggar hukum.',
    'Fitur AI' => 'Teks dan foto yang kamu kirim diproses oleh penyedia AI pihak ketiga. Hasilnya berupa perkiraan dan bisa keliru.',
    'Rekam lari' => 'Fitur ini memakai lokasi (GPS) perangkatmu selama perekaman. Jarak, pace, dan kalori adalah perkiraan. Tetap perhatikan sekitar dan hentikan bila merasa tidak sehat.',
    'Berbagi' => 'Kartu lari dibuat di perangkatmu. Kamu bertanggung jawab atas foto yang dipakai, termasuk izin orang yang tampak di dalamnya. Gambar rute dapat memperlihatkan pola lokasimu, jadi bagikan dengan bijak.',
    'Ingatan AI' => 'Asisten menyimpan hal penting seperti nama dan keluhan agar jawabannya relevan. Kamu bisa menghapusnya di Pengaturan.',
    'Kontak' => 'Pertanyaan dan dukungan: dava.putra.5777@gmail.com',
    'Penghentian' => 'Kamu bisa menghapus akun kapan saja melalui Pengaturan.',
    'Perubahan' => 'Syarat ini dapat diperbarui. Tanggal pembaruan: 17 Desember 2026.',
];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Syarat &amp; Ketentuan — MediTrack AI</title>
<link rel="stylesheet" href="assets/css/style.css"><link rel="stylesheet" href="assets/css/pages/landing.css"><script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script></head>
<body class="publik"><?php include __DIR__ . '/includes/layout/publik_nav.php'; ?><main style="max-width:680px;margin:0 auto;padding:1.5rem 1rem 3rem;color:#CBD5E1;line-height:1.7">
<h1 style="color:#fff">Syarat &amp; Ketentuan</h1>
<?php foreach ($isi as $j => $t) echo "<h2 style=\"color:#fff;font-size:15px\">$j</h2><p>$t</p>"; ?>
</main><?php include __DIR__ . '/includes/layout/publik_footer.php'; ?></body></html>
