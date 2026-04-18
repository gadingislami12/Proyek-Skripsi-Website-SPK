<?php
require 'config.php';

if(isset($_SESSION['user_id'])){
    header("Location: dashboard.php");
    exit;
}

$msg = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, name FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($row = $res->fetch_assoc()){
        if(password_verify($password, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $msg = "Username atau password salah";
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
    <div class="col-md-4">

      <div class="login-card">

        <h3 class="login-title mb-3 text-center">Login</h3>

        <?php if($msg): ?>
            <div class="alert alert-danger text-center" style="animation: fadeInUp .8s;">
                <?php echo e($msg); ?>
            </div>
        <?php endif; ?>

        <form method="post">

          <div class="mb-3" style="animation: fadeInUp 0.9s;">
            <label class="form-label">Username</label>
            <input 
                class="form-control form-control-lg"
                name="username"
                placeholder="Masukkan username"
                required
            >
          </div>

          <div class="mb-3" style="animation: fadeInUp 1s;">
            <label class="form-label">Password</label>
            <input 
                type="password"
                class="form-control form-control-lg"
                name="password"
                placeholder="Masukkan password"
                required
            >
          </div>

          <button class="btn btn-primary w-100 btn-lg mt-2" style="animation: fadeInUp 1.1s;">
            Masuk
          </button>
        </form>

        <div class="text-center mt-4" style="animation: fadeInUp 1.2s;">

        <a href="create_admin.php" class="btn btn-outline-primary w-100 btn-lg mb-2">
        <i class="bi bi-person-plus"></i> Buat Admin Baru
        </a>

        <a href="login_warga.php" class="btn btn-outline-success w-100 btn-lg">
        <i class="bi bi-people-fill"></i> Login Warga
        </a>

</div>


      </div>

    </div>
  </div>
</div>

<?php include 'inc/footer.php'; ?>
