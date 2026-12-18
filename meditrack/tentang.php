<?php
define('PUBLIK', true);
require_once __DIR__ . '/includes/config.php';

$appVersion = '1.0.7';
$buildDate  = '17 Desember 2026';

$aiCapabilities = [
    [
        'icon' => 'sparkles',
        'title' => 'Analisis Makanan dari Foto',
        'desc' => 'Mendeteksi jenis makanan dan estimasi kandungan nutrisi dari foto yang kamu unggah.',
    ],
    [
        'icon' => 'activity',
        'title' => 'Ringkasan Tren Kesehatan',
        'desc' => 'Menyusun insight otomatis dari data vital dan aktivitas harianmu.',
    ],
    [
        'icon' => 'shield-check',
        'title' => 'Privasi Data',
        'desc' => 'Data kesehatan diproses secara aman dan tidak dibagikan tanpa izin.',
    ],
];

$team = [
    [
        'name' => 'Dava Putra Pradana Wibowo',
        'role' => 'Full Stack Developer',
        'initial' => 'DP',
        'color' => 'linear-gradient(135deg,#2dd4bf,#6366f1)',
    ],
    [
        'name' => 'Sakha Aryasatya Wahyudi',
        'role' => 'UI/UX Designer',
        'initial' => 'SA',
        'color' => 'linear-gradient(135deg,#f472b6,#8b5cf6)',
    ],
    [
        'name' => 'M. Ikhsan Hafiz',
        'role' => 'Data Analyst',
        'initial' => 'IH',
        'color' => 'linear-gradient(135deg,#fbbf24,#f97316)',
    ],
];

$supportedBy = [
    'name' => 'Universitas Bina Sarana Informatika',
    'role' => 'Supported by',
    'initial' => 'UBSI',
    'color' => 'linear-gradient(135deg,#38bdf8,#2dd4bf)',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070B14">
    <title>Tentang <?= htmlspecialchars($brand['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/pages/landing.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="assets/css/pages/tentang.css">
    <link rel="stylesheet" href="assets/css/desktop.css" media="screen and (min-width: 769px)">
</head>
<body class="<?= $akun ? '' : 'publik' ?>">
    <div class="layout">
        <?php $akun ? include __DIR__ . '/includes/layout/sidebar.php' : include __DIR__ . '/includes/layout/publik_nav.php'; ?>

        <main class="main">
            <div class="container">

                <!-- DESKTOP -->
                <div class="desktop-only">
                    <header style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding-top:.5rem;">
                        <div>
                            <p style="margin:0 0 .25rem;font-size:11px;color:#64748B;letter-spacing:.02em;">
                                <?= htmlspecialchars($tanggalFormatted) ?>
                            </p>
                            <h1 style="margin:0;font-size:1.5rem;font-weight:600;letter-spacing:-.02em;color:#fff;">
                                Tentang <?= htmlspecialchars($brand['name']) ?>
                            </h1>
                            <p style="margin:.35rem 0 0;font-size:13px;color:#94A3B8;">
                                Informasi aplikasi, teknologi AI, dan tim pengembang.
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
                    <div class="bubble bubble-accent about-hero" style="margin-top:1.25rem;">
                        <span class="about-badge">Smart Health Monitoring</span>
                        <h2 class="about-title">
                            MediTrack AI membantu kamu memahami tubuh sendiri.
                        </h2>
                        <p class="about-desc">
                            MediTrack AI adalah aplikasi pemantauan kesehatan pribadi yang menggabungkan pencatatan aktivitas harian,
                            analisis makanan berbasis AI, pemantauan tanda vital, dan laporan kesehatan yang mudah dipahami.
                            Semua data dirancang agar bisa diakses cepat, aman, dan tidak membingungkan.
                        </p>
                        <div class="about-meta">
                            <div class="about-meta-item">Versi Aplikasi <strong><?= $appVersion ?></strong></div>
                            <div class="about-meta-item">Rilis <strong><?= $buildDate ?></strong></div>
                            <div class="about-meta-item">Platform <strong>Web & Mobile</strong></div>
                        </div>
                    </div>

                    <!-- Fitur Utama -->
                    <div style="margin-top:1.5rem;">
                        <h2 style="margin:0 0 .25rem;font-size:14px;font-weight:600;color:#fff;">Fitur Utama</h2>
                        <p style="margin:0;font-size:12px;color:#64748B;">Yang bisa kamu lakukan di MediTrack AI.</p>

                        <div class="feature-grid">
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="layout-grid" style="width:18px;height:18px;"></i></div>
                                <h3>Dashboard Harian</h3>
                                <p>Ringkasan gula, kalori, langkah, air minum, dan target nutrisi dalam satu tampilan.</p>
                            </div>
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="book-open" style="width:18px;height:18px;"></i></div>
                                <h3>Aktivitas & Feed</h3>
                                <p>Catat olahraga, lihat feed aktivitas, tantangan mingguan, dan interaksi sosial.</p>
                            </div>
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="heart-pulse" style="width:18px;height:18px;"></i></div>
                                <h3>Data Kesehatan</h3>
                                <p>Pantau tekanan darah, detak jantung, SpO₂, suhu tubuh, dan tren vital harian.</p>
                            </div>
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="scan-face" style="width:18px;height:18px;"></i></div>
                                <h3>Analisis Makanan</h3>
                                <p>Unggah foto makanan untuk estimasi kandungan kalori dan nutrisi secara otomatis.</p>
                            </div>
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="file-text" style="width:18px;height:18px;"></i></div>
                                <h3>Laporan Medis</h3>
                                <p>Rangkuman data kesehatan yang siap ditunjukkan ke dokter atau tenaga medis.</p>
                            </div>
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="message-circle" style="width:18px;height:18px;"></i></div>
                                <h3>Konsultasi</h3>
                                <p>Tanya jawab seputar kesehatan dan kebiasaan sehat langsung dari aplikasi.</p>
                            </div>
                        </div>
                    </div>

                    <!-- AI Info -->
                    <div style="margin-top:1.75rem;">
                        <h2 style="margin:0 0 .25rem;font-size:14px;font-weight:600;color:#fff;">Informasi AI</h2>
                        <p style="margin:0 0 1rem;font-size:12px;color:#64748B;">Bagaimana MediTrack AI memakai teknologi AI secara bertanggung jawab.</p>

                        <div class="feature-grid">
                            <?php foreach ($aiCapabilities as $ai): ?>
                            <div class="bubble feature-card">
                                <div class="feature-icon"><i data-lucide="<?= $ai['icon'] ?>" style="width:18px;height:18px;"></i></div>
                                <h3><?= htmlspecialchars($ai['title']) ?></h3>
                                <p><?= htmlspecialchars($ai['desc']) ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="bubble" style="padding:1.15rem;margin-top:1rem;">
                            <p style="margin:0;font-size:11.5px;color:#94A3B8;line-height:1.6;">
                                <strong style="color:#fff;">Catatan penting:</strong>
                                Hasil analisis AI bersifat estimasi dan bukan pengganti diagnosis medis profesional.
                                Selalu konsultasikan kondisi kesehatanmu dengan dokter atau tenaga medis berwenang.
                            </p>
                        </div>
                    </div>

                    <!-- Tim Pengembang -->
                    <div style="margin-top:1.75rem;">
                        <h2 style="margin:0 0 .25rem;font-size:14px;font-weight:600;color:#fff;">Tim Pengembang</h2>
                        <p style="margin:0;font-size:12px;color:#64748B;">Orang-orang di balik MediTrack AI.</p>

                        <div class="team-grid">
                            <?php foreach ($team as $t): ?>
                            <div class="bubble team-card">
                                <div class="team-avatar" style="background:<?= $t['color'] ?>;">
                                    <?= htmlspecialchars($t['initial']) ?>
                                </div>
                                <div>
                                    <strong><?= htmlspecialchars($t['name']) ?></strong>
                                    <span><?= htmlspecialchars($t['role']) ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Supported by -->
                        <div class="bubble bubble-accent support-card">
                            <div class="support-avatar" style="background:<?= $supportedBy['color'] ?>;">
                                <?= htmlspecialchars($supportedBy['initial']) ?>
                            </div>
                            <div>
                                <span style="display:block;font-size:10px;text-transform:uppercase;letter-spacing:.06em;color:rgba(153,246,228,.8);margin-bottom:2px;">
                                    <?= htmlspecialchars($supportedBy['role']) ?>
                                </span>
                                <strong><?= htmlspecialchars($supportedBy['name']) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MOBILE -->
                <div class="mobile-only" style="display:none;">
                    <?php if ($akun) include __DIR__ . '/includes/layout/mobile_appbar.php'; ?>

                    <div class="mobile-feed">

                        <!-- Hero -->
                        <div class="bubble bubble-accent about-hero">
                            <span class="about-badge">Smart Health Monitoring</span>
                            <h2 class="about-title">
                                MediTrack AI membantu kamu memahami tubuh sendiri.
                            </h2>
                            <p class="about-desc">
                                Aplikasi pemantauan kesehatan pribadi yang menggabungkan pencatatan aktivitas,
                                analisis makanan AI, pemantauan vital, dan laporan yang mudah dipahami.
                            </p>
                            <div class="about-meta">
                                <div class="about-meta-item">Versi <strong><?= $appVersion ?></strong></div>
                                <div class="about-meta-item">Rilis <strong><?= $buildDate ?></strong></div>
                            </div>
                        </div>

                        <!-- Fitur -->
                        <div>
                            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Fitur Utama</p>
                            <div style="display:flex;flex-direction:column;gap:.75rem;">
                                <div class="bubble feature-card">
                                    <div class="feature-icon"><i data-lucide="layout-grid" style="width:18px;height:18px;"></i></div>
                                    <h3>Dashboard Harian</h3>
                                    <p>Ringkasan gula, kalori, langkah, air minum, dan nutrisi.</p>
                                </div>
                                <div class="bubble feature-card">
                                    <div class="feature-icon"><i data-lucide="book-open" style="width:18px;height:18px;"></i></div>
                                    <h3>Aktivitas & Feed</h3>
                                    <p>Catat olahraga dan lihat feed aktivitas serta tantangan mingguan.</p>
                                </div>
                                <div class="bubble feature-card">
                                    <div class="feature-icon"><i data-lucide="heart-pulse" style="width:18px;height:18px;"></i></div>
                                    <h3>Data Kesehatan</h3>
                                    <p>Pantau tensi, detak jantung, SpO₂, suhu, dan tren vital.</p>
                                </div>
                                <div class="bubble feature-card">
                                    <div class="feature-icon"><i data-lucide="scan-face" style="width:18px;height:18px;"></i></div>
                                    <h3>Analisis Makanan</h3>
                                    <p>Unggah foto makanan untuk estimasi kalori dan nutrisi.</p>
                                </div>
                            </div>
                        </div>

                        <!-- AI Info -->
                        <div>
                            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Informasi AI</p>
                            <div style="display:flex;flex-direction:column;gap:.75rem;">
                                <?php foreach ($aiCapabilities as $ai): ?>
                                <div class="bubble feature-card">
                                    <div class="feature-icon"><i data-lucide="<?= $ai['icon'] ?>" style="width:18px;height:18px;"></i></div>
                                    <h3><?= htmlspecialchars($ai['title']) ?></h3>
                                    <p><?= htmlspecialchars($ai['desc']) ?></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Tim -->
                        <div>
                            <p style="margin:0 0 .5rem;font-size:10px;color:#64748B;text-transform:uppercase;letter-spacing:.08em;">Tim Pengembang</p>
                            <div style="display:flex;flex-direction:column;gap:.75rem;">
                                <?php foreach ($team as $t): ?>
                                <div class="bubble team-card">
                                    <div class="team-avatar" style="background:<?= $t['color'] ?>;">
                                        <?= htmlspecialchars($t['initial']) ?>
                                    </div>
                                    <div>
                                        <strong><?= htmlspecialchars($t['name']) ?></strong>
                                        <span><?= htmlspecialchars($t['role']) ?></span>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Supported by -->
                            <div class="bubble bubble-accent support-card">
                                <div class="support-avatar" style="background:<?= $supportedBy['color'] ?>;">
                                    <?= htmlspecialchars($supportedBy['initial']) ?>
                                </div>
                                <div>
                                    <span style="display:block;font-size:9.5px;text-transform:uppercase;letter-spacing:.06em;color:rgba(153,246,228,.8);margin-bottom:2px;">
                                        <?= htmlspecialchars($supportedBy['role']) ?>
                                    </span>
                                    <strong style="font-size:12px;"><?= htmlspecialchars($supportedBy['name']) ?></strong>
                                </div>
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div class="bubble" style="padding:1.15rem;">
                            <p style="margin:0;font-size:11px;color:#94A3B8;line-height:1.6;">
                                <strong style="color:#fff;">Catatan:</strong>
                                Hasil analisis AI bersifat estimasi, bukan diagnosis medis. Konsultasikan dengan dokter untuk keputusan kesehatan.
                            </p>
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