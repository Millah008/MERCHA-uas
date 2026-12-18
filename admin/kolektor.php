<?php
session_start();
require_once '../config.php';
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') { header('Location: ../index.php'); exit; }
$db = new Database();
foreach (['koleksi','wishlist'] as $t) { try { $db->executeData("ALTER TABLE {$t} ADD COLUMN foto VARCHAR(255) NULL"); } catch (Throwable $e) {} }
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function targetIdol($it){
if (!empty($it['nama_idol'])) return $it['nama_idol'] . (!empty($it['grup_anggota']) ? ' (' . $it['grup_anggota'] . ')' : '');
return $it['nama_grup'] ?? '-';
}
function tanggalItem($v){
if (!$v) return '-';
$ts = strtotime($v); return $ts ? date('d M Y, H:i', $ts) : $v;
}
$collectorId = (int)($_GET['collector'] ?? 0);
$collectors = $db->selectData("SELECT u.id,u.user, (SELECT COUNT(*) FROM koleksi k WHERE k.user_id=u.id) AS total_koleksi, (SELECT COUNT(*) FROM wishlist w WHERE w.user_id=u.id) AS total_wishlist FROM users u WHERE u.role='collector' ORDER BY u.user ASC");
$selected = null;
foreach ($collectors as $c) if ((int)$c['id'] === $collectorId) $selected = $c;
$koleksi = []; $wishlist = [];
if ($selected) {
$koleksi = $db->selectData("SELECT k.*,kat.nama_kategori,g.nama AS nama_grup,a.nama_idol,gp.nama AS grup_anggota FROM koleksi k JOIN kategori kat ON k.kategori_id=kat.id LEFT JOIN grup_idol g ON k.grup_idol_id=g.id LEFT JOIN anggota_grup a ON k.anggota_grup_id=a.id LEFT JOIN grup_idol gp ON a.grup_id=gp.id WHERE k.user_id=? ORDER BY k.tanggal_ditambahkan DESC", [$collectorId]);
$wishlist = $db->selectData("SELECT w.*,kat.nama_kategori,g.nama AS nama_grup,a.nama_idol,gp.nama AS grup_anggota FROM wishlist w JOIN kategori kat ON w.kategori_id=kat.id LEFT JOIN grup_idol g ON w.grup_idol_id=g.id LEFT JOIN anggota_grup a ON w.anggota_grup_id=a.id LEFT JOIN grup_idol gp ON a.grup_id=gp.id WHERE w.user_id=? ORDER BY w.tanggal_ditambahkan DESC", [$collectorId]);
}
$namaAdmin = h($_SESSION['user'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Data Kolektor | MERCHA</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"><link href="../assets/css/style.css" rel="stylesheet">
        <style>
        body{font-family:Poppins,sans-serif;background:#fff8fb}.main-content{padding:30px}.stat-card{border-radius:16px}.collector-link{display:block;text-decoration:none;color:inherit;border:1px solid #f1dce6;border-radius:14px;padding:16px;background:#fff;transition:.2s}.collector-link:hover,.collector-link.active{border-color:#d982a8;background:#fff5f9;box-shadow:0 4px 15px #d982a81c}.table th{color:#91647a;white-space:nowrap}.collector-layout{align-items:stretch}.collector-list{position:sticky;top:18px}.item-card{height:100%;border:1px solid #f0dce5;border-radius:16px;background:#fff;overflow:hidden;transition:.2s}.item-card:hover{box-shadow:0 8px 22px #b85e8318;transform:translateY(-2px)}.item-photo{height:190px;width:100%;object-fit:cover;background:#fff3f7;cursor:zoom-in}.item-placeholder{height:190px;background:#fff3f7;color:#d982a8;display:flex;align-items:center;justify-content:center;font-size:42px}.item-body{padding:16px}.item-name{font-weight:600;color:#51454b}.detail-line{font-size:12px;color:#7b7075;margin-top:7px}.detail-line i{color:#d16f98;width:18px}.nav-pills .nav-link{color:#8c6578;border-radius:10px}.nav-pills .nav-link.active{background:#d45d91}.count-pill{background:#fff0f6;color:#c7477f;border-radius:20px;padding:3px 9px;font-size:12px}.detail-modal-img{width:100%;max-height:65vh;object-fit:contain;background:#fff5f8;border-radius:12px}.empty-state{border:1px dashed #e8cbd8;border-radius:14px;padding:45px 15px;color:#8c7d84;text-align:center;background:#fff}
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
                                <a href="kolektor.php" class="nav-link active"><i class="nav-icon bi bi-collection"></i><p>Data Kolektor</p></a>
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
                        <small class="text-secondary">MERCHA / Data Kolektor</small>
                        <div>
                            <b><?= $namaAdmin ?></b> <small class="text-secondary">Administrator</small>
                        </div>
                    </div>
                    <h4 class="welcome-title">Data Kolektor</h4>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <small class="text-secondary">Total Collector</small><h3><?= count($collectors) ?></h3>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="stat-card">
                                <small class="text-secondary">Akses Admin</small>
                                <div class="fw-semibold">
                                    Admin dapat melihat detail dan foto, tanpa mengubah data pribadi Collector.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 collector-layout">
                        <div class="col-lg-4">
                            <div class="stat-card collector-list">
                                <h6 class="section-title mb-3">Pilih Collector</h6><?php foreach($collectors as $c): ?><a class="collector-link mb-2 <?= $collectorId===(int)$c['id']?'active':'' ?>" href="kolektor.php?collector=<?= (int)$c['id'] ?>">
                                <div class="d-flex justify-content-between">
                                    <strong><?= h($c['user']) ?></strong><i class="bi bi-chevron-right"></i>
                                </div>
                                <small class="text-muted"><?= (int)$c['total_koleksi'] ?> koleksi · <?= (int)$c['total_wishlist'] ?> wishlist</small></a><?php endforeach; ?><?php if(!$collectors): ?><p class="text-muted">Belum ada Collector.</p><?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <?php if(!$selected): ?>
                            <div class="stat-card text-center py-5">
                                <i class="bi bi-person-lines-fill fs-1" style="color:#d982a8"></i><h5 class="mt-3">Pilih Collector terlebih dahulu</h5><p class="text-muted mb-0">Isi koleksi dan wishlist akan tampil di sini.</p>
                            </div>
                            <?php else: ?>
                            <div class="stat-card mb-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div>
                                        <h5 class="mb-1"><?= h($selected['user']) ?></h5><small class="text-muted">Detail akun Collector</small>
                                    </div>
                                    <span class="count-pill"><i class="bi bi-eye me-1"></i>Mode lihat saja</span>
                                </div>
                                <div class="row g-3 mt-2">
                                    <div class="col-6">
                                        <div class="p-3 rounded-3" style="background:#fff1f6">
                                            <small>My Collection</small><h3 class="mb-0"><?= count($koleksi) ?></h3>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 rounded-3" style="background:#f5effb">
                                            <small>My Wishlist</small><h3 class="mb-0"><?= count($wishlist) ?></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="nav nav-pills gap-2 mb-3" id="dataTab" role="tablist">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-koleksi" type="button">
                                        <i class="bi bi-collection me-1"></i>My Collection <span class="count-pill ms-1"><?= count($koleksi) ?></span>
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-wishlist" type="button">
                                        <i class="bi bi-heart me-1"></i>My Wishlist <span class="count-pill ms-1"><?= count($wishlist) ?></span>
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="tab-koleksi">
                                    <div class="row g-3">
                                        <?php foreach($koleksi as $it): $target=targetIdol($it); $foto=!empty($it['foto'])?'../uploads/merchandise/'.rawurlencode($it['foto']):''; ?>
                                        <div class="col-md-6">
                                            <div class="item-card">
                                                <?php if($foto): ?><img class="item-photo" src="<?= h($foto) ?>" alt="<?= h($it['nama_merchandise']) ?>" data-bs-toggle="modal" data-bs-target="#photoModal" data-photo="<?= h($foto) ?>" data-title="<?= h($it['nama_merchandise']) ?>"><?php else: ?>
                                                <div class="item-placeholder">
                                                    <i class="bi bi-image"></i>
                                                </div>
                                                <?php endif; ?>
                                                <div class="item-body">
                                                    <div class="d-flex justify-content-between gap-2">
                                                        <div class="item-name">
                                                            <?= h($it['nama_merchandise']) ?>
                                                        </div>
                                                        <span class="count-pill">Qty: <?= (int)$it['jumlah'] ?></span>
                                                    </div>
                                                    <div class="detail-line">
                                                        <i class="bi bi-tag"></i><?= h($it['nama_kategori']) ?>
                                                    </div>
                                                    <div class="detail-line">
                                                        <i class="bi bi-stars"></i><?= h($target) ?>
                                                    </div>
                                                    <div class="detail-line">
                                                        <i class="bi bi-calendar3"></i><?= h(tanggalItem($it['tanggal_ditambahkan'] ?? '')) ?>
                                                    </div>
                                                    <?php if(trim((string)$it['deskripsi'])!==''): ?>
                                                    <div class="detail-line">
                                                        <i class="bi bi-card-text"></i><?= nl2br(h($it['deskripsi'])) ?>
                                                    </div>
                                                    <?php endif; ?><?php if($foto): ?>
                                                    <button class="btn btn-sm btn-outline-secondary mt-3" data-bs-toggle="modal" data-bs-target="#photoModal" data-photo="<?= h($foto) ?>
                                                        " data-title="<?= h($it['nama_merchandise']) ?>"><i class="bi bi-zoom-in me-1"></i>Lihat Foto
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?><?php if(!$koleksi): ?>
                                        <div class="col-12">
                                            <div class="empty-state">
                                                <i class="bi bi-archive fs-2"></i>
                                                <div class="fw-semibold mt-2">
                                                    Belum ada koleksi
                                                </div>
                                                <small>Collector ini belum menambahkan merchandise.</small>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="tab-wishlist">
                                    <div class="row g-3">
                                        <?php foreach($wishlist as $it): $target=targetIdol($it); $foto=!empty($it['foto'])?'../uploads/merchandise/'.rawurlencode($it['foto']):''; ?>
                                        <div class="col-md-6">
                                            <div class="item-card">
                                                <?php if($foto): ?><img class="item-photo" src="<?= h($foto) ?>" alt="<?= h($it['nama_merchandise']) ?>" data-bs-toggle="modal" data-bs-target="#photoModal" data-photo="<?= h($foto) ?>" data-title="<?= h($it['nama_merchandise']) ?>"><?php else: ?>
                                                <div class="item-placeholder">
                                                    <i class="bi bi-heart"></i>
                                                </div>
                                                <?php endif; ?>
                                                <div class="item-body">
                                                    <div class="item-name">
                                                        <?= h($it['nama_merchandise']) ?>
                                                    </div>
                                                    <div class="detail-line">
                                                        <i class="bi bi-tag"></i><?= h($it['nama_kategori']) ?>
                                                    </div>
                                                    <div class="detail-line">
                                                        <i class="bi bi-stars"></i><?= h($target) ?>
                                                    </div>
                                                    <div class="detail-line">
                                                        <i class="bi bi-calendar3"></i><?= h(tanggalItem($it['tanggal_ditambahkan'] ?? '')) ?>
                                                    </div>
                                                    <?php if(trim((string)$it['deskripsi'])!==''): ?>
                                                    <div class="detail-line">
                                                        <i class="bi bi-card-text"></i><?= nl2br(h($it['deskripsi'])) ?>
                                                    </div>
                                                    <?php endif; ?><?php if($foto): ?>
                                                    <button class="btn btn-sm btn-outline-secondary mt-3" data-bs-toggle="modal" data-bs-target="#photoModal" data-photo="<?= h($foto) ?>
                                                        " data-title="<?= h($it['nama_merchandise']) ?>"><i class="bi bi-zoom-in me-1"></i>Lihat Foto
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?><?php if(!$wishlist): ?>
                                        <div class="col-12">
                                            <div class="empty-state">
                                                <i class="bi bi-heart fs-2"></i>
                                                <div class="fw-semibold mt-2">
                                                    Wishlist masih kosong
                                                </div>
                                                <small>Collector ini belum menambahkan wishlist.</small>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 rounded-4">
                            <div class="modal-header">
                                <h5 class="modal-title" id="photoTitle">Foto Merchandise</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                <img id="photoPreview" class="detail-modal-img" src="" alt="Foto merchandise">
                            </div>
                        </div>
                    </div>
                </div>
                <script>document.getElementById('photoModal').addEventListener('show.bs.modal',function(e){const t=e.relatedTarget;document.getElementById('photoPreview').src=t.dataset.photo;document.getElementById('photoTitle').textContent=t.dataset.title||'Foto Merchandise';});</script>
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