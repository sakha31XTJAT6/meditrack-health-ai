<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/ai.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
cek_csrf();
session_write_close();

try {
    // Percakapan hanya lewat (dari browser), tidak disimpan. Yang disimpan cuma fakta penting.
    $pesan = [];
    foreach (array_slice((array)json_decode($_POST['pesan'] ?? '[]', true), -9) as $p) {
        $isi = mb_substr(trim((string)($p['content'] ?? '')), 0, 2000);
        $peran = ($p['role'] ?? '') === 'assistant' ? 'assistant' : 'user';
        if ($isi !== '' && ($pesan || $peran === 'user')) $pesan[] = ['role' => $peran, 'content' => $isi];
    }
    if (!$pesan) throw new Exception('Pertanyaan masih kosong.');

    $memori = q('SELECT id,kategori,isi,dibuat FROM memori_ai WHERE user_id=? ORDER BY id', [$uid])->fetchAll();
    [$jawab, $ingat] = konsultasi_ai($pesan, $memori);

    foreach ((array)($ingat['hapus'] ?? []) as $id) q('DELETE FROM memori_ai WHERE id=? AND user_id=?', [(int)$id, $uid]);
    foreach (array_slice((array)($ingat['simpan'] ?? []), 0, 5) as $m) {
        $kat = (string)($m['kategori'] ?? '');
        $isi = mb_substr(trim((string)($m['isi'] ?? '')), 0, 200);
        if ($isi === '' || !in_array($kat, ['nama','keluhan','kondisi','alergi','obat','tujuan','preferensi'], true)) continue;
        if ($kat === 'nama') q('DELETE FROM memori_ai WHERE user_id=? AND kategori=?', [$uid, $kat]);
        else q('DELETE FROM memori_ai WHERE user_id=? AND kategori=? AND isi=?', [$uid, $kat, $isi]);
        q('INSERT INTO memori_ai (user_id,kategori,isi,dibuat) VALUES (?,?,?,?)', [$uid, $kat, $isi, date('Y-m-d H:i:s')]);
    }
    // Batasi 40 catatan terbaru per pengguna
    $batas = q('SELECT id FROM memori_ai WHERE user_id=? ORDER BY id DESC LIMIT 1 OFFSET 40', [$uid])->fetchColumn();
    if ($batas) q('DELETE FROM memori_ai WHERE user_id=? AND id<=?', [$uid, $batas]);

    echo json_encode(['jawaban' => $jawab]);
} catch (PDOException $x) {
    error_log($x->getMessage());
    echo json_encode(['error' => 'Database bermasalah. Sudah import database_pengaturan.sql?']);
} catch (Exception $x) {
    echo json_encode(['error' => $x->getMessage()]);
}
