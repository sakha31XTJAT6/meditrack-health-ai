<?php
function auth_atas($judul, $sub) { ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#070B14">
<title><?= $judul ?> — MediTrack AI</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/pages/auth.css"></head>
<body><main class="auth">
<section class="sisi">
    <strong class="merek">MediTrack AI</strong>
    <div>
        <h2>Catatan sehatmu, rapi di satu tempat.</h2>
        <p>Pantau asupan, aktivitas, dan kebiasaan harian dari akun pribadimu.</p>
        <svg viewBox="0 0 320 60" aria-hidden="true"><path d="M0 32H92l12-18 16 38 16-46 14 34 10-8h160"/></svg>
    </div>
    <small>Smart Health Monitoring</small>
</section>
<section class="isi"><div class="kotak">
    <h1><?= $judul ?></h1><p class="sub"><?= $sub ?></p>
<?php }

function auth_bawah() { ?>
</div></section></main>
<script>
document.querySelectorAll('.lihat').forEach(b => b.onclick = () => {
    const i = b.previousElementSibling, buka = i.type === 'password';
    i.type = buka ? 'text' : 'password';
    b.textContent = buka ? 'Sembunyikan' : 'Lihat';
});
</script></body></html>
<?php }

function kolom_password($name, $label, $auto) { ?>
<label for="<?= $name ?>"><?= $label ?></label>
<div class="pw"><input id="<?= $name ?>" type="password" name="<?= $name ?>" autocomplete="<?= $auto ?>" required>
<button type="button" class="lihat">Lihat</button></div>
<?php }
