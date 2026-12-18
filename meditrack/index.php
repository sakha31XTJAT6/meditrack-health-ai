<?php
define('PUBLIK', true);
require_once __DIR__ . '/includes/config.php';
// Tamu diarahkan ke login; pengguna yang sudah masuk langsung ke halamannya
$ke = fn($p) => $akun ? $p : 'login.php';
$fitur = [
    ['layout-grid', 'Ringkasan harian', 'Kalori, gula, air, dan langkah hari ini dalam satu layar, plus grafik kalori 7 hari.', 'dashboard.php', '#5EEAD4'],
    ['notebook-pen', 'Catat cepat', 'Ketik "nasi uduk dan es teh", AI mengisi kalori dan nutrisinya. Menu yang sering dicatat tinggal satu ketukan.', 'catat.php', '#38BDF8'],
    ['scan-face', 'Analisis makanan', 'Foto piringmu. AI mengenali makanan, terutama masakan Indonesia, lalu menghitung protein, karbo, lemak, dan gula.', 'catat.php', '#A78BFA'],
    ['route', 'Rekam lari', 'Rekam jarak dan pace dengan GPS, hitung kalori, lalu buat kartu lari untuk dibagikan.', 'lari.php', '#F472B6'],
    ['book-open', 'Aktivitas & tantangan', 'Riwayat aktivitas dan tantangan mingguan: 20 km lari atau 150 menit aktif.', 'aktivitas.php', '#FBBF24'],
    ['heart-pulse', 'Data kesehatan', 'Nadi, tekanan darah, SpO₂, suhu, berat, tinggi, dan tidur, lengkap dengan riwayat dan IMT.', 'kesehatan.php', '#F87171'],
    ['message-circle', 'Konsultasi AI', 'Asisten yang mengingat nama, alergi, dan keluhanmu agar jawabannya relevan. Ingatan bisa kamu hapus kapan saja.', 'konsultasi.php', '#2DD4BF'],
    ['bell', 'Notifikasi pintar', 'Pengingat dihitung dari catatan hari ini: air belum cukup, gula berlebih, atau belum bergerak.', 'notifikasi.php', '#FB923C'],
    ['sliders-horizontal', 'Target pribadi', 'Atur target kalori, air, dan langkah sesuai kebutuhanmu, dan hapus akun kapan pun.', 'pengaturan.php', '#60A5FA'],
];
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#070B14">
<title>MediTrack AI — Catatan sehatmu, rapi di satu tempat</title>
<meta name="description" content="Catat makan dengan teks atau foto, rekam lari, pantau tanda vital, dan tanya asisten AI dari satu akun pribadi.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/pages/landing.css">
<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
</head>
<body class="publik">
<?php include __DIR__ . '/includes/layout/publik_nav.php'; ?>
<main class="lp">
<section class="hero">
  <i class="blob" style="width:380px;height:380px;background:#14B8A6;top:-60px;left:-120px"></i>
  <i class="blob" style="width:340px;height:340px;background:#7C3AED;right:-100px;top:120px;animation-delay:-5s"></i>
  <div>
    <h1>Catatan sehatmu, <span class="grad">rapi di satu tempat.</span></h1>
    <p class="lead" style="margin-top:1.4rem">Catat makan dengan teks atau foto, rekam lari, pantau tanda vital, dan tanya asisten AI. Semuanya dari satu akun pribadi.</p>
    <div class="cta">
      <?php if ($akun): ?><a class="lp-btn" href="dashboard.php"><i data-lucide="layout-grid"></i> Buka dashboard</a>
      <?php else: ?><a class="lp-btn" href="register.php"><i data-lucide="user-plus"></i> Buat akun</a><a class="lp-ghost" href="login.php"><i data-lucide="log-in"></i> Masuk</a><?php endif; ?>
    </div>
    <small><i data-lucide="lock" style="width:14px"></i> Semua fitur dipakai setelah masuk ke akunmu.</small>
  </div>
  <div class="stage rv">
    <div class="card bubble c-main">
      <div style="display:flex;justify-content:space-between;color:#fff;font-weight:600"><span>Hari ini</span><span style="color:var(--t);font-size:12px">Langsung terhitung</span></div>
      <div class="rings">
        <div class="ring"><svg viewBox="0 0 84 84"><circle class="bg" cx="42" cy="42" r="36"/><circle class="fg" cx="42" cy="42" r="36" stroke="#5EEAD4" style="--o:68"/></svg><b><span data-n="1380">0</span></b>kkal</div>
        <div class="ring"><svg viewBox="0 0 84 84"><circle class="bg" cx="42" cy="42" r="36"/><circle class="fg" cx="42" cy="42" r="36" stroke="#38BDF8" style="--o:90"/></svg><b><span data-n="1.5" data-d="1">0</span></b>liter</div>
        <div class="ring"><svg viewBox="0 0 84 84"><circle class="bg" cx="42" cy="42" r="36"/><circle class="fg" cx="42" cy="42" r="36" stroke="#A78BFA" style="--o:40"/></svg><b><span data-n="7400">0</span></b>langkah</div>
      </div>
      <svg class="ecg" viewBox="0 0 320 60" preserveAspectRatio="none"><path d="M0 32H92l12-18 16 38 16-46 14 34 10-8h160"/></svg>
    </div>
    <div class="card bubble bubble-accent c-chip"><i data-lucide="utensils" style="color:var(--t)"></i><span>Nasi uduk<br><small style="color:#94A3B8">±520 kkal tercatat</small></span></div>
    <div class="card bubble c-ai"><span class="dot"></span><span class="dot"></span><span class="dot"></span> Gula hari ini 22 g, masih di bawah acuan 50 g.</div>
  </div>
</section>

<section class="marq"><div><?php for ($i = 0; $i < 2; $i++) foreach (['activity' => 'Ringkasan harian', 'scan-face' => 'Analisis foto makanan', 'route' => 'Rekam lari GPS', 'heart-pulse' => 'Tanda vital', 'message-circle' => 'Konsultasi AI', 'bell' => 'Notifikasi pintar'] as $ik => $t) echo "<span><i data-lucide=\"$ik\"></i>$t</span>"; ?></div></section>

<section id="fitur">
  <div class="head rv"><h2>Satu aplikasi untuk kebiasaan sehatmu</h2><p class="lead">Dari mencatat sarapan sampai memantau tekanan darah. Klik fitur mana pun, kamu akan diminta masuk dulu.</p></div>
  <div class="grid">
  <?php foreach ($fitur as $n => [$ik, $jd, $ds, $pg, $wr]): ?>
    <a class="f bubble rv" style="--c:<?= $wr ?>;--d:<?= ($n % 3) * .12 ?>s" href="<?= $ke($pg) ?>">
      <?php if (!$akun): ?><i class="lock" data-lucide="lock"></i><?php endif; ?>
      <span class="ic"><i data-lucide="<?= $ik ?>"></i></span><h3><?= htmlspecialchars($jd) ?></h3><p><?= htmlspecialchars($ds) ?></p>
    </a>
  <?php endforeach; ?>
  </div>
</section>

<section id="ai">
  <i class="blob" style="width:300px;height:300px;background:#0EA5E9;left:-80px;top:40%;opacity:.3"></i>
  <div class="duo">
    <div class="rv"><h2>Tanya asisten, <span class="grad">foto piringmu.</span></h2>
      <p class="lead" style="margin-top:1.2rem">Asisten menjawab dengan bahasa sehari-hari dan mengingat hal penting tentangmu. Ia tidak mendiagnosis, dan akan mengarahkanmu ke tenaga medis bila perlu.</p>
      <div class="scan bubble bubble-violet" style="margin-top:1.6rem"><div class="photo"></div>
        <div class="mac"><span><b data-n="540">0</b>kkal</span><span><b data-n="18">0</b>protein g</span><span><b data-n="72">0</b>karbo g</span><span><b data-n="16">0</b>lemak g</span></div></div></div>
    <div class="chat bubble rv" id="chat" aria-live="off" style="--d:.15s"></div>
  </div>
</section>

<section id="alur">
  <div class="head rv"><h2>Mulai dalam tiga langkah</h2></div>
  <div class="steps">
    <div class="st bubble rv"><h3>Buat akun</h3><p>Daftar dengan email, lalu atur target kalori, air, dan langkahmu.</p></div>
    <div class="st bubble rv" style="--d:.12s"><h3>Catat harianmu</h3><p>Ketik, foto, atau rekam lari. AI membantu mengisi angkanya.</p></div>
    <div class="st bubble rv" style="--d:.24s"><h3>Pantau dan tanya</h3><p>Lihat grafik, baca pengingat, dan konsultasi kapan saja.</p></div>
  </div>
  <div class="bubble rv" style="margin-top:1.2rem;padding:1.4rem 1.6rem;border-radius:1.6rem"><svg class="route" viewBox="0 0 600 70" preserveAspectRatio="none" style="height:70px"><path d="M0 50C60 10 90 70 150 40S240 5 300 35 400 65 450 30 560 15 600 40"/></svg></div>
</section>

<section>
  <div class="cta-box bubble bubble-accent rv">
    <h2>Siap merapikan catatan sehatmu?</h2>
    <p class="lead" style="margin:1rem auto 0">Pelajari dulu bagaimana datamu dikelola, lalu mulai kapan pun kamu siap.</p>
    <div class="cta"><?php if ($akun): ?><a class="lp-btn" href="dashboard.php">Buka dashboard</a><?php else: ?><a class="lp-btn" href="register.php">Buat akun</a><a class="lp-ghost" href="login.php">Masuk</a><?php endif; ?></div>
    <div class="links"><a href="privasi.php">Kebijakan Privasi</a><a href="tentang.php">Tentang MediTrack</a><a href="syarat.php">Syarat &amp; Ketentuan</a></div>
  </div>
</section>
</main>
<?php include __DIR__ . '/includes/layout/publik_footer.php'; ?>
</body></html>
