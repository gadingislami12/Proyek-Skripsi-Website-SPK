<?php if(!isset($_SESSION)) session_start(); ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SPK Pendataan Desa</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Custom Blue UI -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* ======================
           SIDEBAR PREMIUM BLUE
        =======================*/
        .sidebar {
            width: 240px;
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd 0%, #0a58ca 100%);
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
            box-shadow: 4px 0 18px rgba(0,0,0,0.25);
            z-index: 1000;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateX(-40px); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }

        .sidebar h4 {
            font-weight: 700;
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
        }

        .sidebar .nav-link {
            color: #e2e6ea;
            padding: 12px 15px;
            margin-bottom: 7px;
            border-radius: 8px;
            transition: 0.25s;
            font-size: 15px;
        }

        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.18);
            transform: translateX(8px);
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.32);
            font-weight: 600;
            color: #fff;
        }

        .main-container {
            margin-left: 240px;
            padding: 30px;
            min-height: 100vh;
            background: #f5f7fb;
            animation: fadeIn 0.9s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>

</head>

<body>

<?php if(isset($_SESSION['user_id'])): ?>

<!-- =======================
     PAGE WRAPPER
=========================== -->
<div class="d-flex">

    <!-- =======================
         SIDEBAR PREM BIRU
    ============================ -->
    <aside class="sidebar">

        <h4><i class="bi bi-grid-fill me-2"></i>SPK Desa</h4>

        <nav class="nav flex-column mt-3">

            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>" 
               href="dashboard.php">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>

            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='penduduk.php'?'active':''; ?>" 
               href="penduduk.php">
                <i class="bi bi-people-fill me-2"></i> Penduduk
            </a>

            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='kriteria.php'?'active':''; ?>" 
               href="kriteria.php">
                <i class="bi bi-list-check me-2"></i> Kriteria
            </a>

            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='nilai_penduduk.php'?'active':''; ?>" 
               href="nilai_penduduk.php">
                <i class="bi bi-sliders me-2"></i> Nilai Alternatif
            </a>

            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='vikor.php'?'active':''; ?>" 
               href="vikor.php">
                <i class="bi bi-calculator-fill me-2"></i> Perhitungan VIKOR
            </a>

            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='history.php'?'active':''; ?>" 
               href="history.php">
                <i class="bi bi-clock-history me-2"></i> Riwayat
            </a>

            <a href="logout.php"
   onclick="return confirm('Apakah Anda yakin ingin logout?')"
   class="btn btn-danger">
   <i class="bi bi-box-arrow-right"></i> Logout
</a>

        </nav>
    </aside>

    <!-- =======================
         MAIN CONTENT
    ============================ -->
    <main class="main-container">

<?php else: ?>

<!-- Jika belum login, halaman login saja -->
<div class="container py-5">

<?php endif; ?>
