<?php
require_once __DIR__ . '/env.php';
// Alamat dasar situs: dari APP_URL di .env, atau dibaca otomatis dari permintaan
function url_dasar() {
    $url = rtrim(env_baca()['APP_URL'] ?? '', '/');
    if ($url !== '') return $url;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $host = preg_replace('/[^a-z0-9.:\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    return ($https ? 'https' : 'http') . '://' . $host . $dir;
}
