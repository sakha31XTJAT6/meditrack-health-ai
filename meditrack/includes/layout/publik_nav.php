<?php $u = isset($akun) && $akun; ?>
<div class="lp-bar" aria-hidden="true"></div>
<header class="lp-nav" id="lpNav">
  <a class="lp-brand" href="index.php"><span class="side-logo"><i data-lucide="activity"></i></span><b>MediTrack AI</b></a>
  <nav class="lp-links" id="lpLinks" aria-label="Menu utama">
    <a href="index.php#fitur">Fitur</a><a href="index.php#ai">Asisten AI</a><a href="index.php#alur">Cara kerja</a>
    <a href="privasi.php">Privasi</a><a href="tentang.php">Tentang</a><a href="syarat.php">SnK</a>
    <span class="lp-auth"><?php if ($u): ?><a class="lp-btn" href="dashboard.php">Buka dashboard</a><?php else: ?><a class="lp-ghost" href="login.php">Masuk</a><a class="lp-btn" href="register.php">Daftar</a><?php endif; ?></span>
  </nav>
  <button class="lp-burger" id="lpBurger" aria-label="Buka menu" aria-expanded="false"><i></i><i></i><i></i></button>
</header>
