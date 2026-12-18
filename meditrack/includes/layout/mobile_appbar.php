<?php
$current = basename($_SERVER['PHP_SELF']);

$titles = [
    'pengaturan.php' => ['title' => 'Pengaturan', 'sub' => 'Akun & data', 'icon' => 'settings'],
    'dashboard.php' => ['title' => 'Ringkasan Harian', 'sub' => 'Pantau kesehatanmu', 'icon' => 'activity'],
    'aktivitas.php' => ['title' => 'Aktivitas',        'sub' => 'Feed & Statistik',   'icon' => 'activity'],
    'kesehatan.php' => ['title' => 'Data Kesehatan',   'sub' => 'Vital & Tren',       'icon' => 'heart-pulse'],
    'analisis.php'  => ['title' => 'Analisis Makanan', 'sub' => 'Scan & deteksi',     'icon' => 'camera'],
];

$page = $titles[$current] ?? ['title' => $brand['name'], 'sub' => $brand['tagline'], 'icon' => 'activity'];
?>

<div class="app-bar mobile-only"
     style="display:flex !important; flex-direction:row !important; align-items:center !important; justify-content:space-between !important; width:100% !important; position:sticky !important; top:0 !important; z-index:40 !important; padding:.75rem 1rem calc(.75rem + env(safe-area-inset-top)) !important; background:rgba(7,11,20,.82) !important; backdrop-filter:blur(20px) !important; -webkit-backdrop-filter:blur(20px) !important; border-bottom:1px solid rgba(255,255,255,.07) !important;">

    <div style="display:flex !important; align-items:center !important; gap:.6rem !important; min-width:0;">
        <div style="width:32px !important; height:32px !important; border-radius:11px !important; background:rgba(45,212,191,.18) !important; border:1px solid rgba(94,234,212,.35) !important; display:flex !important; align-items:center !important; justify-content:center !important; color:#5EEAD4 !important; flex-shrink:0 !important;">
            <i data-lucide="<?= $page['icon'] ?>" style="width:16px !important; height:16px !important;"></i>
        </div>
        <div style="display:flex !important; flex-direction:column !important; line-height:1.1 !important; min-width:0 !important;">
            <strong style="font-size:13px !important; color:#fff !important; font-weight:600 !important; white-space:nowrap !important; overflow:hidden !important; text-overflow:ellipsis !important;">
                <?= htmlspecialchars($page['title']) ?>
            </strong>
            <span style="font-size:9px !important; color:#64748B !important; letter-spacing:.04em !important; white-space:nowrap !important; overflow:hidden !important; text-overflow:ellipsis !important;">
                <?= htmlspecialchars($page['sub']) ?>
            </span>
        </div>
    </div>

    <div style="display:flex !important; align-items:center !important; gap:.5rem !important; flex-shrink:0 !important;">
        <a href="notifikasi.php" aria-label="Notifikasi"
           style="width:36px !important; height:36px !important; border-radius:12px !important; background:rgba(255,255,255,.05) !important; border:1px solid rgba(255,255,255,.09) !important; display:flex !important; align-items:center !important; justify-content:center !important; color:#CBD5E1 !important; text-decoration:none !important;">
            <i data-lucide="bell" style="width:16px !important; height:16px !important;"></i>
        </a>
        <a href="pengaturan.php" aria-label="Profil"
           style="width:36px !important; height:36px !important; border-radius:11px !important; background:rgba(255,255,255,.05) !important; border:1px solid rgba(255,255,255,.09) !important; display:flex !important; align-items:center !important; justify-content:center !important; font-weight:700 !important; font-size:12px !important; color:#5EEAD4 !important; text-decoration:none !important;">
            <?= htmlspecialchars($user['initial']) ?>
        </a>
    </div>
</div>