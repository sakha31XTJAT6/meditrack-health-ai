<?php
$current = basename($_SERVER['PHP_SELF']);
$isDash = ($current === 'dashboard.php');
$isAkt  = ($current === 'aktivitas.php');
$isKes  = ($current === 'kesehatan.php');
?>
<div class="mobile-nav-wrap">

<nav class="mobile-nav mobile-only" id="mobileNav"
     style="display:flex !important; flex-direction:row !important; align-items:center !important; justify-content:space-around !important; flex-wrap:nowrap !important; overflow:visible !important; position:fixed !important; bottom:0 !important; left:0 !important; right:0 !important; height:68px !important; width:100% !important; padding:0 .25rem calc(.4rem + env(safe-area-inset-bottom)) !important; z-index:9999 !important; background:rgba(7,11,20,.92) !important; border-top:1px solid rgba(255,255,255,.08) !important; backdrop-filter:blur(24px); -webkit-backdrop-filter:blur(24px);">

    <!-- 1. Dashboard -->
    <a href="dashboard.php" class="nav-tab <?= $isDash ? 'active' : '' ?>"
       style="flex:1 1 0 !important; max-width:20% !important; display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; gap:3px !important; font-size:9px !important; color:<?= $isDash ? '#5EEAD4' : '#64748B' ?> !important; text-decoration:none !important; padding:.35rem 0 .55rem !important;">
        <i data-lucide="layout-grid" style="width:20px !important; height:20px !important;"></i>
        <span style="font-size:9px !important; line-height:1 !important;">Dashboard</span>
    </a>

    <!-- 2. Aktivitas -->
    <a href="aktivitas.php" class="nav-tab <?= $isAkt ? 'active' : '' ?>"
       style="flex:1 1 0 !important; max-width:20% !important; display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; gap:3px !important; font-size:9px !important; color:<?= $isAkt ? '#5EEAD4' : '#64748B' ?> !important; text-decoration:none !important; padding:.35rem 0 .55rem !important;">
        <i data-lucide="book-open" style="width:20px !important; height:20px !important;"></i>
        <span style="font-size:9px !important; line-height:1 !important;">Aktivitas</span>
    </a>

    <!-- 3. Analisis (TENGAH, bulat menonjol, membuka card overlay) -->
    <a href="javascript:void(0)" onclick="if(window.openAnalisisCard){openAnalisisCard();} return false;" class="nav-tab nav-center" aria-label="Analisis"
       style="flex:1 1 0 !important; max-width:20% !important; display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:flex-end !important; font-size:9px !important; color:#5EEAD4 !important; text-decoration:none !important; position:relative !important; overflow:visible !important; padding-bottom:.55rem !important;">
        <span class="center-circle"
              style="position:absolute !important; top:-26px !important; left:50% !important; transform:translateX(-50%) !important; width:54px !important; height:54px !important; border-radius:50% !important; background:linear-gradient(135deg,#2dd4bf 0%,#14b8a6 60%,#0d9488 100%) !important; display:flex !important; align-items:center !important; justify-content:center !important; color:#0F172A !important; box-shadow:0 10px 24px -6px rgba(45,212,191,.55), 0 0 0 5px rgba(7,11,20,.92), inset 0 1px 1px rgba(255,255,255,.4) !important; z-index:2 !important;">
            <i data-lucide="camera" style="width:24px !important; height:24px !important;"></i>
        </span>
        <span style="font-size:9px !important; line-height:1 !important; margin-top:28px !important; color:#5EEAD4 !important; font-weight:600 !important;">Analisis</span>
    </a>

    <!-- 4. Kesehatan -->
    <a href="kesehatan.php" class="nav-tab <?= $isKes ? 'active' : '' ?>"
       style="flex:1 1 0 !important; max-width:20% !important; display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; gap:3px !important; font-size:9px !important; color:<?= $isKes ? '#5EEAD4' : '#64748B' ?> !important; text-decoration:none !important; padding:.35rem 0 .55rem !important;">
        <i data-lucide="heart-pulse" style="width:20px !important; height:20px !important;"></i>
        <span style="font-size:9px !important; line-height:1 !important;">Kesehatan</span>
    </a>

    <!-- 5. Pengaturan -->
    <a href="#" class="nav-tab" id="openSettingsSheet"
       style="flex:1 1 0 !important; max-width:20% !important; display:flex !important; flex-direction:column !important; align-items:center !important; justify-content:center !important; gap:3px !important; font-size:9px !important; color:#64748B !important; text-decoration:none !important; padding:.35rem 0 .55rem !important;">
        <i data-lucide="settings" style="width:20px !important; height:20px !important;"></i>
        <span style="font-size:9px !important; line-height:1 !important;">Pengaturan</span>
    </a>
</nav>

<!-- Bottom sheet Pengaturan -->
<div class="sheet-overlay mobile-only" id="settingsOverlay"
     style="position:fixed !important; inset:0 !important; background:rgba(0,0,0,.55) !important; backdrop-filter:blur(4px) !important; -webkit-backdrop-filter:blur(4px) !important; opacity:0; pointer-events:none; transition:opacity .25s ease; z-index:100000 !important;"></div>

<div class="bottom-sheet mobile-only" id="settingsSheet" role="dialog" aria-modal="true" aria-label="Pengaturan"
     style="position:fixed !important; left:0 !important; right:0 !important; bottom:0 !important; width:100% !important; background:#0B1220 !important; border-top-left-radius:24px !important; border-top-right-radius:24px !important; border-top:1px solid rgba(255,255,255,.08) !important; padding:.65rem 1rem calc(1rem + env(safe-area-inset-bottom)) !important; transform:translateY(100%) !important; transition:transform .3s cubic-bezier(.2,.9,.3,1.1) !important; z-index:100001 !important; max-height:80vh !important; overflow-y:auto !important; box-shadow:0 -20px 40px -10px rgba(0,0,0,.6) !important;">

    <div style="width:42px; height:4px; border-radius:99px; background:rgba(255,255,255,.18); margin:.25rem auto .75rem;"></div>

    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.75rem;">
        <h3 style="margin:0; font-size:14px; font-weight:600; color:#fff;">Pengaturan</h3>
        <button id="closeSettingsSheet" aria-label="Tutup"
                style="width:30px; height:30px; border-radius:10px; background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.08); color:#CBD5E1; display:flex; align-items:center; justify-content:center;">
            <i data-lucide="x" style="width:14px; height:14px;"></i>
        </button>
    </div>

    <div style="display:flex; flex-direction:column; gap:.5rem;">

        <a href="pengaturan.php" style="display:flex; align-items:center; gap:.75rem; padding:.75rem; border-radius:16px; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); text-decoration:none; color:#E2E8F0;">
            <span style="width:36px; height:36px; border-radius:12px; background:rgba(45,212,191,.12); border:1px solid rgba(94,234,212,.25); color:#5EEAD4; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i data-lucide="user-round" style="width:16px; height:16px;"></i>
            </span>
            <span style="flex:1; min-width:0; display:flex; flex-direction:column;">
                <strong style="font-size:12.5px; font-weight:600; color:#fff;">Profil &amp; Akun</strong>
                <small style="font-size:10.5px; color:#64748B; margin-top:2px;">Data pribadi, target, dan data AI</small>
            </span>
            <i data-lucide="chevron-right" style="width:16px; height:16px; color:#475569; flex-shrink:0;"></i>
        </a>

        <a href="tentang.php" style="display:flex; align-items:center; gap:.75rem; padding:.75rem; border-radius:16px; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); text-decoration:none; color:#E2E8F0;">
            <span style="width:36px; height:36px; border-radius:12px; background:rgba(45,212,191,.12); border:1px solid rgba(94,234,212,.25); color:#5EEAD4; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i data-lucide="info" style="width:16px; height:16px;"></i>
            </span>
            <span style="flex:1; min-width:0; display:flex; flex-direction:column;">
                <strong style="font-size:12.5px; font-weight:600; color:#fff;">Tentang MediTrack AI</strong>
                <small style="font-size:10.5px; color:#64748B; margin-top:2px;">Versi, informasi aplikasi, dan teknologi AI</small>
            </span>
            <i data-lucide="chevron-right" style="width:16px; height:16px; color:#475569; flex-shrink:0;"></i>
        </a>

        <a href="bantuan.php" style="display:flex; align-items:center; gap:.75rem; padding:.75rem; border-radius:16px; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); text-decoration:none; color:#E2E8F0;">
            <span style="width:36px; height:36px; border-radius:12px; background:rgba(45,212,191,.12); border:1px solid rgba(94,234,212,.25); color:#5EEAD4; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i data-lucide="life-buoy" style="width:16px; height:16px;"></i>
            </span>
            <span style="flex:1; min-width:0; display:flex; flex-direction:column;">
                <strong style="font-size:12.5px; font-weight:600; color:#fff;">Pusat Bantuan</strong>
                <small style="font-size:10.5px; color:#64748B; margin-top:2px;">Panduan penggunaan dan FAQ</small>
            </span>
            <i data-lucide="chevron-right" style="width:16px; height:16px; color:#475569; flex-shrink:0;"></i>
        </a>

        <a href="privasi.php" style="display:flex; align-items:center; gap:.75rem; padding:.75rem; border-radius:16px; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); text-decoration:none; color:#E2E8F0;">
            <span style="width:36px; height:36px; border-radius:12px; background:rgba(45,212,191,.12); border:1px solid rgba(94,234,212,.25); color:#5EEAD4; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i data-lucide="shield-check" style="width:16px; height:16px;"></i>
            </span>
            <span style="flex:1; min-width:0; display:flex; flex-direction:column;">
                <strong style="font-size:12.5px; font-weight:600; color:#fff;">Kebijakan Privasi</strong>
                <small style="font-size:10.5px; color:#64748B; margin-top:2px;">Cara kami melindungi data kesehatanmu</small>
            </span>
            <i data-lucide="chevron-right" style="width:16px; height:16px; color:#475569; flex-shrink:0;"></i>
        </a>

        <a href="syarat.php" style="display:flex; align-items:center; gap:.75rem; padding:.75rem; border-radius:16px; background:rgba(255,255,255,.03); border:1px solid rgba(255,255,255,.06); text-decoration:none; color:#E2E8F0;">
            <span style="width:36px; height:36px; border-radius:12px; background:rgba(45,212,191,.12); border:1px solid rgba(94,234,212,.25); color:#5EEAD4; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                <i data-lucide="file-text" style="width:16px; height:16px;"></i>
            </span>
            <span style="flex:1; min-width:0; display:flex; flex-direction:column;">
                <strong style="font-size:12.5px; font-weight:600; color:#fff;">Syarat & Ketentuan</strong>
                <small style="font-size:10.5px; color:#64748B; margin-top:2px;">Aturan penggunaan layanan MediTrack AI</small>
            </span>
            <i data-lucide="chevron-right" style="width:16px; height:16px; color:#475569; flex-shrink:0;"></i>
        </a>

    </div>
</div>

<script src="assets/js/components/mobile_nav.js"></script>
</div>
