<header style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:1rem;padding-top:.5rem;">
    <div>
        <p style="margin:0 0 .25rem;font-size:11px;color:#64748B;letter-spacing:.02em;">
            <?= htmlspecialchars($tanggalFormatted) ?>
        </p>
        <h1 style="margin:0;font-size:1.5rem;font-weight:600;letter-spacing:-.02em;color:#fff;">
            Ringkasan Harian
        </h1>
        <p style="margin:.35rem 0 0;font-size:13px;color:#94A3B8;">
            Catatan tersimpan otomatis. Tidak ada aktivitas menunggu verifikasi.
        </p>
    </div>

    <div style="display:flex;align-items:center;gap:.6rem;" class="desktop-only">
        <button onclick="location.href='catat.php'" style="padding:.6rem 1rem;border-radius:16px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:#E2E8F0;font-size:12px;font-weight:500;display:flex;align-items:center;gap:.5rem;cursor:pointer;">
            <i data-lucide="camera" style="width:14px;height:14px;color:#5EEAD4;"></i> Analisis Foto
        </button>
        <button onclick="location.href='catat.php'" style="padding:.6rem 1rem;border-radius:16px;background:#5EEAD4;border:none;color:#0F172A;font-size:12px;font-weight:600;display:flex;align-items:center;gap:.5rem;cursor:pointer;box-shadow:0 8px 24px -8px rgba(94,234,212,.35);">
            <i data-lucide="plus" style="width:14px;height:14px;"></i> Catat Baru
        </button>
    </div>
</header>

<!-- Mobile action bar (berbeda dari desktop) -->
<div class="mobile-only" style="display:none;gap:.6rem;margin-top:.75rem;">
    <button onclick="location.href='catat.php'" style="flex:1;padding:.75rem;border-radius:16px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:#E2E8F0;font-size:12px;font-weight:500;display:flex;align-items:center;justify-content:center;gap:.4rem;">
        <i data-lucide="camera" style="width:14px;height:14px;color:#5EEAD4;"></i> Foto
    </button>
    <button onclick="location.href='catat.php'" style="flex:1;padding:.75rem;border-radius:16px;background:#5EEAD4;border:none;color:#0F172A;font-size:12px;font-weight:600;display:flex;align-items:center;justify-content:center;gap:.4rem;">
        <i data-lucide="plus" style="width:14px;height:14px;"></i> Catat
    </button>
</div>