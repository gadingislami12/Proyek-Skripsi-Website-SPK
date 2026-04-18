<?php
require 'config.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $kode = trim($_POST['kode_keluarga']);

    if($kode == ''){
        $error = 'Kode keluarga wajib diisi';
    } else {

        $stmt = $mysqli->prepare("
            SELECT id, kode_keluarga, nama_penduduk
            FROM penduduk
            WHERE kode_keluarga = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows === 1){
            $row = $res->fetch_assoc();

            // SESSION LOGIN WARGA
            $_SESSION['kode_keluarga']  = $row['kode_keluarga'];
            $_SESSION['nama_penduduk']  = $row['nama_penduduk'];
            $_SESSION['penduduk_id']    = $row['id'];

            header("Location: dashboard_warga.php");
            exit;
        } else {
            $error = 'Kode keluarga tidak ditemukan';
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Warga</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:linear-gradient(135deg,#0d6efd,#0dcaf0);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}
.card-login{
    width:380px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}
</style>
</head>
<body>

<div class="card card-login">
<div class="card-body p-4">

<h4 class="text-center fw-bold text-primary mb-3">
    Login Warga
</h4>

<p class="text-center text-muted mb-4">
    Masukkan <b>Kode Keluarga</b> untuk melihat hasil bantuan
</p>

<?php if($error): ?>
<div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Kode Keluarga</label>
        <input type="text" name="kode_keluarga" class="form-control" placeholder="Contoh: KK-0001" required>
    </div>

    <button class="btn btn-primary w-100">
        <i class="bi bi-box-arrow-in-right"></i> Login
    </button>
</form>

<div class="text-center mt-3">
    <a href="login.php" class="text-decoration-none">
        Login Admin
    </a>
</div>

</div>
</div>

</body>
</html>
