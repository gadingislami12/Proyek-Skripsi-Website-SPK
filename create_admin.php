<?php
require 'config.php';

$msg = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(!$name || !$username || !$password){
        $msg = "Semua field wajib diisi";
    } else {

        // cek duplikat username
        $check = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $check->bind_param("s", $username);
        $check->execute();
        $res = $check->get_result();

        if($res->fetch_assoc()){
            $msg = "Username sudah digunakan!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $ins = $mysqli->prepare("INSERT INTO users (username, password, name) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $username, $hash, $name);

            if($ins->execute()){
                $success = "Akun berhasil dibuat! Sekarang Anda bisa login.";
            } else {
                $msg = "Gagal membuat akun: ".$mysqli->error;
            }
        }
    }
}

include 'inc/header.php';
?>

<style>
    body {
        background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
    }

    /* --- Fade In Animation --- */
    @keyframes fadeInUp {
        from { 
            opacity: 0; 
            transform: translateY(30px);
        }
        to { 
            opacity: 1; 
            transform: translateY(0);
        }
    }

    .login-card {
        border: none;
        border-radius: 15px;
        padding: 30px;
        background: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        animation: fadeInUp 0.8s ease-out;
    }

    .login-title {
        font-weight: 700;
        color: #0d6efd;
        animation: fadeInUp 1s ease-out;
    }

    /* Hover & Focus effects */
    .form-control {
        transition: 0.3s;
    }
    .form-control:focus {
        transform: scale(1.03);
        box-shadow: 0 0 10px rgba(13,110,253,0.6);
    }

    button {
        transition: 0.3s;
    }
    button:hover {
        transform: scale(1.03);
    }
</style>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="login-card">

        <h3 class="login-title mb-3 text-center">Buat Admin Baru</h3>

        <?php if($msg): ?>
            <div class="alert alert-danger text-center" style="animation: fadeInUp .8s;">
                <?php echo e($msg); ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="alert alert-success text-center" style="animation: fadeInUp .8s;">
                <?php echo e($success); ?>
            </div>
        <?php endif; ?>

        <form method="post">

          <div class="mb-3" style="animation: fadeInUp 0.9s;">
            <label class="form-label">Nama Lengkap</label>
            <input 
                class="form-control form-control-lg"
                name="name"
                placeholder="Masukkan nama"
                required
            >
          </div>

          <div class="mb-3" style="animation: fadeInUp 1s;">
            <label class="form-label">Username</label>
            <input 
                class="form-control form-control-lg"
                name="username"
                placeholder="Masukkan username"
                required
            >
          </div>

          <div class="mb-3" style="animation: fadeInUp 1.1s;">
            <label class="form-label">Password</label>
            <input 
                type="password"
                class="form-control form-control-lg"
                name="password"
                placeholder="Masukkan password"
                required
            >
          </div>

          <button class="btn btn-success w-100 btn-lg mt-2" style="animation: fadeInUp 1.2s;">
            Buat Akun
          </button>
        </form>

        <div class="text-center mt-4" style="animation: fadeInUp 1.3s;">
          <a href="login.php" class="btn btn-outline-primary w-100 btn-lg">
            Kembali ke Login
          </a>
        </div>

      </div>

    </div>
  </div>
</div>

<?php include 'inc/footer.php'; ?>
