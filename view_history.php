<?php 
require 'config.php'; 
if(!isset($_SESSION['user_id'])){
    header('Location: login.php'); 
    exit; 
}

$id = (int)($_GET['id'] ?? 0);

// Ambil data riwayat
$stmt = $mysqli->prepare("
    SELECT p.*, u.name AS user 
    FROM perhitungan p
    LEFT JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
    LIMIT 1
");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();

if(!$row = $res->fetch_assoc()){
    echo "Data riwayat tidak ditemukan.";
    exit;
}

// Decode JSON hasil perhitungan
$data = json_decode($row['hasil_json'], true);

include 'inc/header.php';
?>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Glass card premium */
.view-card {
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    animation: fadeIn .6s ease-out;
    padding: 25px;
}

/* Header premium */
.premium-header {
    font-weight: 700;
    color: #0d6efd;
}

/* Info box premium */
.info-box {
    background: linear-gradient(135deg, #e7f1ff, #ffffff);
    border-left: 4px solid #0d6efd;
    padding: 15px;
    border-radius: 12px;
    animation: fadeIn .9s ease-out;
}

/* Code viewer premium */
.code-box {
    background: #0d1b2a;
    color: #d8e9ff;
    border-radius: 10px;
    padding: 20px;
    max-height: 520px;
    overflow: auto;
    font-size: 14px;
    font-family: "Courier New", monospace;
    animation: fadeIn 1.1s ease-out;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.3);
}

/* Custom scroll */
.code-box::-webkit-scrollbar {
    width: 10px;
}
.code-box::-webkit-scrollbar-thumb {
    background: #0d6efd;
    border-radius: 10px;
}
.code-box::-webkit-scrollbar-track {
    background: #112240;
}

/* Buttons premium */
.btn-premium {
    border-radius: 10px !important;
    padding: 7px 14px !important;
    font-weight: 500;
    transition: .2s;
}
.btn-premium:hover {
    transform: scale(1.05);
}
</style>

<div class="view-card">

    <h4 class="premium-header mb-3">
        <i class="bi bi-journal-text"></i> Detail Riwayat Perhitungan
    </h4>

    <!-- Info Box -->
    <div class="info-box mb-3">
        <p><strong>Nama Perhitungan:</strong> <?= e($row['nama']); ?></p>
        <p><strong>Dibuat Oleh:</strong> <?= e($row['user'] ?: '—'); ?></p>
        <p><strong>Tanggal:</strong> <?= date("d-m-Y H:i", strtotime($row['data_created'])); ?></p>
    </div>

    <h6 class="fw-bold mb-2"><i class="bi bi-code-slash"></i> Data Perhitungan (JSON)</h6>

    <div class="code-box">
<pre><code><?= e(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></code></pre>
    </div>

    <div class="mt-4 d-flex gap-2">

        <a href="history.php" class="btn btn-secondary btn-premium">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <a class="btn btn-success btn-premium" href="export_history.php?id=<?= $id; ?>">
            <i class="bi bi-download"></i> Export JSON
        </a>

    </div>

</div>

<?php include 'inc/footer.php'; ?>
