
(function() {
    const openBtn = document.getElementById('openSettingsSheet');
    const closeBtn = document.getElementById('closeSettingsSheet');
    const sheet = document.getElementById('settingsSheet');
    const overlay = document.getElementById('settingsOverlay');

    function openSheet() {
        if (!sheet || !overlay) return;
        sheet.style.transform = 'translateY(0)';
        overlay.style.opacity = '1';
        overlay.style.pointerEvents = 'auto';
        document.body.style.overflow = 'hidden';
    }
    function closeSheet() {
        if (!sheet || !overlay) return;
        sheet.style.transform = 'translateY(100%)';
        overlay.style.opacity = '0';
        overlay.style.pointerEvents = 'none';
        document.body.style.overflow = '';
    }

    if (openBtn) openBtn.addEventListener('click', function(e) { e.preventDefault(); openSheet(); });
    if (closeBtn) closeBtn.addEventListener('click', closeSheet);
    if (overlay) overlay.addEventListener('click', closeSheet);

    // Transisi halus saat pindah halaman (kecuali link #)
    document.querySelectorAll('a[href$=".php"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
            e.preventDefault();
            document.body.style.transition = 'opacity .18s ease';
            document.body.style.opacity = '0';
            setTimeout(function() { window.location.href = link.href; }, 160);
        });
    });
})();
