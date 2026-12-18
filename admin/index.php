<?php
session_start();
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') {
header('Location: ../index.php');
exit;
}
header('Location: dashboard.php');
exit;