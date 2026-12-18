<?php
session_start();
require_once "../config.php";
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') { header("Location: ../index.php"); exit; }
$db = new Database();
function esc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$namaAdmin = esc($_SESSION['user'] ?? 'admin');
$pesan='';
if(isset($_POST['hapus'])){ $id=(int)$_POST['id']; $a=$db->selectData("SELECT COUNT(*) total FROM koleksi WHERE kategori_id=?",[$id])[0]['total']; $b=$db->selectData("SELECT COUNT(*) total FROM wishlist WHERE kategori_id=?",[$id])[0]['total']; if($a||$b)$pesan='Data tidak bisa dihapus karena masih digunakan pada koleksi atau wishlist.'; else {$db->executeData("DELETE FROM kategori WHERE id=?",[$id]);header('Location: kategori.php?status=hapus');exit;} }
$data=$db->selectData("SELECT * FROM kategori ORDER BY nama_kategori ASC"); $status=$_GET['status']??''; if($status==='tambah')$pesan='Kategori berhasil ditambahkan.'; elseif($status==='edit')$pesan='Kategori berhasil diperbarui.'; elseif($status==='hapus')$pesan='Kategori berhasil dihapus.';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MERCHA - Kategori</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet"><style>body{font-family:Poppins,sans-serif} .content-card{background:#fff;border:1px solid #efdce5;border-radius:16px;padding:22px} .btn-pink{background:#d982a8;color:#fff;border:0} .btn-pink:hover{background:#c66d95;color:#fff}</style>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="../assets/css/adminlte.min.css">
        <link rel="stylesheet" href="../assets/css/mercha-adminlte.css">

    </head>
    <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
        <div class="app-wrapper">
            <nav class="app-header navbar navbar-expand bg-body">
                <div class="container-fluid">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></a>
                        </li>
                        <li class="nav-item d-none d-sm-block">
                            <span class="nav-link fw-semibold text-secondary">MERCHA <span class="mx-1">/</span> Admin Workspace</span>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <span class="nav-link"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user'] ?? 'Admin') ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                        </li>
                    </ul>
                </div>
            </nav>
            <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">
                <div class="sidebar-brand">
                    <a href="dashboard.php" class="brand-link"><span class="brand-text fw-bold">MERCHA<span class="brand-dot">.</span></span></a>
                </div>
                <div class="sidebar-wrapper">
                    <nav class="mt-2">
                        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">
                            <li class="nav-header">
                                MAIN MENU
                            </li>
                            <li class="nav-item">
                                <a href="dashboard.php" class="nav-link"><i class="nav-icon bi bi-grid-1x2"></i><p>Dashboard</p></a>
                            </li>
                            <li class="nav-header">
                                MANAGEMENT
                            </li>
                            <li class="nav-item">
                                <a href="pengguna.php" class="nav-link"><i class="nav-icon bi bi-people"></i><p>Pengguna</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="kolektor.php" class="nav-link"><i class="nav-icon bi bi-collection"></i><p>Data Kolektor</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="grup_idol.php" class="nav-link"><i class="nav-icon bi bi-stars"></i><p>Grup & Idol</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="kategori.php" class="nav-link active"><i class="nav-icon bi bi-tags"></i><p>Kategori</p></a>
                            </li>
                            <li class="nav-header">
                                ACCOUNT
                            </li>
                            <li class="nav-item">
                                <a href="../logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Logout</p></a>
                            </li>
                        </ul>
                    </nav>
                    <div class="sidebar-footer-note">
                        <span class="fw-semibold">Merchandise Archive</span><small>Belift Lab Collection</small>
                    </div>
                </div>
            </aside>
            <main class="app-content">
                <div class="container-fluid p-3 p-lg-4">
                    <div class="topbar d-flex justify-content-between align-items-center">
                        <small class="text-secondary">MERCHA / Kategori</small>
                        <div class="d-flex align-items-center gap-2">
                            <div class="profile-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            <div>
                                <div class="small fw-semibold">
                                    <?= $namaAdmin ?>
                                </div>
                                <small class="text-secondary">Administrator</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4">
                        <div>
                            <h4 class="welcome-title">Manajemen Kategori</h4><p class="welcome-text">Daftar kategori merchandise yang tersedia di MERCHA.</p>
                        </div>
                        <a href="form_kategori.php" class="btn btn-pink"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
                    </div>
                    <?php if($pesan): ?>
                    <div class="alert alert-info mt-3">
                        <?=esc($pesan)?>
                    </div>
                    <?php endif; ?>
                    <div class="content-card mt-3">
                        <div class="d-flex justify-content-between mb-3">
                            <h6 class="fw-semibold">Daftar Kategori</h6><span class="text-muted small">Total <?=count($data)?> kategori</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>
                                            No.
                                        </th>
                                        <th>
                                            Nama Kategori
                                        </th>
                                        <th>
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($data as $i=>$d): ?>
                                    <tr>
                                        <td>
                                            <?=$i+1?>
                                        </td>
                                        <td>
                                            <?=esc($d['nama_kategori'])?>
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="form_kategori.php?id=<?=$d['id']?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Edit</a>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Yakin menghapus kategori ini?')">
                                                <input type="hidden" name="id" value="<?=$d['id']?>">
                                                <button name="hapus" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?><?php if(!$data): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            Belum ada kategori. Klik Tambah Kategori untuk memulai.
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="app-footer">
            <strong>MERCHA.</strong> Merchandise Archive <span class="float-end d-none d-sm-inline">안녕하세요!</span>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/adminlte.min.js"></script>
</body>
</html>