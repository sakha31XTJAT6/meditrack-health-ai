<?php
require_once __DIR__ . '/includes/config.php';

// ====== DATA DUMMY FAQ ======
$categories = [
    ['icon' => 'layout-grid', 'label' => 'Dashboard',      'desc' => 'Ringkasan, target, dan pemantauan gula.'],
    ['icon' => 'book-open',   'label' => 'Aktivitas',      'desc' => 'Mencatat olahraga dan feed aktivitas.'],
    ['icon' => 'heart-pulse', 'label' => 'Data Kesehatan', 'desc' => 'Tanda vital dan riwayat pengukuran.'],
    ['icon' => 'scan-face',   'label' => 'Analisis AI',    'desc' => 'Scan makanan, akurasi, dan estimasi nutrisi.'],
];

$faqs = [
    [
        'q' => 'Bagaimana cara mencatat makanan harian?',
        'a' => 'Buka halaman Aktivitas atau Dashboard, lalu pilih tombol Catat Baru. Kamu bisa mengetik nama makanan atau mengunggah foto untuk dianalisis AI.',
    ],
    [
        'q' => 'Apakah hasil analisis AI bisa dijadikan diagnosis medis?',
        'a' => 'Tidak. Hasil analisis AI hanya estimasi untuk membantu pemantauan harian. Untuk diagnosis atau keputusan medis, selalu konsultasikan dengan dokter.',
    ],
    [
        'q' => 'Bagaimana cara menambahkan pengukuran tekanan darah?',
        'a' => 'Buka halaman Data Kesehatan, lalu klik tombol Tambah Pengukuran (desktop) atau ikon tambah di kanan atas (mobile). Isi jenis metrik, nilai, dan waktu pengukuran.',
    ],
    [
        'q' => 'Apakah data kesehatan saya aman?',
        'a' => 'Data disimpan dengan akses terbatas dan tidak dibagikan tanpa izin. Kamu bisa membaca detailnya di halaman Kebijakan Privasi.',
    ],
    [
        'q' => 'Kenapa grafik tren saya kosong?',
        'a' => 'Grafik membutuhkan minimal satu catatan dalam rentang waktu yang dipilih. Mulai catat aktivitas atau pengukuran agar grafik terisi.',
    ],
    [
        'q' => 'Bagaimana cara mengubah target kalori atau air minum?',
        'a' => 'Target harian dapat diubah melalui halaman Pengaturan. Nilai default mengikuti acuan umum, bukan target medis pribadi.',
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070B14">
    <title>Pusat Bantuan — <?= htmlspecialchars($brand['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="assets/css/pages/bantuan.css">
    <link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
</head>
<body>
    <div class="layout">
        <?php include __DIR__ . '/includes/layout/sidebar.php'; ?>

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
                                Pusat Bantuan
                            </h1>
                            <p style="margin:.35rem 0 0;font-size:13px;color:#94A3B8;">
                                Panduan penggunaan dan jawaban pertanyaan umum.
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

                    <!-- Search -->
                    <div class="bubble bubble-accent" style="padding:1.25rem;margin-top:1.25rem;">
                        <h2 style="margin:0 0 .35rem;font-size:14px;font-weight:600;color:#fff;">
                            Ada yang bisa kami bantu?
                        </h2>
                        <p style="margin:0 0 .9rem;font-size:12px;color:rgba(204,251,241,.8);">
                            Cari panduan, atau pilih kategori di bawah.
                        </p>
                        <div class="help-search">
                            <i data-lucide="search" style="width:16px;height:16px;color:#5EEAD4;"></i>
                            <input type="text" placeholder="Cari bantuan, misal: catat makanan, tekanan darah...">
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div style="margin-top:1.5rem;">
                        <h2 style="margin:0 0 .25rem;font-size:14px;font-weight:600;color:#fff;">Kategori</h2>
                        <p style="margin:0;font-size:12px;color:#64748B;">Pilih topik yang paling sesuai.</p>

                        <div class="cat-grid">
                            <?php foreach ($categories as $c): ?>
                            <a href="#" class="bubble cat-card">
                                <div class="cat-icon">
                                    <i data-lucide="<?= $c['icon'] ?>" style="width:17px;height:17px;"></i>
                                </div>
                                <strong><?= htmlspecialchars($c['label']) ?></strong>
                                <span><?= htmlspecialchars($c['desc']) ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- FAQ -->
                    <div style="margin-top:1.75rem;">
                        <h2 style="margin:0 0 .25rem;font-size:14px;font-weight:600;color:#fff;">Pertanyaan Umum</h2>
                        <p style="margin:0 0 1rem;font-size:12px;color:#64748B;">Jawaban singkat untuk pertanyaan yang sering muncul.</p>

                        <div style="display:flex;flex-direction:column;gap:.6rem;">
                            <?php foreach ($faqs as $f): ?>
                            <details class="faq-item">
                                <summary>
                                    <span><?= htmlspecialchars($f['q']) ?></span>
                                    <i data-lucide="chevron-down" class="chev"></i>
                                </summary>
                                <p><?= htmlspecialchars($f['a']) ?></p>
                            </details>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Kontak -->
                    <div style="margin-top:1.75rem;">
                        <h2 style="margin:0 0 .25rem;font-size:14px;font-weight:600;color:#fff;">Butuh Bantuan Lain?</h2>
                        <p style="margin:0 0 1rem;font-size:12px;color:#64748B;">Tim kami siap membantu jika pertanyaanmu belum terjawab.</p>

                        <div class="bubble contact-card">
                            <a href="mailto:dava.putra.5777@gmail.com" class="contact-row">
                                <span class="c-icon"><i data-lucide="mail" style="width:15px;height:15px;"></i></span>
                                <span style="flex:1;">
                                    <strong>Email Dukungan</strong>
                                    <span>dava.putra.5777@gmail.com</span>
                                </span>
                                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#475569;"></i>
                            </a>
                            <a href="#" class="contact-row">
                                <span class="c-icon"><i data-lucide="message-circle" style="width:15px;height:15px;"></i></span>
                                <span style="flex:1;">
                                    <strong>Konsultasi dalam Aplikasi</strong>
                                    <span>Buka menu Konsultasi</span>
                                </span>
                                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#475569;"></i>
                            </a>
                            <a href="#" class="contact-row">
                                <span class="c-icon"><i data-lucide="life-buoy" style="width:15px;height:15px;"></i></span>
                                <span style="flex:1;">
                                    <strong>Laporkan Masalah</strong>
                                    <span>Kirim laporan bug atau kendala teknis</span>
                                </span>
                                <i data-lucide="chevron-right" style="width:16px;height:16px;color:#475569;"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- ================= MOBILE ================= -->
                <div class="mobile-only" style="display:none;">
                    <?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?>

                    <div class="mobile-feed">

                        <!-- Search -->
                        <div class="bubble bubble-accent" style="padding:1.15rem;">
                            <h2 style="margin:0 0 .3rem;font-size:13px;font-weight:600;color:#fff;">
                                Ada yang bisa kami bantu?
                            </h2>
                            <p style="margin:0 0 .75rem;font-size:11px;color:rgba(204,251,241,.8);">
                                Cari panduan atau pilih kategori.
                            </p>
                            <div class="help-search">
                                <i data-lucide="search" style="width:15px;height:15px;color:#5EEAD4;"></i>
                                <input type="text" placeholder="Cari bantuan...">
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Kategori</p>
                            <div class="cat-grid">
                                <?php foreach ($categories as $c): ?>
                                <a href="#" class="bubble cat-card" style="padding:.9rem;">
                                    <div class="cat-icon" style="width:32px;height:32px;">
                                        <i data-lucide="<?= $c['icon'] ?>" style="width:15px;height:15px;"></i>
                                    </div>
                                    <strong style="font-size:11.5px;"><?= htmlspecialchars($c['label']) ?></strong>
                                    <span style="font-size:10px;"><?= htmlspecialchars($c['desc']) ?></span>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- FAQ -->
                        <div>
                            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Pertanyaan Umum</p>
                            <div style="display:flex;flex-direction:column;gap:.5rem;">
                                <?php foreach ($faqs as $f): ?>
                                <details class="faq-item">
                                    <summary style="padding:.8rem .9rem;font-size:11.5px;">
                                        <span><?= htmlspecialchars($f['q']) ?></span>
                                        <i data-lucide="chevron-down" class="chev"></i>
                                    </summary>
                                    <p style="padding:0 .9rem .85rem;font-size:11px;"><?= htmlspecialchars($f['a']) ?></p>
                                </details>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Kontak -->
                        <div>
                            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Butuh Bantuan Lain?</p>
                            <div class="bubble contact-card" style="padding:1rem;">
                                <a href="mailto:dava.putra.5777@gmail.com" class="contact-row">
                                    <span class="c-icon"><i data-lucide="mail" style="width:14px;height:14px;"></i></span>
                                    <span style="flex:1;">
                                        <strong style="font-size:11.5px;">Email Dukungan</strong>
                                        <span style="font-size:10px;">dava.putra.5777@gmail.com</span>
                                    </span>
                                    <i data-lucide="chevron-right" style="width:15px;height:15px;color:#475569;"></i>
                                </a>
                                <a href="#" class="contact-row">
                                    <span class="c-icon"><i data-lucide="message-circle" style="width:14px;height:14px;"></i></span>
                                    <span style="flex:1;">
                                        <strong style="font-size:11.5px;">Konsultasi dalam Aplikasi</strong>
                                        <span style="font-size:10px;">Buka menu Konsultasi</span>
                                    </span>
                                    <i data-lucide="chevron-right" style="width:15px;height:15px;color:#475569;"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

    <?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>