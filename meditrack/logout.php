<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/auth_layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $_SESSION = [];
    session_destroy();
    header('Location: login.php?keluar');
    exit;
}
auth_atas('Keluar akun?', 'Kamu masuk sebagai ' . htmlspecialchars($user['nama']) . '.');
?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
    <button class="utama">Ya, keluar</button>
</form>
<p class="alih"><a href="dashboard.php">Batal</a></p>
<?php auth_bawah();
