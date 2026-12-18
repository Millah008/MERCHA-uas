<?php
session_start();
include_once("../config.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'collector') {
header("Location: ../index.php");
exit;
}

$db = new Database();
$id = (int) $_SESSION['id'];
$user = htmlspecialchars($_SESSION['user']);

$totalKoleksi = $db->sql(
"SELECT COUNT(*) AS total FROM koleksi WHERE user_id = $id"
)[0]['total'];

$totalWishlist = $db->sql(
"SELECT COUNT(*) AS total FROM wishlist WHERE user_id = $id"
)[0]['total'];

$kategoriKoleksi = $db->selectData(
"SELECT kat.nama_kategori, COUNT(k.id) AS total
FROM koleksi k JOIN kategori kat ON k.kategori_id = kat.id
WHERE k.user_id = ? GROUP BY kat.id, kat.nama_kategori
ORDER BY total DESC LIMIT 5", [$id]
);
$koleksiTerbaru = $db->selectData(
"SELECT nama_merchandise, jumlah, tanggal_ditambahkan
FROM koleksi WHERE user_id = ? ORDER BY tanggal_ditambahkan DESC LIMIT 5", [$id]
);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MERCHA - Collector Dashboard</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet">

        <style>
        .belift-section{margin-top:28px}.belift-note{font-size:10px;letter-spacing:2px;color:#b66d8e;background:#fff0f6;border-radius:30px;padding:8px 13px}.belift-card{height:220px;display:block;position:relative;overflow:hidden;border-radius:18px;border:1px solid #f0d6e2;box-shadow:0 7px 22px rgba(169,104,136,.10);text-decoration:none;background:#eadde4}.belift-card img{width:100%;height:100%;object-fit:cover;transition:transform .45s ease}.belift-card:hover img{transform:scale(1.06)}.belift-shade{position:absolute;inset:0;background:linear-gradient(180deg,rgba(20,12,18,.02) 28%,rgba(27,13,23,.78) 100%)}.belift-card-label{position:absolute;left:18px;right:18px;bottom:16px;color:white;display:flex;flex-direction:column}.belift-card-label small{font-size:9px;letter-spacing:2px;opacity:.85}.belift-card-label strong{font-size:23px;letter-spacing:1px}.belift-card-label em{font-size:11px;font-style:normal;opacity:.9;margin-top:2px}.belift-card:focus-visible{outline:3px solid #d45d91;outline-offset:3px}
        @media(max-width:767px){.belift-card{height:190px}}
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
                            <span class="nav-link fw-semibold text-secondary">MERCHA <span class="mx-1">/</span> Collector Workspace</span>
                        </li>
                    </ul>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <span class="nav-link"><i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user'] ?? 'Collector') ?></span>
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
                                <a href="dashboard.php" class="nav-link active"><i class="nav-icon bi bi-grid-1x2"></i><p>Dashboard</p></a>
                            </li>
                            <li class="nav-header">
                                MY MERCHANDISE
                            </li>
                            <li class="nav-item">
                                <a href="koleksi.php" class="nav-link"><i class="nav-icon bi bi-collection"></i><p>My Collection</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="wishlist.php" class="nav-link"><i class="nav-icon bi bi-heart"></i><p>My Wishlist</p></a>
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
                        <small class="text-secondary">MERCHA / Collector Dashboard</small>

                        <div class="d-flex align-items-center gap-2">
                            <div class="profile-icon">
                                <i class="bi bi-person"></i>
                            </div>
                            <div>
                                <div class="small fw-semibold">
                                    <?= $user ?>
                                </div>
                                <small class="text-secondary">Collector</small>
                            </div>
                        </div>
                    </div>

                    <h4 class="welcome-title">안녕하세요, <?= $user ?>! ♡</h4>
                    <p class="welcome-text">
                    환영합니다! Kelola dan pantau koleksi merchandise K-Pop kamu di sini.
                    </p>

                    <h6 class="section-title mt-4 mb-3">나의 공간 · My Overview</h6>

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <div class="stat-card">
                                <div class="stat-icon pink">
                                    <i class="bi bi-collection"></i>
                                </div>
                                <div class="stat-number">
                                    <?= $totalKoleksi ?>
                                </div>
                                <div class="stat-label">
                                    Total Koleksi Saya
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="stat-card">
                                <div class="stat-icon purple">
                                    <i class="bi bi-heart"></i>
                                </div>
                                <div class="stat-number">
                                    <?= $totalWishlist ?>
                                </div>
                                <div class="stat-label">
                                    Total Wishlist Saya
                                </div>
                            </div>
                        </div>

                    </div>

                    <section class="belift-section mt-4 mb-4">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-1">BELIFT ARTISTS</h5>
        </div>

        <span class="belift-note">♡ BELIFT LAB ARCHIVE</span>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="belift-card">
                <img
                    src="../assets/img/enhypen.jpeg"
                    alt="ENHYPEN"
                    loading="lazy"
                >
                <span class="belift-shade"></span>

                <span class="belift-card-label">
                    <small>ARTIST COLLECTION</small>
                    <strong>ENHYPEN</strong>
                </span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="belift-card">
                <img
                    src="../assets/img/illit2.jpeg"
                    alt="ILLIT"
                    loading="lazy"
                >
                <span class="belift-shade"></span>

                <span class="belift-card-label">
                    <small>ARTIST COLLECTION</small>
                    <strong>ILLIT</strong>
                </span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="belift-card">
                <img
                    src="../assets/img/evan.jpeg"
                    alt="EVAN"
                    loading="lazy"
                >
                <span class="belift-shade"></span>

                <span class="belift-card-label">
                    <small>ARTIST COLLECTION</small>
                    <strong>EVAN</strong>
                </span>
            </div>
        </div>

    </div>
</section>

                    <h6 class="section-title mb-3">Quick Access</h6>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi bi-collection"></i>
                                </div>
                                <h6>My Collection</h6>
                                <p>Catat dan kelola merchandise yang kamu miliki.</p>
                                <a href="koleksi.php" class="btn btn-sm btn-mercha text-decoration-none">Buka Koleksi <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="feature-card">
                                <div class="feature-icon">
                                    <i class="bi bi-heart"></i>
                                </div>
                                <h6>My Wishlist</h6>
                                <p>Simpan merchandise yang ingin kamu miliki.</p>
                                <a href="wishlist.php" class="btn btn-sm btn-mercha text-decoration-none">Buka Wishlist <i class="bi bi-arrow-right ms-1"></i></a>
                            </div>
                        </div>

                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-lg-6">
                            <div class="feature-card">
                                <h6 class="section-title mb-3">Koleksi berdasarkan kategori</h6>
                                <?php if ($kategoriKoleksi): foreach ($kategoriKoleksi as $kat): ?>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span><?= htmlspecialchars($kat['nama_kategori']) ?></span><strong><?= (int)$kat['total'] ?></strong>
                                </div>
                                <?php endforeach; else: ?><p class="welcome-text mb-0">Belum ada koleksi untuk ditampilkan.</p><?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="feature-card">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="section-title mb-0">Recently Added</h6><a href="koleksi.php" class="mercha-link small">Lihat semua</a>
                                </div>
                                <?php if ($koleksiTerbaru): foreach ($koleksiTerbaru as $item): ?>
                                <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                                    <span><?= htmlspecialchars($item['nama_merchandise']) ?></span><small class="text-secondary">x<?= (int)$item['jumlah'] ?></small>
                                </div>
                                <?php endforeach; else: ?><p class="welcome-text mb-0">Belum ada merchandise. Yuk mulai koleksi!</p><?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
            <footer class="app-footer">
                <strong>MERCHA.</strong> Millah Merchandise Archive <span class="float-end d-none d-sm-inline">안녕하세요!</span>
            </footer>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/js/adminlte.min.js"></script>
    </body>
</html>