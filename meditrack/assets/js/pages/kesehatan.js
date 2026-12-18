const el = id => document.getElementById(id);
let ketukan = [];

function pilih() {
    const k = el('metrik').value;
    el('cara').textContent = el('metrik').selectedOptions[0].dataset.cara;
    el('nilai').placeholder = k === 'tensi' ? 'Angka atas (sistolik)' : 'Hasil';
    el('nilai2').hidden = k !== 'tensi';
    el('nilai2').required = k === 'tensi';
    el('ketuk').hidden = k !== 'nadi';
}
el('metrik').onchange = pilih;
pilih();

// BPM dihitung dari rata-rata jarak antar ketukan
el('ketuk').onclick = () => {
    const kini = performance.now();
    if (ketukan.length && kini - ketukan[ketukan.length - 1] > 3000) ketukan = [];
    ketukan.push(kini);
    if (ketukan.length < 12) {
        el('ketuk').textContent = 'Terus ketuk… ' + ketukan.length + '/12';
        return;
    }
    const bpm = Math.round(60000 * (ketukan.length - 1) / (kini - ketukan[0]));
    el('nilai').value = bpm;
    el('ketuk').textContent = bpm + ' bpm. Ketuk lagi untuk menyempurnakan';
};
