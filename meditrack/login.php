<?php
define('PUBLIK', true);
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth_layout.php';
if ($akun) { header('Location: dashboard.php'); exit; }

$error = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $u = q('SELECT id,password FROM users WHERE email=?', [$email])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['id'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Email atau password salah.';
}
auth_atas('Masuk', 'Selamat datang kembali.');
if (isset($_GET['keluar'])) echo '<p class="pesan">Kamu sudah keluar.</p>';
if ($error) echo '<p class="pesan error" role="alert">' . $error . '</p>';
?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?= htmlspecialchars($email) ?>" autocomplete="email" required autofocus>
    <?php kolom_password('password', 'Password', 'current-password'); ?>
    <button class="utama">Masuk</button>
</form>
<p class="alih">Belum punya akun? <a href="register.php">Daftar</a></p>
<?php auth_bawah();
