<?php
session_start();
include_once("config.php");

$db = new Database();
$error = "";

if (isset($_POST['daftar'])) {
$user = trim($_POST['tuser']);
$pass = $_POST['tpass'];
$konfirmasi = $_POST['tkonfirmasi'];

if ($user == "") {
$error = "Username tidak boleh kosong!";
} elseif ($pass != $konfirmasi) {
$error = "Konfirmasi password tidak sesuai!";
} elseif ($db->authUser($user)) {
$error = "Username sudah digunakan!";
} else {
$data = [
'user' => $user,
'pass' => password_hash($pass, PASSWORD_DEFAULT),
'role' => 'collector'
];

$db->insert("users", $data);

header("Location: index.php?daftar=berhasil");
exit;
}
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>MERCHA - Registrasi</title>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="assets/css/style.css" rel="stylesheet">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
        html, body {
        min-height: 100%;
        margin: 0;
        background: #f9e2ec !important;
        background-image: none !important;
        }

        body {
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
        }

        .card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        }

        .card-header {
        background-color: #fff0f5;
        border-bottom: 1px solid #f5dce6;
        }

        .card-header h2 {
        color: #bd6b8c;
        }

        .btn-primary {
        background-color: #d982a5;
        border-color: #d982a5;
        }

        .btn-primary:hover {
        background-color: #c66e91;
        border-color: #c66e91;
        }
        </style>

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
        <link rel="stylesheet" href="assets/css/adminlte.min.css">
        <link rel="stylesheet" href="assets/css/mercha-adminlte.css">
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card shadow">
                        <div class="card-header text-center">
                            <h2>MERCHA</h2>
                            <p>Merchandise Archive</p>
                        </div>

                        <div class="card-body">
                            <h4 class="text-center mb-2">회원가입</h4>
                            <p class="text-center text-muted small mb-4">Create your MERCHA account</p>

                            <?php if ($error != "") { ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                            <?php } ?>

                            <form method="post">
                                <div class="mb-3">
                                    <label>
                                        Username
                                    </label>
                                    <input type="text" name="tuser"
                                    class="form-control"
                                    placeholder="Masukkan username" required>
                                </div>

                                <div class="mb-3">
                                    <label>
                                        Password
                                    </label>
                                    <input type="password" name="tpass"
                                    class="form-control"
                                    placeholder="Masukkan password" required>
                                </div>

                                <div class="mb-3">
                                    <label>
                                        Konfirmasi Password
                                    </label>
                                    <input type="password" name="tkonfirmasi"
                                    class="form-control"
                                    placeholder="Ulangi password" required>
                                </div>

                                <div class="d-grid">
                                    <input type="submit" name="daftar"
                                    class="btn btn-primary" value="Daftar">
                                </div>
                            </form>

                            <p class="text-center mt-3">
                            Sudah punya akun?
                            <a href="index.php">Login di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>