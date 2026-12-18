<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/ai.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
cek_csrf();
session_write_close();

function simpan($it) {
    global $db, $uid;
    unset($it['keyakinan'], $it['alternatif']);
    $nama = mb_substr(trim(str_replace(['<','>','"',"'",'\\'], '', (string)($it['nama'] ?? ''))), 0, 100) ?: 'Catatan';
    $tipe = $it['tipe'] ?? 'makanan';
    $n = fn($k) => max(0, min(100000, (float)($it[$k] ?? 0)));
    $kini = date('Y-m-d H:i:s');
    q('INSERT INTO entri (user_id,nama,isi,dibuat) VALUES (?,?,?,?)', [$uid, $nama, json_encode($it), $kini]);
    $id = $db->lastInsertId();
    if ($tipe === 'aktivitas') {
        q('INSERT INTO aktivitas (user_id,judul,lokasi,jarak,menit,kalori,dibuat,entri_id) VALUES (?,?,?,?,?,?,?,?)',
          [$uid, $nama, '', min(9999, $n('jarak')), (int)$n('menit'), (int)$n('kalori'), $kini, $id]);
        $kolom = ['langkah'];
    } else $kolom = ['kalori','protein','karbo','lemak','gula','air','langkah'];
    foreach ($kolom as $k) if ($n($k) > 0) q('INSERT INTO catatan (user_id,jenis,nilai,dibuat,entri_id) VALUES (?,?,?,?,?)', [$uid, $k, $n($k), $kini, $id]);
}

try {
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'analisis') {
        $g = $_POST['gambar'] ?? '';
        if ($g && (strlen($g) > 3000000 || !str_starts_with($g, 'data:image/jpeg;base64,'))) throw new Exception('Foto tidak valid atau terlalu besar.');
        echo json_encode(analisis_ai(mb_substr(trim($_POST['teks'] ?? ''), 0, 1000), $g));
        exit;
    }
    if ($aksi === 'simpan') {
        $items = array_slice(array_filter((array)json_decode($_POST['items'] ?? '[]', true), 'is_array'), 0, 20);
        $db->beginTransaction();
        foreach ($items as $it) simpan($it);
        $db->commit();
    } elseif ($aksi === 'ulang') {
        $r = q('SELECT isi FROM entri WHERE id=? AND user_id=?', [(int)($_POST['id'] ?? 0), $uid])->fetch();
        if ($r) simpan(json_decode($r['isi'], true));
    } elseif ($aksi === 'hapus') {
        q('DELETE FROM entri WHERE id=? AND user_id=?', [(int)($_POST['id'] ?? 0), $uid]);
    }
    echo json_encode(['ok' => true]);
} catch (PDOException $x) {
    if ($db->inTransaction()) $db->rollBack();
    error_log($x->getMessage());
    echo json_encode(['error' => 'Database bermasalah. Sudah import database_update.sql?']);
} catch (Exception $x) {
    echo json_encode(['error' => $x->getMessage()]);
}
