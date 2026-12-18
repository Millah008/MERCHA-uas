<?php

$p = $_GET['page'] ?? '';

switch ($p) {
case 'pengguna':
require_once 'pengguna.php';
break;

case 'grup-idol':
require_once 'grup_idol.php';
break;

case 'kategori':
require_once 'kategori.php';
break;

default:
require_once 'dashboard.php';
break;
}