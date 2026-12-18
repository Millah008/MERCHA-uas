<?php
require_once 'config.php';

$db = new Database();

$data = $db->countWhere("kategori", ["id" => 2]);

echo "Jumlah data: " . $data;
?>
