
(function() {
    const overlay = document.getElementById('analisisOverlay');
    const fileInput = document.getElementById('analisisFileInput');
    const previewWrap = document.getElementById('analisisPreviewWrap');
    const previewImg = document.getElementById('analisisPreviewImg');
    const previewName = document.getElementById('analisisPreviewName');
    const btnAnalyze = document.getElementById('analisisBtn');
    const loading = document.getElementById('analisisLoading');
    const result = document.getElementById('analisisResult');
    const uploadZone = document.getElementById('analisisUploadZone');

    window.openAnalisisCard = function() {
        if (!overlay) return;
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.closeAnalisisCard = function() {
        if (!overlay) return;
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    };

    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) closeAnalisisCard();
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5 MB.');
                fileInput.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function(ev) {
                previewImg.src = ev.target.result;
                previewName.textContent = file.name;
                previewWrap.classList.add('show');
                btnAnalyze.disabled = false;
                result.classList.remove('show');
            };
            reader.readAsDataURL(file);
        });
    }

    window.removeAnalisisImage = function(e) {
        e.stopPropagation();
        fileInput.value = '';
        previewWrap.classList.remove('show');
        btnAnalyze.disabled = true;
        result.classList.remove('show');
    };

    window.runAnalisis = function() {
        if (!fileInput.files.length) return;
        btnAnalyze.disabled = true;
        loading.classList.add('show');
        result.classList.remove('show');

        setTimeout(() => {
            loading.classList.remove('show');

            const name = (previewName.textContent || '').toLowerCase();
            let dish = 'Makanan campuran';
            let kalori = 320, gula = 8, protein = 14, karbo = 45, lemak = 10;

            if (name.includes('nasi')) { dish = 'Nasi dan lauk'; kalori = 520; gula = 6; protein = 18; karbo = 78; lemak = 12; }
            else if (name.includes('ayam')) { dish = 'Ayam goreng / bakar'; kalori = 380; gula = 4; protein = 30; karbo = 10; lemak = 22; }
            else if (name.includes('mie') || name.includes('mi')) { dish = 'Mie'; kalori = 460; gula = 7; protein = 14; karbo = 65; lemak = 16; }
            else if (name.includes('buah') || name.includes('fruit')) { dish = 'Buah segar'; kalori = 120; gula = 18; protein = 2; karbo = 28; lemak = 1; }
            else if (name.includes('kopi') || name.includes('teh')) { dish = 'Minuman'; kalori = 90; gula = 12; protein = 2; karbo = 18; lemak = 2; }
            else if (name.includes('roti') || name.includes('bread')) { dish = 'Roti'; kalori = 260; gula = 5; protein = 8; karbo = 42; lemak = 7; }

            document.getElementById('analisisDish').textContent = 'Perkiraan: ' + dish;
            document.getElementById('anKalori').textContent = kalori;
            document.getElementById('anGula').textContent = gula;
            document.getElementById('anProtein').textContent = protein;
            document.getElementById('anKarbo').textContent = karbo;
            document.getElementById('anLemak').textContent = lemak;
            document.getElementById('anPorsi').textContent = 1;

            result.classList.add('show');
            btnAnalyze.disabled = false;
        }, 1400);
    };

    window.resetAnalisis = function() {
        result.classList.remove('show');
        btnAnalyze.disabled = false;
    };

    window.saveAnalisisToActivity = function() {
        closeAnalisisCard();
        // Arahkan ke halaman aktivitas setelah disimpan
        window.location.href = 'aktivitas.php';
    };

    if (uploadZone) {
        uploadZone.addEventListener('dragover', e => { e.preventDefault(); uploadZone.classList.add('dragover'); });
        uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));
        uploadZone.addEventListener('drop', e => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            const file = e.dataTransfer.files[0];
            if (file) {
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });
    }
})();
