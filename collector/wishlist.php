<?php
session_start();
include_once("../config.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'collector') {
header("Location: ../index.php");
exit;
}

$db = new Database();
require_once __DIR__ . '/foto_helper.php';
$userId = (int)$_SESSION['id'];
$pesan = "";

function e($value) {
return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function ambilTargetWishlist($db, $tipe, $targetId) {
$targetId = (int)$targetId;

if ($tipe === 'anggota') {
$data = $db->selectData(
"SELECT id FROM anggota_grup WHERE id = ?",
[$targetId]
);
return $data ? [null, (int)$data[0]['id']] : [null, null];
}

if ($tipe === 'grup') {
$data = $db->selectData(
"SELECT id FROM grup_idol WHERE id = ? AND jenis = 'Grup'",
[$targetId]
);
return $data ? [(int)$data[0]['id'], null] : [null, null];
}

if ($tipe === 'soloist') {
$data = $db->selectData(
"SELECT id FROM grup_idol WHERE id = ? AND jenis = 'Soloist'",
[$targetId]
);
return $data ? [(int)$data[0]['id'], null] : [null, null];
}

return [null, null];
}

// Tambah wishlist
if (isset($_POST['tambah'])) {
$nama = trim($_POST['nama_merchandise'] ?? '');
$kategoriId = (int)($_POST['kategori_id'] ?? 0);
$deskripsi = trim($_POST['deskripsi'] ?? '');
$tipe = $_POST['tipe_target'] ?? '';
$targetId = (int)($_POST['target_id'] ?? 0);

[$grupId, $anggotaId] = ambilTargetWishlist($db, $tipe, $targetId);
try { $fotoBaru = uploadFotoMerchandise('foto', $uploadDir); } catch (RuntimeException $e) { $pesan = $e->getMessage(); $fotoBaru = null; }

if ($nama !== '' && $kategoriId > 0 &&
($grupId !== null || $anggotaId !== null) && !$pesan) {

$db->executeData(
"INSERT INTO wishlist
(user_id, kategori_id, grup_idol_id, anggota_grup_id,
nama_merchandise, deskripsi, foto)
VALUES (?, ?, ?, ?, ?, ?, ?)",
[$userId, $kategoriId, $grupId, $anggotaId, $nama, $deskripsi, $fotoBaru]
);

header("Location: wishlist.php?status=ditambah");
exit;
}

if (!$pesan) $pesan = "Lengkapi nama merchandise, kategori, dan pilihan grup/anggota/soloist.";
}

// Edit wishlist
if (isset($_POST['ubah'])) {
$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama_merchandise'] ?? '');
$kategoriId = (int)($_POST['kategori_id'] ?? 0);
$deskripsi = trim($_POST['deskripsi'] ?? '');
$tipe = $_POST['tipe_target'] ?? '';
$targetId = (int)($_POST['target_id'] ?? 0);

[$grupId, $anggotaId] = ambilTargetWishlist($db, $tipe, $targetId);
try { $fotoBaru = uploadFotoMerchandise('foto', $uploadDir); } catch (RuntimeException $e) { $pesan = $e->getMessage(); $fotoBaru = null; }

if ($id > 0 && $nama !== '' && $kategoriId > 0 &&
($grupId !== null || $anggotaId !== null) && !$pesan) {

if ($fotoBaru) {
$db->executeData("UPDATE wishlist SET kategori_id=?, grup_idol_id=?, anggota_grup_id=?, nama_merchandise=?, deskripsi=?, foto=? WHERE id=? AND user_id=?", [$kategoriId,$grupId,$anggotaId,$nama,$deskripsi,$fotoBaru,$id,$userId]);
} else {
$db->executeData("UPDATE wishlist SET kategori_id=?, grup_idol_id=?, anggota_grup_id=?, nama_merchandise=?, deskripsi=? WHERE id=? AND user_id=?", [$kategoriId,$grupId,$anggotaId,$nama,$deskripsi,$id,$userId]);
}

header("Location: wishlist.php?status=diubah");
exit;
}

if (!$pesan) $pesan = "Data belum lengkap atau pilihan target tidak valid.";
}

// Hapus wishlist
if (isset($_POST['hapus'])) {
$id = (int)($_POST['id'] ?? 0);

$db->executeData(
"DELETE FROM wishlist WHERE id = ? AND user_id = ?",
[$id, $userId]
);

header("Location: wishlist.php?status=dihapus");
exit;
}

// Ambil data pilihan
$kategori = $db->selectData(
"SELECT * FROM kategori ORDER BY nama_kategori ASC"
);

$grup = $db->selectData(
"SELECT * FROM grup_idol WHERE jenis = 'Grup' ORDER BY nama ASC"
);

$soloist = $db->selectData(
"SELECT * FROM grup_idol WHERE jenis = 'Soloist' ORDER BY nama ASC"
);

$anggota = $db->selectData(
"SELECT a.id, a.nama_idol, g.nama AS nama_grup
FROM anggota_grup a
JOIN grup_idol g ON a.grup_id = g.id
ORDER BY g.nama ASC, a.nama_idol ASC"
);

// Ambil wishlist milik Collector yang sedang login
$dataWishlist = $db->selectData(
"SELECT w.*, kat.nama_kategori,
g.nama AS nama_grup, g.jenis AS jenis_grup,
a.nama_idol, gp.nama AS grup_anggota
FROM wishlist w
JOIN kategori kat ON w.kategori_id = kat.id
LEFT JOIN grup_idol g ON w.grup_idol_id = g.id
LEFT JOIN anggota_grup a ON w.anggota_grup_id = a.id
LEFT JOIN grup_idol gp ON a.grup_id = gp.id
WHERE w.user_id = ?
ORDER BY w.tanggal_ditambahkan DESC",
[$userId]
);

$status = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>My Wishlist | MERCHA</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="../assets/css/style.css" rel="stylesheet">

        <style>
        body {
        font-family: 'Poppins', sans-serif;
        background: #fff8fb;
        }

        .main-content {
        padding: 30px;
        }

        .content-card {
        background: white;
        border: 1px solid #f4e3ec;
        border-radius: 16px;
        padding: 22px;
        }

        .btn-pink {
        background: #d982a8;
        color: white;
        border: 0;
        }

        .btn-pink:hover {
        background: #c66d95;
        color: white;
        }

        .table th {
        color: #91647a;
        font-weight: 600;
        }

        .modal-content {
        border: 0;
        border-radius: 16px;
        }

        .modal-header {
        border-bottom: 1px solid #f4e3ec;
        }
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
                                <a href="dashboard.php" class="nav-link"><i class="nav-icon bi bi-grid-1x2"></i><p>Dashboard</p></a>
                            </li>
                            <li class="nav-header">
                                MY MERCHANDISE
                            </li>
                            <li class="nav-item">
                                <a href="koleksi.php" class="nav-link"><i class="nav-icon bi bi-collection"></i><p>My Collection</p></a>
                            </li>
                            <li class="nav-item">
                                <a href="wishlist.php" class="nav-link active"><i class="nav-icon bi bi-heart"></i><p>My Wishlist</p></a>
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

                    <div class="mb-4">
                        <h3 class="fw-bold mb-1">My Wishlist</h3>
                        <p class="text-muted mb-0">Simpan merchandise yang ingin kamu miliki.</p>
                    </div>

                    <?php if ($pesan): ?>
                    <div class="alert alert-warning">
                        <?= e($pesan) ?>
                    </div>
                    <?php endif; ?>

                    <?php if ($status): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        Data wishlist berhasil diproses.
                        <button type="button" class="btn-close" data-bs-dismiss="alert">
                        </button>
                    </div>
                    <?php endif; ?>

                    <!-- Form Tambah Wishlist -->
                    <div class="content-card mb-4">
                        <h5 class="fw-semibold mb-3">Tambah Wishlist</h5>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Nama Merchandise
                                    </label>
                                    <input type="text" name="nama_merchandise" class="form-control"
                                    placeholder="Contoh: SEVENTEEN Lightstick Ver. 3" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        Kategori
                                    </label>
                                    <select name="kategori_id" class="form-select" required>
                                        <option value="">
                                            Pilih kategori
                                        </option>
                                        <?php foreach ($kategori as $k): ?>
                                        <option value="<?= e($k['id']) ?>">
                                            <?= e($k['nama_kategori']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        Jenis Idol
                                    </label>
                                    <select name="tipe_target" id="tipeTarget" class="form-select" required>
                                        <option value="">
                                            Pilih jenis
                                        </option>
                                        <option value="grup">
                                            Grup
                                        </option>
                                        <option value="anggota">
                                            Anggota Grup
                                        </option>
                                        <option value="soloist">
                                            Soloist
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label">
                                        Pilih Grup / Idol
                                    </label>
                                    <select name="target_id" id="targetId" class="form-select" required disabled>
                                        <option value="">
                                            Pilih jenis terlebih dahulu
                                        </option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">
                                        Deskripsi
                                    </label>
                                    <textarea name="deskripsi" class="form-control" rows="2"
                                placeholder="Keterangan tambahan (opsional)"></textarea>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    Foto Merchandise (opsional)
                                </label>
                                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                <small class="text-muted">JPG atau PNG· maksimal 4 MB.</small>
                            </div>
                        </div>

                        <button type="submit" name="tambah" class="btn btn-pink mt-3">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Wishlist
                        </button>
                    </form>
                </div>

                <!-- Daftar Wishlist -->
                <div class="content-card">
                    <h5 class="fw-semibold mb-3">Daftar Wishlist</h5>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>
                                        Foto
                                    </th>
                                    <th>
                                        Merchandise
                                    </th>
                                    <th>
                                        Kategori
                                    </th>
                                    <th>
                                        Grup / Idol
                                    </th>
                                    <th>
                                        Deskripsi
                                    </th>
                                    <th>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($dataWishlist as $item): ?>

                                <?php
                                if ($item['anggota_grup_id']) {
                                $namaTarget = $item['nama_idol'] . ' (' . $item['grup_anggota'] . ')';
                                $tipeTarget = 'anggota';
                                $idTarget = $item['anggota_grup_id'];
                                } else {
                                $namaTarget = $item['nama_grup'] ?? '-';
                                $tipeTarget = strtolower($item['jenis_grup'] ?? '');
                                $idTarget = $item['grup_idol_id'];
                                }
                                ?>

                                <tr>
                                    <td>
                                        <?php if (!empty($item['foto'])): ?><img src="../uploads/merchandise/<?= e($item['foto']) ?>" alt="Foto merchandise" style="width:64px;height:64px;object-fit:cover;border-radius:10px"><?php else: ?><span class="text-muted small">Belum ada</span><?php endif; ?>
                                    </td>
                                    <td class="fw-semibold">
                                        <?= e($item['nama_merchandise']) ?>
                                    </td>
                                    <td>
                                        <?= e($item['nama_kategori']) ?>
                                    </td>
                                    <td>
                                        <?= e($namaTarget) ?>
                                    </td>
                                    <td>
                                        <?= e($item['deskripsi']) ?>
                                    </td>

                                    <td class="text-nowrap">
                                        <button type="button"
                                        class="btn btn-sm btn-outline-primary btn-edit"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditWishlist"
                                        data-id="<?= e($item['id']) ?>"
                                        data-nama="<?= e($item['nama_merchandise']) ?>"
                                        data-kategori="<?= e($item['kategori_id']) ?>"
                                        data-tipe="<?= e($tipeTarget) ?>"
                                        data-target="<?= e($idTarget) ?>"
                                        data-deskripsi="<?= e($item['deskripsi']) ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?= e($item['id']) ?>">
                                        <button type="submit" name="hapus"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Hapus wishlist ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <?php endforeach; ?>

                        <?php if (!$dataWishlist): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Wishlist kamu masih kosong.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Modal Edit Wishlist -->
    <div class="modal fade" id="modalEditWishlist" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold">Edit Wishlist</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    Nama Merchandise
                                </label>
                                <input type="text" name="nama_merchandise"
                                id="editNama" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Kategori
                                </label>
                                <select name="kategori_id" id="editKategori"
                                class="form-select" required>
                                <option value="">
                                    Pilih kategori
                                </option>
                                <?php foreach ($kategori as $k): ?>
                                <option value="<?= e($k['id']) ?>">
                                    <?= e($k['nama_kategori']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">
                                Jenis Idol
                            </label>
                            <select name="tipe_target" id="editTipeTarget"
                            class="form-select" required>
                            <option value="">
                                Pilih jenis
                            </option>
                            <option value="grup">
                                Grup
                            </option>
                            <option value="anggota">
                                Anggota Grup
                            </option>
                            <option value="soloist">
                                Soloist
                            </option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">
                            Pilih Grup / Idol
                        </label>
                        <select name="target_id" id="editTargetId"
                        class="form-select" required disabled>
                        <option value="">
                            Pilih jenis terlebih dahulu
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">
                        Deskripsi
                    </label>
                    <textarea name="deskripsi" id="editDeskripsi"
                class="form-control" rows="2"></textarea>
            </div>

            <div class="col-12">
                <label class="form-label">
                    Ganti Foto (opsional)
                </label>
                <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
            </div>
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
            Batal
        </button>
        <button type="submit" name="ubah" class="btn btn-pink">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
    </div>
</form>

</div>
</div>
</div>

<script>
const targetData = {
grup: [
<?php foreach ($grup as $g): ?>
{ id: <?= (int)$g['id'] ?>, nama: <?= json_encode($g['nama']) ?> },
<?php endforeach; ?>
],

anggota: [
<?php foreach ($anggota as $a): ?>
{
id: <?= (int)$a['id'] ?>,
nama: <?= json_encode($a['nama_idol'] . ' (' . $a['nama_grup'] . ')') ?>
},
<?php endforeach; ?>
],

soloist: [
<?php foreach ($soloist as $s): ?>
{ id: <?= (int)$s['id'] ?>, nama: <?= json_encode($s['nama']) ?> },
<?php endforeach; ?>
]
};

function isiPilihanTarget(tipe, selectTarget, pilihan = '') {
const data = targetData[tipe] || [];

selectTarget.innerHTML = '
<option value="">
    Pilih grup / idol
</option>
';

data.forEach(item => {
const option = document.createElement('option');
option.value = item.id;
option.textContent = item.nama;

if (String(item.id) === String(pilihan)) {
option.selected = true;
}

selectTarget.appendChild(option);
});

selectTarget.disabled = data.length === 0;
}

// Pilihan target pada form tambah
document.getElementById('tipeTarget').addEventListener('change', function () {
isiPilihanTarget(
this.value,
document.getElementById('targetId')
);
});

// Pilihan target pada modal edit
document.getElementById('editTipeTarget').addEventListener('change', function () {
isiPilihanTarget(
this.value,
document.getElementById('editTargetId')
);
});

// Mengisi data lama saat tombol edit diklik
document.querySelectorAll('.btn-edit').forEach(button => {
button.addEventListener('click', function () {
document.getElementById('editId').value = this.dataset.id;
document.getElementById('editNama').value = this.dataset.nama;
document.getElementById('editKategori').value = this.dataset.kategori;
document.getElementById('editDeskripsi').value = this.dataset.deskripsi;

const tipe = this.dataset.tipe;
const targetId = this.dataset.target;

document.getElementById('editTipeTarget').value = tipe;

isiPilihanTarget(
tipe,
document.getElementById('editTargetId'),
targetId
);
});
});
</script>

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
