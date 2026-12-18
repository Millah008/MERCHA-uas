<?php
$uploadDir = __DIR__ . '/../uploads/merchandise/';
if (!is_dir($uploadDir)) { mkdir($uploadDir, 0775, true); }
foreach (['koleksi', 'wishlist'] as $tabelFoto) {
try { $db->executeData("ALTER TABLE {$tabelFoto} ADD COLUMN foto VARCHAR(255) NULL"); }
catch (Throwable $e) { /* Kolom sudah tersedia. */ }
}
function uploadFotoMerchandise($field, $uploadDir) {
if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Foto gagal diunggah.');
if ($_FILES[$field]['size'] > 4 * 1024 * 1024) throw new RuntimeException('Ukuran foto maksimal 4 MB.');
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($_FILES[$field]['tmp_name']);
$allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
if (!isset($allowed[$mime])) throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.');
$nama = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
if (!move_uploaded_file($_FILES[$field]['tmp_name'], $uploadDir . $nama)) throw new RuntimeException('Foto tidak dapat disimpan.');
return $nama;
}
