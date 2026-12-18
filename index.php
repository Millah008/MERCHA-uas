<?php
session_start();
include_once("config.php");

$db = new Database();
$error = "";

if (isset($_SESSION['id'])) {
if ($_SESSION['role'] == 'admin') {
header("Location: admin/dashboard.php");
exit;
} elseif ($_SESSION['role'] == 'collector') {
header("Location: collector/dashboard.php");
exit;
}
}

if (isset($_POST['clogin'])) {
$user = trim($_POST['tuser']);
$pass = $_POST['tpass'];

$data = $db->authUser($user);

if ($data && password_verify($pass, $data['pass'])) {
$_SESSION['id'] = $data['id'];
$_SESSION['user'] = $data['user'];
$_SESSION['role'] = $data['role'];

if ($data['role'] == 'admin') {
header("Location: admin/dashboard.php");
} else {
header("Location: collector/dashboard.php");
}
exit;
} else {
$error = "Username atau password salah!";
}
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MERCHA - Login</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="assets/css/style.css" rel="stylesheet">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="assets/css/adminlte.min.css">
        <link rel="stylesheet" href="assets/css/mercha-adminlte.css">
    </head>

    <body class="login-page">

        <div class="container min-vh-100 d-flex align-items-center justify-content-center">
            <div class="card login-card shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="brand">MERCHA<span style="color:#d45d91">.</span></h2>
                        <p class="text-muted small">Merchandise Archive</p>
                    </div>

                    <h5 class="text-center mb-2">안녕하세요! ♡</h5>
                    <p class="text-center text-muted small mb-4">Welcome back to your collection space.</p>

                    <?php if ($error != "") { ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php } ?>

                    <?php if (isset($_GET['daftar'])) { ?>
                    <div class="alert alert-success">
                        Registrasi berhasil! Silakan login.
                    </div>
                    <?php } ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">
                                Username
                            </label>
                            <input type="text" name="tuser" class="form-control"
                            placeholder="Masukkan username" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password
                            </label>
                            <input type="password" name="tpass" class="form-control"
                            placeholder="Masukkan password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="clogin" class="btn btn-mercha">
                                Masuk
                            </button>
                        </div>
                    </form>

                    <p class="text-center small mt-4 mb-0">
                    Belum punya akun?
                    <a href="daftar.php" class="mercha-link">Daftar di sini</a>
                    </p>

                </div>
            </div>
        </div>

    </body>
</html>
