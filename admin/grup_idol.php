<?php
session_start();
require_once "../config.php";
if (!isset($_SESSION['id']) || ($_SESSION['role'] ?? '') !== 'admin') { header("Location: ../index.php"); exit; }
$db = new Database();
function esc($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$namaAdmin = esc($_SESSION['user'] ?? 'admin');
$pesan = '';
if (isset($_POST['tambah_anggota'])) {
$grupId=(int)($_POST['grup_id']??0); $nama=trim($_POST['nama_idol']??'');
$valid=$db->selectData("SELECT id FROM grup_idol WHERE id=? AND jenis='Grup'",[$grupId]);
if ($nama!=='' && $valid) { $db->executeData("INSERT INTO anggota_grup (grup_id,nama_idol) VALUES (?,?)",[$grupId,$nama]); header('Location: grup_idol.php?status=anggota'); exit; }
$pesan='Pilih grup dan isi nama anggota dengan benar.';
}
if (isset($_POST['hapus_anggota'])) {
$aid=(int)$_POST['anggota_id'];
$c1=$db->selectData("SELECT COUNT(*) total FROM koleksi WHERE anggota_grup_id=?",[$aid])[0]['total'];
$c2=$db->selectData("SELECT COUNT(*) total FROM wishlist WHERE anggota_grup_id=?",[$aid])[0]['total'];
if ($c1 || $c2) $pesan='Anggota tidak bisa dihapus karena masih digunakan koleksi/wishlist.';
else { $db->executeData("DELETE FROM anggota_grup WHERE id=?",[$aid]); header('Location: grup_idol.php?status=hapus_anggota'); exit; }
}
if (isset($_POST['hapus_data'])) {
$gid=(int)$_POST['data_id'];
$members=$db->selectData("SELECT id FROM anggota_grup WHERE grup_id=?",[$gid]);
$used=$db->selectData("SELECT COUNT(*) total FROM koleksi WHERE grup_idol_id=?",[$gid])[0]['total'] + $db->selectData("SELECT COUNT(*) total FROM wishlist WHERE grup_idol_id=?",[$gid])[0]['total'];
foreach($members as $m){ $used += $db->selectData("SELECT COUNT(*) total FROM koleksi WHERE anggota_grup_id=?",[(int)$m['id']])[0]['total']; $used += $db->selectData("SELECT COUNT(*) total FROM wishlist WHERE anggota_grup_id=?",[(int)$m['id']])[0]['total']; }
if($used) $pesan='Data tidak bisa dihapus karena masih digunakan pada koleksi atau wishlist.';
else { $db->executeData("DELETE FROM anggota_grup WHERE grup_id=?",[$gid]); $db->executeData("DELETE FROM grup_idol WHERE id=?",[$gid]); header('Location: grup_idol.php?status=hapus'); exit; }
}
$artist = strtoupper(trim($_GET['artist'] ?? ''));
if (!in_array($artist, ['ENHYPEN','ILLIT','EVAN'], true)) { $artist = ''; }
$grup = $artist && $artist !== 'EVAN'
? $db->selectData("SELECT * FROM grup_idol WHERE jenis='Grup' AND UPPER(nama)=? ORDER BY nama ASC", [$artist])
: ($artist === 'EVAN' ? [] : $db->selectData("SELECT * FROM grup_idol WHERE jenis='Grup' ORDER BY nama ASC"));
$solo = $artist === 'EVAN'
? $db->selectData("SELECT * FROM grup_idol WHERE jenis='Soloist' AND UPPER(nama)=? ORDER BY nama ASC", [$artist])
: ($artist ? [] : $db->selectData("SELECT * FROM grup_idol WHERE jenis='Soloist' ORDER BY nama ASC"));
$anggota = $db->selectData("SELECT a.id,a.nama_idol,a.grup_id,g.nama nama_grup FROM anggota_grup a JOIN grup_idol g ON a.grup_id=g.id " . ($artist && $artist !== 'EVAN' ? "WHERE UPPER(g.nama)=? " : "") . "ORDER BY g.nama,a.nama_idol", $artist && $artist !== 'EVAN' ? [$artist] : []);
$status=$_GET['status']??''; if($status==='anggota')$pesan='Anggota idol berhasil ditambahkan.'; elseif($status==='hapus')$pesan='Data berhasil dihapus.'; elseif($status==='hapus_anggota')$pesan='Anggota berhasil dihapus.';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>MERCHA - Grup & Idol</title>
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
                                <a href="grup_idol.php" class="nav-link active"><i class="nav-icon bi bi-stars"></i><p>Grup & Idol</p></a>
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
                        <small class="text-secondary">MERCHA / Grup & Idol</small>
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
                            <h4 class="welcome-title">Grup & Idol</h4><p class="welcome-text">Kelola grup, anggota idol, dan soloist. <?= $artist ? 'Filter: ' . esc($artist) : 'BELIFT LAB artist archive' ?></p>
                        </div>
                        <a href="form_grup_idol.php" class="btn btn-pink"><i class="bi bi-plus-lg me-1"></i>Tambah Grup / Soloist</a>
                    </div>
                    <?php if($pesan): ?>
                    <div class="alert alert-info mt-3">
                        <?=esc($pesan)?>
                    </div>
                    <?php endif; ?>
                    <div class="mb-2">
                        <a href="grup_idol.php" class="btn btn-sm btn-outline-secondary">Tampilkan Semua</a>
                    </div>
                    <div class="content-card mt-3">
                        <h6 class="fw-semibold mb-3">Daftar Grup</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>
                                            No.
                                        </th>
                                        <th>
                                            Nama Grup
                                        </th>
                                        <th>
                                            Anggota
                                        </th>
                                        <th>
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($grup as $i=>$g): $members=array_values(array_filter($anggota,fn($a)=>(int)$a['grup_id']===(int)$g['id'])); ?>
                                    <tr>
                                        <td>
                                            <?=$i+1?>
                                        </td>
                                        <td>
                                            <?=esc($g['nama'])?>
                                        </td>
                                        <td>
                                            <?php if($members): foreach($members as $m): ?><span class="badge text-bg-light me-1"><?=esc($m['nama_idol'])?></span>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
                                                <input type="hidden" name="anggota_id" value="<?=$m['id']?>">
                                                <button class="btn btn-sm btn-link text-danger p-0" name="hapus_anggota" title="Hapus anggota">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                            <?php endforeach; else: ?><span class="text-muted">Belum ada anggota</span><?php endif; ?>
                                        </td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-sm btn-outline-secondary" href="form_grup_idol.php?id=<?=$g['id']?>"><i class="bi bi-pencil"></i></a>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Hapus grup dan anggotanya?')">
                                                <input type="hidden" name="data_id" value="<?=$g['id']?>">
                                                <button name="hapus_data" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if(!$grup): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">
                                            Belum ada data grup.
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <form method="post" class="row g-2 align-items-end border-top pt-3 mt-3">
                            <div class="col-md-4">
                                <label class="form-label">
                                    Pilih Grup
                                </label>
                                <select name="grup_id" class="form-select" required>
                                    <option value="">
                                        Pilih grup
                                    </option>
                                    <?php foreach($grup as $g): ?>
                                    <option value="<?=$g['id']?>
                                        "><?=esc($g['nama'])?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">
                                    Nama Anggota Idol
                                </label>
                                <input name="nama_idol" class="form-control" placeholder="Contoh: Jungwon" required>
                            </div>
                            <div class="col-md-3">
                                <button name="tambah_anggota" class="btn btn-pink w-100">
                                    Tambah Anggota
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="content-card mt-4">
                        <h6 class="fw-semibold mb-3">Daftar Soloist</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>
                                            No.
                                        </th>
                                        <th>
                                            Nama Soloist
                                        </th>
                                        <th>
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($solo as $i=>$s): ?>
                                    <tr>
                                        <td>
                                            <?=$i+1?>
                                        </td>
                                        <td>
                                            <?=esc($s['nama'])?>
                                        </td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-sm btn-outline-secondary" href="form_grup_idol.php?id=<?=$s['id']?>"><i class="bi bi-pencil"></i></a>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Hapus soloist ini?')">
                                                <input type="hidden" name="data_id" value="<?=$s['id']?>">
                                                <button name="hapus_data" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?><?php if(!$solo): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            Belum ada data soloist.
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