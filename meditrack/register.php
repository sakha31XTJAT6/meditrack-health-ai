<?php
define('PUBLIK', true);
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth_layout.php';
if ($akun) { header('Location: dashboard.php'); exit; }

$error = $nama = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $nama = mb_substr(trim($_POST['nama'] ?? ''), 0, 60);
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Isi nama dan email yang valid.';
    elseif (strlen($pass) < 8) $error = 'Password minimal 8 karakter.';
    elseif ($pass !== ($_POST['ulang'] ?? '')) $error = 'Ulangi password belum sama.';
    elseif (q('SELECT id FROM users WHERE email=?', [$email])->fetch()) $error = 'Email sudah terdaftar. Silakan masuk.';
    else {
        q('INSERT INTO users (nama,email,password) VALUES (?,?,?)', [$nama, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$db->lastInsertId();
        header('Location: dashboard.php');
        exit;
    }
}
auth_atas('Buat akun', 'Mulai catat kesehatanmu hari ini.');
if ($error) echo '<p class="pesan error" role="alert">' . $error . '</p>';
?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <label for="nama">Nama</label>
    <input id="nama" name="nama" value="<?= htmlspecialchars($nama) ?>" maxlength="60" autocomplete="name" required autofocus>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?= htmlspecialchars($email) ?>" autocomplete="email" required>
    <?php kolom_password('password', 'Password (minimal 8 karakter)', 'new-password'); ?>
    <?php kolom_password('ulang', 'Ulangi password', 'new-password'); ?>" maxlength="12" autocomplete="off" style="text-transform:uppercase">
    <p>Dengan mendaftar, kamu menyetujui <a href="syarat.php">Syarat &amp; Ketentuan</a>.</p>
    <button class="utama">Daftar</button>
</form>
<p class="alih">Sudah punya akun? <a href="login.php">Masuk</a></p>
<?php auth_bawah();
