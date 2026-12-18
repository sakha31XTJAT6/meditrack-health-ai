(() => {
const $ = id => document.getElementById(id);
let titik = [], meter = 0, detikLalu = 0, mulaiPada = 0, watch = null, jalan = false, akhir = null, latar = null, jam, kunci, tersimpan = false;

const detik = () => Math.floor(detikLalu + (jalan ? (Date.now() - mulaiPada) / 1000 : 0));
const waktu = s => (s >= 3600 ? Math.floor(s / 3600) + ':' : '') + String(Math.floor(s / 60) % 60).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
const pace = () => { if (meter < 20) return '--:--'; const p = Math.round(detik() / (meter / 1000)); return Math.floor(p / 60) + ':' + String(p % 60).padStart(2, '0'); };
const jarakM = (a, b) => {
    const r = Math.PI / 180, x = (b.lon - a.lon) * r * Math.cos((a.lat + b.lat) * r / 2), y = (b.lat - a.lat) * r;
    return Math.hypot(x, y) * 6371000;
};

function gambarRute(ctx, x, y, w, h, warna, tebal) {
    if (titik.length < 2) return;
    const k = Math.cos(titik[0].lat * Math.PI / 180);
    const xs = titik.map(p => p.lon * k), ys = titik.map(p => p.lat);
    const minX = Math.min(...xs), maxX = Math.max(...xs), minY = Math.min(...ys), maxY = Math.max(...ys);
    const s = Math.min(w / (maxX - minX || 1e-9), h / (maxY - minY || 1e-9));
    const ox = x + (w - (maxX - minX) * s) / 2, oy = y + (h - (maxY - minY) * s) / 2;
    ctx.strokeStyle = warna; ctx.lineWidth = tebal; ctx.lineCap = ctx.lineJoin = 'round'; ctx.beginPath();
    titik.forEach((p, i) => {
        const px = ox + (xs[i] - minX) * s, py = oy + (maxY - ys[i]) * s;
        i && !p.putus ? ctx.lineTo(px, py) : ctx.moveTo(px, py);
    });
    ctx.stroke();
}

function tampil() {
    $('km').textContent = (meter / 1000).toFixed(2);
    $('waktu').textContent = waktu(detik());
    $('pace').textContent = pace();
    const c = $('rute').getContext('2d');
    c.clearRect(0, 0, 600, 360);
    gambarRute(c, 30, 30, 540, 300, '#FB923C', 7);
}

let putus = false, terakhir = null;
function posisi({ coords }) {
    if (!jalan) return;
    if (coords.accuracy > 30) { $('info').textContent = 'Sinyal GPS lemah, cari tempat terbuka.'; return; }
    const p = { lat: coords.latitude, lon: coords.longitude, t: Date.now(), putus };
    if (terakhir && !putus) {
        const d = jarakM(terakhir, p);
        if (d < 4) return;                                  // getaran GPS
        if (d / ((p.t - terakhir.t) / 1000) > 12) return;   // lompatan tidak wajar
        meter += d;
    }
    putus = false; terakhir = p; titik.push(p);
    $('info').textContent = 'Merekam. Biarkan layar tetap menyala.';
    tampil();
}

async function lanjut() {
    jalan = true; mulaiPada = Date.now(); putus = true;
    watch = navigator.geolocation.watchPosition(posisi, e => {
        $('info').textContent = e.code === 1 ? 'Izin lokasi ditolak. Aktifkan di pengaturan browser.' : 'Mencari sinyal GPS...';
    }, { enableHighAccuracy: true, maximumAge: 0 });
    jam = setInterval(tampil, 1000);
    try { kunci = await navigator.wakeLock?.request('screen'); } catch (e) {}
}
function henti() {
    detikLalu = detik(); jalan = false; clearInterval(jam);
    navigator.geolocation.clearWatch(watch); kunci?.release();
}

$('mulai').onclick = () => {
    if (!navigator.geolocation || !window.isSecureContext) { $('info').textContent = 'GPS butuh HTTPS (atau localhost).'; return; }
    $('mulai').hidden = true; $('jeda').hidden = $('selesai').hidden = false; $('info').textContent = 'Mencari sinyal GPS...';
    lanjut();
};
$('jeda').onclick = () => { jalan ? henti() : lanjut(); $('jeda').textContent = jalan ? 'Jeda' : 'Lanjut'; };
$('selesai').onclick = () => {
    if (jalan) henti();
    akhir = { km: meter / 1000, detik: detik(), pace: pace() };
    $('jeda').hidden = $('selesai').hidden = true; $('hasil').hidden = false; $('info').textContent = 'Lari selesai.';
    tampil(); kartu();
};

function kartu() {
    const c = $('kartu').getContext('2d');
    if (latar) {
        const s = Math.max(1080 / latar.width, 1920 / latar.height);
        c.drawImage(latar, (1080 - latar.width * s) / 2, (1920 - latar.height * s) / 2, latar.width * s, latar.height * s);
    } else {
        const g = c.createLinearGradient(0, 0, 0, 1920); g.addColorStop(0, '#1E3A5F'); g.addColorStop(1, '#070B14');
        c.fillStyle = g; c.fillRect(0, 0, 1080, 1920);
    }
    c.textAlign = 'center'; c.fillStyle = '#fff'; c.shadowColor = 'rgba(0,0,0,.45)'; c.shadowBlur = 14;
    const j = Math.floor(akhir.detik / 3600), m = Math.floor(akhir.detik / 60) % 60;
    [['Jarak', akhir.km.toFixed(2) + ' km'], ['Pace', akhir.pace + ' /km'], ['Waktu', j ? `${j}j ${m}m` : `${m}m ${akhir.detik % 60}d`]].forEach(([l, v], i) => {
        c.font = '500 34px Inter, sans-serif'; c.fillText(l, 540, 190 + i * 165);
        c.font = '700 80px Inter, sans-serif'; c.fillText(v, 540, 275 + i * 165);
    });
    gambarRute(c, 290, 680, 500, 340, '#FB923C', 12);
    c.font = '800 48px Inter, sans-serif'; c.fillText('MEDITRACK', 540, 1120);
    c.shadowBlur = 0;
}
$('foto').onchange = e => {
    const f = e.target.files[0]; if (!f) return;
    const img = new Image();
    img.onload = () => { latar = img; kartu(); URL.revokeObjectURL(img.src); };
    img.src = URL.createObjectURL(f);
};
$('bagikan').onclick = () => $('kartu').toBlob(async blob => {
    const file = new File([blob], 'lari-meditrack.png', { type: 'image/png' });
    if (navigator.canShare?.({ files: [file] })) {
        try { await navigator.share({ files: [file] }); } catch (e) {}
    } else {
        const a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = file.name; a.click();
    }
});
$('simpan').onclick = async () => {
    $('simpan').disabled = true;
    const f = new FormData(); f.append('csrf', CSRF); f.append('jarak', akhir.km.toFixed(2)); f.append('detik', akhir.detik);
    try {
        const d = await (await fetch('lari.php', { method: 'POST', body: f })).json();
        if (!d.ok) throw new Error(d.error);
        tersimpan = true; $('simpan').textContent = 'Tersimpan';
    } catch (x) { $('info').textContent = x.message || 'Gagal menyimpan.'; $('simpan').disabled = false; }
};
$('baru').onclick = () => { if (tersimpan || confirm('Lari ini belum disimpan. Buang?')) { tersimpan = true; location.reload(); } };
addEventListener('beforeunload', e => { if ((jalan || meter > 0) && !tersimpan) e.preventDefault(); });
document.addEventListener('visibilitychange', async () => { if (jalan && !document.hidden) try { kunci = await navigator.wakeLock?.request('screen'); } catch (e) {} });
})();
