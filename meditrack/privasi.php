<?php
define('PUBLIK', true);
require_once __DIR__ . '/includes/config.php';

$lastUpdated = '17 Desember 2026';

$sections = [
    [
        'icon' => 'file-text',
        'title' => '1. Informasi yang Kami Kumpulkan',
        'body' => [
            'Data profil dasar seperti nama, alamat email, dan preferensi bahasa.',
            'Data kesehatan yang kamu masukkan secara manual: aktivitas harian, asupan makanan dan minuman, tanda vital, serta catatan pengukuran.',
            'Foto makanan yang kamu unggah untuk fitur analisis AI. Foto diproses untuk estimasi nutrisi dan tidak digunakan untuk keperluan lain.',
            'Catatan penting dari konsultasi AI, seperti nama, keluhan, kondisi, alergi, obat, tujuan, dan preferensi. Percakapan penuh tidak disimpan di database.',
            'Lokasi (GPS) saat merekam lari, diolah di perangkatmu. Titik rute tidak dikirim atau disimpan di server.',
            'Data teknis perangkat seperti jenis browser, sistem operasi, dan log akses untuk menjaga keamanan layanan.',
        ],
    ],
    [
        'icon' => 'sparkles',
        'title' => '2. Cara Kami Menggunakan Data',
        'body' => [
            'Menampilkan ringkasan kesehatan, tren, dan insight di Dashboard serta halaman Data Kesehatan.',
            'Menghitung estimasi kalori, gula, dan nutrisi dari catatan aktivitas atau foto makanan yang kamu unggah.',
            'Menyusun laporan medis ringkas yang bisa kamu tunjukkan ke tenaga medis.',
            'Meningkatkan kualitas fitur dan akurasi model AI menggunakan data agregat yang telah dianonimkan.',
        ],
    ],
    [
        'icon' => 'shield-check',
        'title' => '3. Penyimpanan & Keamanan Data',
        'body' => [
            'Data disimpan di database server aplikasi. Catatan AI dapat dihapus melalui halaman Pengaturan.',
            'Akses ke data pribadi dibatasi hanya untuk keperluan operasional aplikasi.',
            'Kami tidak menjual data kesehatanmu kepada pihak ketiga.',
            'Kamu dapat meminta penghapusan akun dan seluruh data terkait kapan saja melalui halaman Pengaturan.',
        ],
    ],
    [
        'icon' => 'share-2',
        'title' => '4. Berbagi Data dengan Pihak Ketiga',
        'body' => [
            'Pesan konsultasi, catatan penting, serta teks atau foto yang kamu analisis dikirim ke penyedia AI pihak ketiga untuk diproses.',
            'Kami hanya membagikan data jika diperlukan untuk operasional layanan (misalnya penyedia infrastruktur cloud) dengan perjanjian kerahasiaan.',
            'Data dapat diungkapkan jika diwajibkan oleh hukum atau permintaan resmi dari otoritas berwenang.',
            'Kami tidak membagikan data kesehatan pribadimu untuk iklan atau pemasaran pihak ketiga.',
        ],
    ],
    [
        'icon' => 'user-check',
        'title' => '5. Hak Pengguna',
        'body' => [
            'Meminta salinan data kesehatanmu melalui email dukungan.',
            'Memperbaiki data yang tidak akurat melalui halaman Pengaturan atau Data Kesehatan.',
            'Menarik persetujuan pemrosesan data dan meminta penghapusan akun.',
            'Menghubungi kami untuk pertanyaan seputar privasi melalui email dukungan.',
        ],
    ],
    [
        'icon' => 'alert-triangle',
        'title' => '6. Batasan Layanan AI',
        'body' => [
            'Hasil analisis AI bersifat estimasi dan bukan diagnosis medis.',
            'Keputusan terkait kesehatan tetap harus dikonsultasikan dengan dokter atau tenaga medis berwenang.',
            'Kami terus meningkatkan akurasi model, namun tidak menjamin hasil selalu bebas kesalahan.',
        ],
    ],
    [
        'icon' => 'refresh-cw',
        'title' => '7. Perubahan Kebijakan',
        'body' => [
            'Kebijakan ini dapat diperbarui seiring pengembangan fitur dan perubahan regulasi.',
            'Perubahan penting akan diinformasikan melalui aplikasi atau email terdaftar.',
            'Tanggal pembaruan terakhir selalu tercantum di bagian atas halaman ini.',
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070B14">
    <title>Kebijakan Privasi — <?= htmlspecialchars($brand['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/pages/landing.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="assets/css/pages/privasi.css">
    <link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
</head>
<body class="<?= $akun ? '' : 'publik' ?>">
    <div class="layout">
        <?php $akun ? include __DIR__ . '/includes/layout/sidebar.php' : include __DIR__ . '/includes/layout/publik_nav.php'; ?>

        <main class="main">
            <div class="container">

                <!-- ================= DESKTOP ================= -->
                <div class="desktop-only">
                    <header style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding-top:.5rem;">
                        <div>
                            <p style="margin:0 0 .25rem;font-size:11px;color:#64748B;letter-spacing:.02em;">
                                <?= htmlspecialchars($tanggalFormatted) ?>
                            </p>
                            <h1 style="margin:0;font-size:1.5rem;font-weight:600;letter-spacing:-.02em;color:#fff;">
                                Kebijakan Privasi
                            </h1>
                            <p style="margin:.35rem 0 0;font-size:13px;color:#94A3B8;">
                                Bagaimana MediTrack AI melindungi dan menggunakan datamu.
                            </p>
                        </div>

                        <a href="pengaturan.php"
                           style="display:flex;align-items:center;gap:.65rem;padding:.45rem .8rem .45rem .45rem;border-radius:16px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);text-decoration:none;">
                            <span style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#2dd4bf,#6366f1);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;color:#0F172A;">
                                <?= htmlspecialchars($user['initial']) ?>
                            </span>
                            <span style="display:flex;flex-direction:column;line-height:1.1;">
                                <strong style="font-size:12px;color:#fff;font-weight:600;"><?= htmlspecialchars($user['nama']) ?></strong>
                                <small style="font-size:10px;color:#64748B;"><?= htmlspecialchars($user['plan']) ?></small>
                            </span>
                            <i data-lucide="chevron-down" style="width:14px;height:14px;color:#64748B;"></i>
                        </a>
                    </header>

                    <!-- Hero -->
                    <div class="bubble bubble-accent policy-hero" style="margin-top:1.25rem;">
                        <span class="policy-badge">Privasi & Keamanan Data</span>
                        <h2 class="policy-title">Kami menghargai kepercayaanmu.</h2>
                        <p class="policy-desc">
                            Kebijakan ini menjelaskan data apa yang dikumpulkan MediTrack AI, bagaimana data digunakan,
                            serta hakmu untuk mengakses, memperbaiki, dan menghapus data kesehatan pribadimu.
                        </p>
                        <div style="display:flex;flex-wrap:wrap;gap:.75rem;margin-top:.25rem;">
                            <div style="padding:.5rem .75rem;border-radius:14px;background:rgba(0,0,0,.18);border:1px solid rgba(255,255,255,.06);font-size:11px;color:rgba(204,251,241,.8);">
                                Terakhir diperbarui
                                <strong style="display:block;color:#fff;font-size:12px;margin-top:2px;"><?= $lastUpdated ?></strong>
                            </div>
                            <div style="padding:.5rem .75rem;border-radius:14px;background:rgba(0,0,0,.18);border:1px solid rgba(255,255,255,.06);font-size:11px;color:rgba(204,251,241,.8);">
                                Berlaku untuk
                                <strong style="display:block;color:#fff;font-size:12px;margin-top:2px;">MediTrack AI Web & Mobile</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Sections -->
                    <div style="display:flex;flex-direction:column;gap:1rem;margin-top:1.5rem;">
                        <?php foreach ($sections as $s): ?>
                        <div class="bubble policy-section">
                            <div class="policy-icon">
                                <i data-lucide="<?= $s['icon'] ?>" style="width:17px;height:17px;"></i>
                            </div>
                            <div>
                                <h2><?= htmlspecialchars($s['title']) ?></h2>
                                <ul>
                                    <?php foreach ($s['body'] as $line): ?>
                                    <li><?= htmlspecialchars($line) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Kontak -->
                    <div class="bubble" style="padding:1.25rem;margin-top:1.25rem;">
                        <h2 style="margin:0 0 .35rem;font-size:13px;font-weight:600;color:#fff;">Pertanyaan seputar privasi?</h2>
                        <p style="margin:0 0 .75rem;font-size:11.5px;color:#94A3B8;line-height:1.6;">
                            Hubungi tim kami melalui email di bawah ini. Kami akan merespons permintaan terkait data pribadi
                            sesuai ketentuan yang berlaku.
                        </p>
                        <a href="mailto:dava.putra.5777@gmail.com"
                           style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem .9rem;border-radius:14px;background:rgba(94,234,212,.12);border:1px solid rgba(94,234,212,.25);color:#5EEAD4;font-size:11.5px;font-weight:600;text-decoration:none;">
                            <i data-lucide="mail" style="width:14px;height:14px;"></i>
                            dava.putra.5777@gmail.com
                        </a>
                    </div>
                </div>

                <!-- ================= MOBILE ================= -->
                <div class="mobile-only" style="display:none;">
                    <?php if ($akun) include __DIR__ . '/includes/layout/mobile_appbar.php'; ?>

                    <div class="mobile-feed">

                        <!-- Hero -->
                        <div class="bubble bubble-accent policy-hero">
                            <span class="policy-badge">Privasi & Keamanan Data</span>
                            <h2 class="policy-title">Kami menghargai kepercayaanmu.</h2>
                            <p class="policy-desc">
                                Penjelasan singkat tentang data yang dikumpulkan, cara penggunaan, dan hakmu atas data kesehatan pribadi.
                            </p>
                            <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.25rem;">
                                <div style="padding:.45rem .65rem;border-radius:12px;background:rgba(0,0,0,.18);border:1px solid rgba(255,255,255,.06);font-size:10px;color:rgba(204,251,241,.8);">
                                    Diperbarui
                                    <strong style="display:block;color:#fff;font-size:11px;margin-top:1px;"><?= $lastUpdated ?></strong>
                                </div>
                                <div style="padding:.45rem .65rem;border-radius:12px;background:rgba(0,0,0,.18);border:1px solid rgba(255,255,255,.06);font-size:10px;color:rgba(204,251,241,.8);">
                                    Platform
                                    <strong style="display:block;color:#fff;font-size:11px;margin-top:1px;">Web & Mobile</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Sections -->
                        <div style="display:flex;flex-direction:column;gap:.75rem;">
                            <?php foreach ($sections as $s): ?>
                            <div class="bubble policy-section">
                                <div class="policy-icon" style="width:34px;height:34px;">
                                    <i data-lucide="<?= $s['icon'] ?>" style="width:15px;height:15px;"></i>
                                </div>
                                <div>
                                    <h2 style="font-size:12px;"><?= htmlspecialchars($s['title']) ?></h2>
                                    <ul>
                                        <?php foreach ($s['body'] as $line): ?>
                                        <li style="font-size:10.8px;"><?= htmlspecialchars($line) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Kontak -->
                        <div class="bubble" style="padding:1.15rem;">
                            <h2 style="margin:0 0 .3rem;font-size:12px;font-weight:600;color:#fff;">Pertanyaan seputar privasi?</h2>
                            <p style="margin:0 0 .65rem;font-size:11px;color:#94A3B8;line-height:1.6;">
                                Hubungi kami terkait permintaan data pribadi.
                            </p>
                            <a href="mailto:dava.putra.5777@gmail.com"
                               style="display:inline-flex;align-items:center;gap:.45rem;padding:.55rem .8rem;border-radius:12px;background:rgba(94,234,212,.12);border:1px solid rgba(94,234,212,.25);color:#5EEAD4;font-size:11px;font-weight:600;text-decoration:none;">
                                <i data-lucide="mail" style="width:13px;height:13px;"></i>
                                dava.putra.5777@gmail.com
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

    <?php if ($akun) include __DIR__ . '/includes/layout/mobile_nav.php'; else include __DIR__ . '/includes/layout/publik_footer.php'; ?>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>