<?php
require_once __DIR__ . '/env.php';
// Bila .env belum ada, dipakai bawaan XAMPP (root tanpa password)
$_env = env_baca();
$db = new PDO(
    'mysql:host=' . ($_env['DB_HOST'] ?? 'localhost') . ';dbname=' . ($_env['DB_NAME'] ?? 'meditrack') . ';charset=utf8mb4',
    $_env['DB_USER'] ?? 'root', $_env['DB_PASS'] ?? '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
unset($_env);

function q($sql, $p = []) {
    global $db;
    $s = $db->prepare($sql);
    $s->execute($p);
    return $s;
}
