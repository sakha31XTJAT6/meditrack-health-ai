<?php
// Membaca file .env di folder utama aplikasi (hasilnya disimpan agar tidak dibaca ulang)
function env_baca() {
    static $e = null;
    if ($e !== null) return $e;
    $e = [];
    $f = __DIR__ . '/../.env';
    foreach (is_file($f) ? file($f, FILE_IGNORE_NEW_LINES) : [] as $baris) {
        if ($baris === '' || $baris[0] === '#' || !str_contains($baris, '=')) continue;
        [$k, $v] = explode('=', $baris, 2);
        $e[trim($k)] = trim($v, " \t\r\"'");
    }
    return $e;
}
