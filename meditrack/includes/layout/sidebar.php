<?php
$current = basename($_SERVER['PHP_SELF']);
// Halaman turunan ikut menyorot menu induknya
$aktif = $current === 'lari.php' ? 'aktivitas.php' : $current;

// 'file' => null berarti halamannya belum dibuat
$grupMenu = [
    'Menu' => [
        ['file' => 'dashboard.php', 'label' => 'Ringkasan',        'icon' => 'layout-grid'],
        ['file' => 'aktivitas.php', 'label' => 'Aktivitas & Rute', 'icon' => 'book-open'],
        ['file' => 'kesehatan.php', 'label' => 'Data Kesehatan',   'icon' => 'heart-pulse'],
        ['file' => '#analisis',     'label' => 'Analisis Makanan', 'icon' => 'scan-face'],
        ['file' => null,            'label' => 'Laporan Medis',    'icon' => 'file-text'],
    ],
    'Lainnya' => [
        ['file' => 'konsultasi.php', 'label' => 'Konsultasi',        'icon' => 'message-circle'],
        ['file' => 'pengaturan.php', 'label' => 'Pengaturan',        'icon' => 'settings'],
        ['file' => 'tentang.php',    'label' => 'Tentang',           'icon' => 'info'],
        ['file' => 'bantuan.php',    'label' => 'Pusat Bantuan',     'icon' => 'life-buoy'],
        ['file' => 'privasi.php',    'label' => 'Kebijakan Privasi', 'icon' => 'shield-check'],
    ],
];
?>
<aside class="sidebar desktop-only">
    <a class="side-brand" href="dashboard.php">
        <span class="side-logo"><i data-lucide="activity"></i></span>
        <span>
            <strong><?= htmlspecialchars($brand['name']) ?></strong>
            <small><?= htmlspecialchars($brand['tagline']) ?></small>
        </span>
    </a>

    <a class="side-cta" href="catat.php"><i data-lucide="plus"></i> Catat Baru</a>

    <nav class="side-nav" aria-label="Menu utama">
        <?php foreach ($grupMenu as $judul => $items): ?>
        <p class="side-title"><?= $judul ?></p>
        <?php foreach ($items as $menuItem): ?>
            <?php if ($menuItem['file'] === null): ?>
            <span class="side-link is-soon">
                <i data-lucide="<?= $menuItem['icon'] ?>"></i>
                <?= htmlspecialchars($menuItem['label']) ?>
                <em>Segera</em>
            </span>
            <?php elseif ($menuItem['file'] === '#analisis'): ?>
            <a class="side-link" href="#"<?= $current === 'catat.php' ? ' aria-current="page"' : '' ?>
               onclick="event.preventDefault(); if (window.openAnalisisCard) { openAnalisisCard(); } else { location.href = 'dashboard.php'; }">
                <i data-lucide="<?= $menuItem['icon'] ?>"></i>
                <?= htmlspecialchars($menuItem['label']) ?>
            </a>
            <?php else: ?>
            <a class="side-link" href="<?= $menuItem['file'] ?>"<?= $aktif === $menuItem['file'] ? ' aria-current="page"' : '' ?>>
                <i data-lucide="<?= $menuItem['icon'] ?>"></i>
                <?= htmlspecialchars($menuItem['label']) ?>
            </a>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="side-user">
        <span class="side-avatar"><?= htmlspecialchars($user['initial']) ?></span>
        <span>
            <strong><?= htmlspecialchars($user['nama']) ?></strong>
            <small><?= htmlspecialchars($user['plan']) ?></small>
        </span>
        <a class="side-out" href="logout.php" title="Keluar" aria-label="Keluar"><i data-lucide="log-out"></i></a>
    </div>
</aside>
