<?php
session_start();
include_once("../config.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'admin') {
header("Location: ../index.php");
exit;
}

$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$data = ['nama_kategori' => ''];

if ($id > 0) {
$hasil = $db->selectData("SELECT * FROM kategori WHERE id = ?", [$id]);
if (!$hasil) {
header("Location: kategori.php?status=tidak_ditemukan");
exit;
}
$data = $hasil[0];
}

if (isset($_POST['simpan'])) {
$nama = trim($_POST['nama_kategori'] ?? '');
if ($nama === '') {
$pesan = "Nama kategori wajib diisi.";
} elseif ($id > 0) {
$db->executeData("UPDATE kategori SET nama_kategori = ? WHERE id = ?", [$nama, $id]);
header("Location: kategori.php?status=edit");
exit;
} else {
$db->executeData("INSERT INTO kategori (nama_kategori) VALUES (?)", [$nama]);
header("Location: kategori.php?status=tambah");
exit;
}
}

$namaAdmin = htmlspecialchars($_SESSION['user'] ?? 'admin', ENT_QUOTES, 'UTF-8');
function e_kategori($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= $id > 0 ? 'Edit Kategori' : 'Tambah Kategori' ?> | MERCHA</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet">
        <style>
        body { font-family: 'Poppins', sans-serif; background: #fff8fb; }
        .form-card { background: #fff; border: 1px solid #f0dce6; border-radius: 16px; padding: 24px; }
        .btn-pink { background: #d982a8; color: #fff; border: 0; }
        .btn-pink:hover { background: #c66d95; color: #fff; }
        </style>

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
                        <small class="text-secondary">MERCHA / Kategori / <?= $id > 0 ? 'Edit' : 'Tambah' ?></small>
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
                    <h4 class="welcome-title mt-4"><?= $id > 0 ? 'Edit Kategori' : 'Tambah Kategori' ?></h4>
                    <p class="welcome-text"><?= $id > 0 ? 'Perbarui nama kategori merchandise.' : 'Masukkan kategori merchandise baru.' ?></p>

                    <?php if (!empty($pesan)): ?>
                    <div class="alert alert-warning">
                        <?= e_kategori($pesan) ?>
                    </div>
                    <?php endif; ?>

                    <div class="form-card mt-3">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">
                                    Nama Kategori
                                </label>
                                <input type="text" name="nama_kategori" class="form-control" value="<?= e_kategori($data['nama_kategori']) ?>" placeholder="Contoh: Photocard" required>
                            </div>
                            <button type="submit" name="simpan" class="btn btn-pink">
                                <i class="bi bi-save me-1"></i> Simpan
                            </button>
                            <a href="kategori.php" class="btn btn-light">Kembali</a>
                        </form>
                    </div>
                </div>

            </div>
        </main>
        <footer class="app-footer">
            <strong>MERCHA.</strong> created Millah <span class="float-end d-none d-sm-inline">안녕하세요!</span>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/adminlte.min.js"></script>
</body>
</html>