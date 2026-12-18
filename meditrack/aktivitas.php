<?php
require_once __DIR__ . '/includes/config.php';

// Data milik user yang login
$w = q('SELECT COALESCE(SUM(jarak),0) j, COALESCE(SUM(menit),0) m, COALESCE(SUM(kalori),0) k FROM aktivitas WHERE user_id=? AND dibuat>=?', [$uid, date('Y-m-d', strtotime('monday this week'))])->fetch();
$weekly = ['distance' => (float)$w['j'], 'duration' => (int)$w['m'], 'calories' => (int)$w['k'], 'elevation' => 0];
$challenges = [
    ['title' => 'Lari 20 km minggu ini', 'progress' => $weekly['distance'], 'target' => 20, 'unit' => 'km'],
    ['title' => 'Aktif 150 menit', 'progress' => $weekly['duration'], 'target' => 150, 'unit' => 'mnt'],
];
$feed = [];
foreach (q('SELECT * FROM aktivitas WHERE user_id=? ORDER BY dibuat DESC LIMIT 20', [$uid]) as $r) {
    $p = $r['jarak'] > 0 ? (int)round($r['menit'] * 60 / $r['jarak']) : 0;
    $feed[] = [
        'id' => 'act-' . $r['id'], 'user' => $user['nama'], 'initial' => $user['initial'],
        'time' => date('d/m/Y H:i', strtotime($r['dibuat'])), 'title' => $r['judul'], 'location' => $r['lokasi'],
        'type' => 'Run', 'distance' => (float)$r['jarak'], 'pace' => sprintf("%d'%02d\"", intdiv($p, 60), $p % 60),
        'duration' => $r['menit'] . ':00', 'calories' => (int)$r['kalori'], 'elevation' => 0,
        'route' => '', 'start' => [30, 140], 'finish' => [330, 70],
    ];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#070B14">
    <title>Aktivitas — <?= htmlspecialchars($brand['name']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <link rel="stylesheet" href="assets/css/pages/aktivitas.css">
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
                                Aktivitas
                            </h1>
                            <p style="margin:.35rem 0 0;font-size:13px;color:#94A3B8;">
                                Semua rute dan aktivitasmu tersimpan di sini.
                            </p>
                        </div>

                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <a href="lari.php"
                               style="padding:.6rem 1rem;border-radius:16px;background:#5EEAD4;border:none;color:#0F172A;font-size:12px;font-weight:600;display:flex;align-items:center;gap:.5rem;text-decoration:none;">
                                <i data-lucide="plus" style="width:14px;height:14px;"></i> Rekam Aktivitas
                            </a>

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
                        </div>
                    </header>

                    <!-- Weekly summary -->
                    <div class="bubble bubble-accent" style="margin-top:1.25rem;padding:1.5rem;display:grid;grid-template-columns:1.2fr 1fr;gap:1.5rem;align-items:center;">
                        <div>
                            <p style="margin:0;font-size:11px;color:rgba(153,246,228,.8);text-transform:uppercase;letter-spacing:.08em;">Ringkasan Minggu Ini</p>
                            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;margin-top:1rem;">
                                <div>
                                    <span style="font-size:10px;color:rgba(204,251,241,.6);">Jarak</span>
                                    <strong style="display:block;font-size:1.25rem;color:#fff;"><?= $weekly['distance'] ?> km</strong>
                                </div>
                                <div>
                                    <span style="font-size:10px;color:rgba(204,251,241,.6);">Durasi</span>
                                    <strong style="display:block;font-size:1.25rem;color:#fff;"><?= $weekly['duration'] ?> mnt</strong>
                                </div>
                                <div>
                                    <span style="font-size:10px;color:rgba(204,251,241,.6);">Kalori</span>
                                    <strong style="display:block;font-size:1.25rem;color:#fff;"><?= number_format($weekly['calories'],0,',','.') ?></strong>
                                </div>
                                <div>
                                    <span style="font-size:10px;color:rgba(204,251,241,.6);">Elevasi</span>
                                    <strong style="display:block;font-size:1.25rem;color:#fff;"><?= $weekly['elevation'] ?> m</strong>
                                </div>
                            </div>
                            <div style="margin-top:1.25rem;display:flex;flex-direction:column;gap:.6rem;">
                                <?php foreach ($challenges as $c): $p = pct($c['progress'], $c['target']); ?>
                                <div>
                                    <div style="display:flex;justify-content:space-between;font-size:11px;color:rgba(204,251,241,.8);margin-bottom:.3rem;">
                                        <span><?= htmlspecialchars($c['title']) ?></span>
                                        <span style="color:#fff;font-weight:500;"><?= $c['progress'] ?> / <?= $c['target'] ?> <?= $c['unit'] ?></span>
                                    </div>
                                    <div style="width:100%;height:5px;background:rgba(0,0,0,.3);border-radius:99px;overflow:hidden;">
                                        <div style="height:100%;width:<?= $p ?>%;background:linear-gradient(90deg,#5EEAD4,#A7F3D0);border-radius:99px;"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div>
                            <p style="margin:0 0 .25rem;font-size:11px;color:rgba(153,246,228,.8);">Aktivitas 7 Hari</p>
                            <div class="weekly-chart">
                                <?php
                                $days = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
                                $bars = [30, 55, 20, 75, 40, 90, 60];
                                foreach ($days as $i => $d): ?>
                                <div class="weekly-bar">
                                    <div class="weekly-bar-track">
                                        <div class="weekly-bar-fill" style="height:<?= $bars[$i] ?>%;"></div>
                                    </div>
                                    <span><?= $d ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Mulai Lari -->
                    <div class="bubble run-card">
                        <div class="run-card-left">
                            <div class="run-card-icon">
                                <i data-lucide="footprints" style="width:24px;height:24px;"></i>
                            </div>
                            <div>
                                <h2 class="run-card-title">Mulai Lari</h2>
                                <p class="run-card-sub">Rekam rute lari dengan GPS, lihat pace, jarak, dan elevasi secara real-time.</p>
                                <div class="run-card-meta">
                                    <span class="run-chip"><i data-lucide="map-pin" style="width:10px;height:10px;"></i> GPS aktif</span>
                                    <span class="run-chip"><i data-lucide="timer" style="width:10px;height:10px;"></i> Pace real-time</span>
                                    <span class="run-chip"><i data-lucide="route" style="width:10px;height:10px;"></i> Peta rute</span>
                                </div>
                            </div>
                        </div>
                        <a href="lari.php" class="run-card-cta">
                            <i data-lucide="play" style="width:14px;height:14px;"></i>
                            Mulai Lari
                        </a>
                    </div>

                    <h2 style="margin:1.5rem 0 .75rem;font-size:1.05rem;color:#fff;font-weight:600;">Riwayat aktivitasmu</h2>

                    <!-- Feed -->
                    <div style="display:flex;flex-direction:column;gap:1.25rem;">
                        <?php if (!$feed): ?><div class="bubble" style="padding:2rem;text-align:center;color:#94A3B8;">Belum ada aktivitas. <a href="lari.php" style="color:#5EEAD4">Rekam lari pertamamu</a>.</div><?php endif; ?>
                        <?php foreach ($feed as $f): ?>
                        <div class="bubble feed-card">
                            <div class="feed-head">
                                <div class="feed-avatar"><?= htmlspecialchars($f['initial']) ?></div>
                                <div class="feed-user">
                                    <strong><?= htmlspecialchars($f['user']) ?></strong>
                                    <span><?= htmlspecialchars($f['time']) ?></span>
                                </div>
                                <span class="feed-type-badge"><?= htmlspecialchars($f['type']) ?></span>
                            </div>
                            <h2 class="feed-title"><?= htmlspecialchars($f['title']) ?></h2>
                            <p class="feed-location">
                                <i data-lucide="map-pin" style="width:12px;height:12px;"></i>
                                <?= htmlspecialchars($f['location']) ?>
                            </p>
                            <div class="feed-stats">
                                <div class="feed-stat">
                                    <span>Jarak</span>
                                    <strong><?= $f['distance'] ?> km</strong>
                                </div>
                                <div class="feed-stat">
                                    <span>Pace</span>
                                    <strong><?= htmlspecialchars($f['pace']) ?></strong>
                                </div>
                                <div class="feed-stat">
                                    <span>Durasi</span>
                                    <strong><?= htmlspecialchars($f['duration']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- ================= MOBILE ================= -->
                <div class="mobile-only" style="display:none;">
                    <?php include __DIR__ . '/includes/layout/mobile_appbar.php'; ?>

                    <div class="mobile-feed">
                        <!-- Weekly summary compact -->
                        <div class="bubble bubble-accent" style="padding:1.15rem;">
                            <p style="margin:0;font-size:10px;color:rgba(153,246,228,.8);text-transform:uppercase;letter-spacing:.08em;">Minggu Ini</p>
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.5rem;margin-top:.75rem;">
                                <div>
                                    <span style="font-size:9px;color:rgba(204,251,241,.6);">Jarak</span>
                                    <strong style="display:block;font-size:1.1rem;color:#fff;"><?= $weekly['distance'] ?> km</strong>
                                </div>
                                <div>
                                    <span style="font-size:9px;color:rgba(204,251,241,.6);">Durasi</span>
                                    <strong style="display:block;font-size:1.1rem;color:#fff;"><?= $weekly['duration'] ?> mnt</strong>
                                </div>
                                <div>
                                    <span style="font-size:9px;color:rgba(204,251,241,.6);">Kalori</span>
                                    <strong style="display:block;font-size:1.1rem;color:#fff;"><?= number_format($weekly['calories'],0,',','.') ?></strong>
                                </div>
                            </div>
                            <div style="margin-top:1rem;display:flex;flex-direction:column;gap:.5rem;">
                                <?php foreach ($challenges as $c): $p = pct($c['progress'], $c['target']); ?>
                                <div>
                                    <div style="display:flex;justify-content:space-between;font-size:10px;color:rgba(204,251,241,.8);margin-bottom:.25rem;">
                                        <span><?= htmlspecialchars($c['title']) ?></span>
                                        <span style="color:#fff;font-weight:500;"><?= $c['progress'] ?>/<?= $c['target'] ?> <?= $c['unit'] ?></span>
                                    </div>
                                    <div style="width:100%;height:4px;background:rgba(0,0,0,.3);border-radius:99px;overflow:hidden;">
                                        <div style="height:100%;width:<?= $p ?>%;background:linear-gradient(90deg,#5EEAD4,#A7F3D0);border-radius:99px;"></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Kartu Mulai Lari (mobile) -->
                        <div class="bubble run-card">
                            <div class="run-card-left">
                                <div class="run-card-icon">
                                    <i data-lucide="footprints" style="width:22px;height:22px;"></i>
                                </div>
                                <div>
                                    <h2 class="run-card-title">Mulai Lari</h2>
                                    <p class="run-card-sub">Rekam rute lari dengan GPS dan pantau pace secara real-time.</p>
                                    <div class="run-card-meta">
                                        <span class="run-chip"><i data-lucide="map-pin" style="width:10px;height:10px;"></i> GPS</span>
                                        <span class="run-chip"><i data-lucide="timer" style="width:10px;height:10px;"></i> Pace</span>
                                    </div>
                                </div>
                            </div>
                            <a href="lari.php" class="run-card-cta">
                                <i data-lucide="play" style="width:14px;height:14px;"></i>
                                Mulai Lari
                            </a>
                        </div>

                        <h2 style="margin:0;font-size:.95rem;color:#fff;font-weight:600;">Riwayat aktivitasmu</h2>

                        <!-- Feed cards -->
                        <?php if (!$feed): ?><div class="bubble" style="padding:2rem;text-align:center;color:#94A3B8;">Belum ada aktivitas. <a href="lari.php" style="color:#5EEAD4">Rekam lari pertamamu</a>.</div><?php endif; ?>
                        <?php foreach ($feed as $f): ?>
                        <div class="bubble feed-card">
                            <div class="feed-head">
                                <div class="feed-avatar"><?= htmlspecialchars($f['initial']) ?></div>
                                <div class="feed-user">
                                    <strong><?= htmlspecialchars($f['user']) ?></strong>
                                    <span><?= htmlspecialchars($f['time']) ?></span>
                                </div>
                                <span class="feed-type-badge"><?= htmlspecialchars($f['type']) ?></span>
                            </div>
                            <h2 class="feed-title"><?= htmlspecialchars($f['title']) ?></h2>
                            <p class="feed-location">
                                <i data-lucide="map-pin" style="width:11px;height:11px;"></i>
                                <?= htmlspecialchars($f['location']) ?>
                            </p>
                            <div class="feed-stats">
                                <div class="feed-stat">
                                    <span>Jarak</span>
                                    <strong><?= $f['distance'] ?> km</strong>
                                </div>
                                <div class="feed-stat">
                                    <span>Pace</span>
                                    <strong><?= htmlspecialchars($f['pace']) ?></strong>
                                </div>
                                <div class="feed-stat">
                                    <span>Durasi</span>
                                    <strong><?= htmlspecialchars($f['duration']) ?></strong>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <?php include __DIR__ . '/includes/layout/mobile_nav.php'; ?>
    <?php include __DIR__ . '/includes/components/analisis_card.php'; ?>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>