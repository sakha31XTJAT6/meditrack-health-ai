const $ = id => document.getElementById(id);
const LABEL = { kalori: 'Kalori', protein: 'Protein (g)', karbo: 'Karbo (g)', lemak: 'Lemak (g)', gula: 'Gula (g)', air: 'Air (L)', langkah: 'Langkah', menit: 'Menit', jarak: 'Jarak (km)' };
let items = [], gambar = '';

async function kirim(data) {
    const f = new FormData();
    Object.entries({ csrf: CSRF, ...data }).forEach(([k, v]) => f.append(k, v));
    const r = await fetch('api_catat.php', { method: 'POST', body: f });
    const j = await r.json().catch(() => ({ error: 'Server bermasalah.' }));
    if (j.error) throw new Error(j.error);
    return j;
}
async function jalankan(tombol, kerja) {
    tombol.disabled = true;
    try { await kerja(); } catch (e) { $('pesan').textContent = e.message; }
    tombol.disabled = false;
}

// Foto diperkecil di browser (maks 1024 px, hemat kuota token AI) agar cepat dikirim tapi tetap detail
$('foto').onchange = async e => {
    gambar = '';
    $('pratinjau').hidden = true;
    if (!e.target.files[0]) return;
    try {
        const img = await createImageBitmap(e.target.files[0]);
        const s = Math.min(1, 1024 / Math.max(img.width, img.height));
        const c = document.createElement('canvas');
        c.width = img.width * s; c.height = img.height * s;
        c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
        gambar = c.toDataURL('image/jpeg', 0.85);
        $('pratinjau').src = gambar;
        $('pratinjau').hidden = false;
        $('analisis').click();
    } catch { $('pesan').textContent = 'Format foto tidak didukung. Coba JPG atau PNG.'; }
};

const zona = $('zona');
zona.ondragover = e => { e.preventDefault(); zona.classList.add('seret'); };
zona.ondragleave = () => zona.classList.remove('seret');
zona.ondrop = e => {
    e.preventDefault(); zona.classList.remove('seret');
    $('foto').files = e.dataTransfer.files;
    $('foto').onchange({ target: $('foto') });
};
document.querySelectorAll('[data-contoh]').forEach(b => b.onclick = () => {
    $('teks').value = [$('teks').value.trim(), b.dataset.contoh].filter(Boolean).join(', ');
    $('teks').focus();
});

// Hitung ulang satu item memakai nama yang benar, foto tetap dipakai untuk menaksir porsi
async function koreksi(i, nama) {
    $('pesan').textContent = 'Menghitung ulang…';
    const h = await kirim({ aksi: 'analisis', teks: 'Makanan ini adalah ' + nama + '. Hitung gizinya sesuai porsi yang terlihat.', gambar });
    if (!h.items.length) throw new Error(h.keterangan || 'Tidak bisa dihitung ulang.');
    items.splice(i, 1, ...h.items.map(x => ({ ...x, keyakinan: 1, alternatif: [] })));
    tampil();
    $('pesan').textContent = 'Sudah dihitung ulang. Cek lalu simpan.';
}

function tampil() {
    $('hasil').replaceChildren(...items.map((it, i) => {
        const kotak = document.createElement('fieldset');
        const judul = document.createElement('legend');
        judul.textContent = it.nama + (it.porsi ? ' (' + it.porsi + ')' : '');
        kotak.append(judul);
        const nm = document.createElement('label'), ni = document.createElement('input');
        ni.type = 'text'; ni.maxLength = 100; ni.value = it.nama; ni.oninput = () => it.nama = ni.value;
        nm.append('Nama', ni); kotak.append(nm);
        const ulang = document.createElement('button');
        ulang.type = 'button'; ulang.textContent = 'Hitung ulang dengan nama ini';
        ulang.onclick = () => jalankan(ulang, () => koreksi(i, ni.value.trim() || it.nama));
        kotak.append(ulang);
        (it.alternatif || []).slice(0, 2).forEach(a => {
            const c = document.createElement('button');
            c.type = 'button'; c.textContent = 'Mungkin: ' + a;
            c.onclick = () => jalankan(c, () => koreksi(i, a));
            kotak.append(c);
        });
        Object.keys(LABEL).filter(k => Number(it[k]) > 0).forEach(k => {
            const l = document.createElement('label'), inp = document.createElement('input');
            inp.type = 'number'; inp.min = 0; inp.step = 'any'; inp.value = it[k];
            inp.oninput = () => it[k] = inp.value;
            l.append(LABEL[k], inp); kotak.append(l);
        });
        const buang = document.createElement('button');
        buang.textContent = 'Buang';
        buang.onclick = () => { items.splice(i, 1); tampil(); };
        kotak.append(buang);
        return kotak;
    }));
    $('simpan').hidden = !items.length;
}

$('analisis').onclick = () => jalankan($('analisis'), async () => {
    const teks = $('teks').value.trim();
    if (!teks && !gambar) throw new Error('Tulis sesuatu atau pilih foto dulu.');
    $('pesan').textContent = 'Menganalisis…';
    const hasil = await kirim({ aksi: 'analisis', teks, gambar });
    items = hasil.items;
    tampil();
    $('pesan').textContent = items.length ? (items.some(x => Number(x.keyakinan) < 0.7) ? 'Saya kurang yakin dengan nama makanannya. Cek nama, pilih alternatif, atau koreksi lalu hitung ulang.' : 'Angka ini perkiraan AI. Cek lalu simpan.') : hasil.keterangan || 'Maaf, tidak ada makanan atau aktivitas yang dikenali.';
});
$('simpan').onclick = () => jalankan($('simpan'), async () => {
    await kirim({ aksi: 'simpan', items: JSON.stringify(items) });
    location.reload();
});
document.querySelectorAll('[data-cepat],[data-ulang],[data-hapus]').forEach(b => b.onclick = () => jalankan(b, async () => {
    const d = b.dataset;
    if (d.hapus && !confirm('Hapus catatan ini?')) return;
    await kirim(d.cepat ? { aksi: 'simpan', items: '[' + d.cepat + ']' } : d.ulang ? { aksi: 'ulang', id: d.ulang } : { aksi: 'hapus', id: d.hapus });
    location.reload();
}));
