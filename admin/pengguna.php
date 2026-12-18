<?php
session_start();
include_once("../config.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
header("Location: ../index.php");
exit;
}

$db = new Database();
$pesan = "";

if (isset($_POST['hapus'])) {
$id = (int) $_POST['id'];

$koleksi = $db->selectData(
"SELECT COUNT(*) AS total FROM koleksi WHERE user_id = ?",
[$id]
)[0]['total'];

$wishlist = $db->selectData(
"SELECT COUNT(*) AS total FROM wishlist WHERE user_id = ?",
[$id]
)[0]['total'];

if ($koleksi > 0 || $wishlist > 0) {
$pesan = "Pengguna tidak dapat dihapus karena masih memiliki koleksi atau wishlist.";
} else {
$db->executeData(
"DELETE FROM users WHERE id = ? AND role = 'collector'",
[$id]
);
header("Location: pengguna.php?status=hapus");
exit;
}
}

if (isset($_GET['status'])) {
$pesan = "Pengguna berhasil dihapus.";
}

$cari = trim($_GET['cari'] ?? "");

if ($cari != "") {
$pengguna = $db->selectData(
"SELECT id, user, role FROM users
WHERE role = 'collector' AND user LIKE ?
ORDER BY id DESC",
["%$cari%"]
);
} else {
$pengguna = $db->selectData(
"SELECT id, user, role FROM users
WHERE role = 'collector' ORDER BY id DESC"
);
}

$total = count($pengguna);
$namaAdmin = htmlspecialchars($_SESSION['user']);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MERCHA - Pengguna</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet">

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
                                <a href="pengguna.php" class="nav-link active"><i class="nav-icon bi bi-people"></i><p>Pengguna</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="kolektor.php" class="nav-link"><i class="nav-icon bi bi-collection"></i><p>Data Kolektor</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="grup_idol.php" class="nav-link"><i class="nav-icon bi bi-stars"></i><p>Grup & Idol</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="kategori.php" class="nav-link"><i class="nav-icon bi bi-tags"></i><p>Kategori</p></a>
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
                        <small class="text-secondary">MERCHA / Manajemen Pengguna</small>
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

                    <h4 class="welcome-title">Manajemen Pengguna</h4>
                    <p class="welcome-text">Kelola akun Collector yang terdaftar di MERCHA.</p>

                    <?php if ($pesan != "") { ?>
                    <div class="alert alert-info mt-3">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                    <?php } ?>

                    <div class="stat-card mt-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                            <div>
                                <h6 class="section-title mb-1">Daftar Pengguna</h6>
                                <small class="text-secondary">Total <?= $total ?> Collector</small>
                            </div>
                            <form method="get" class="d-flex gap-2">
                                <input type="text" name="cari" class="form-control" placeholder="Cari username..." value="<?= htmlspecialchars($cari) ?>">
                                <button class="btn btn-mercha" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>
                                            No.
                                        </th>
                                        <th>
                                            Username
                                        </th>
                                        <th>
                                            Role
                                        </th>
                                        <th>
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($total > 0) { ?>
                                    <?php $no = 1; foreach ($pengguna as $p) { ?>
                                    <tr>
                                        <td>
                                            <?= $no++ ?>
                                        </td>
                                        <td>
                                            <?= htmlspecialchars($p['user']) ?>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-light">Collector</span>
                                        </td>
                                        <td>
                                            <form method="post" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                                <button type="submit" name="hapus" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    <?php } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            Data pengguna tidak ditemukan.
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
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