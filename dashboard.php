<?php
require 'config.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
include 'inc/header.php';

/* ===============================
   STATISTIK
================================ */
$totPenduduk = $mysqli->query("SELECT COUNT(*) j FROM penduduk")->fetch_assoc()['j'];
$totKriteria = $mysqli->query("SELECT COUNT(*) j FROM kriteria")->fetch_assoc()['j'];
$totNilai    = $mysqli->query("SELECT COUNT(*) j FROM nilai_penduduk")->fetch_assoc()['j'];
$totHistory  = $mysqli->query("SELECT COUNT(*) j FROM perhitungan")->fetch_assoc()['j'];

/* ===============================
   PERHITUNGAN VIKOR TERAKHIR
================================ */
$last = $mysqli->query("
    SELECT id, hasil_json
    FROM perhitungan
    ORDER BY id DESC
    LIMIT 1
")->fetch_assoc();

$last_id = $last['id'] ?? 0;
$rankData = [];
$kuota = 5;

if($last){
    $json = json_decode($last['hasil_json'], true);
    if(isset($json['Q'])){
        asort($json['Q']);
        $rank = 1;

        foreach($json['Q'] as $idPenduduk => $q){

            $p = $mysqli->query("
                SELECT nama_penduduk, kode_keluarga
                FROM penduduk
                WHERE id = $idPenduduk
            ")->fetch_assoc();

            if($p){
                $rankData[] = [
                    'rank' => $rank,
                    'nama' => $p['nama_penduduk'],
                    'kode' => $p['kode_keluarga'],
                    'q'    => $q,
                    'status' => ($rank <= $kuota)
                        ? '<span class="badge bg-success">LAYAK</span>'
                        : '<span class="badge bg-danger">TIDAK LAYAK</span>'
                ];
                $rank++;
            }
        }
    }
}
?>

<style>
.dashboard-head{
    background:linear-gradient(135deg,#0d6efd,#0dcaf0);
    color:#fff;
    padding:25px;
    border-radius:16px;
}
.stat-card{
    border-radius:16px;
    padding:20px;
    color:#fff;
}
.premium-card{
    background:#fff;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}
</style>

<div class="dashboard-head mb-4">
    <h4>Dashboard Sistem Pendukung Keputusan</h4>
    <p class="mb-0">Metode VIKOR – Penentuan Bantuan Desa</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card bg-primary">
            <div>Penduduk</div>
            <h3><?= $totPenduduk ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-success">
            <div>Kriteria</div>
            <h3><?= $totKriteria ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-warning text-dark">
            <div>Nilai</div>
            <h3><?= $totNilai ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card bg-danger">
            <div>Riwayat</div>
            <h3><?= $totHistory ?></h3>
        </div>
    </div>
</div>

<div class="premium-card">
    <h4 class="fw-bold text-primary mb-3">Ranking VIKOR Terakhir</h4>

    <?php if(!$rankData): ?>
        <div class="alert alert-warning">
            Belum ada perhitungan VIKOR
        </div>
    <?php else: ?>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Rank</th>
                    <th>Nama Penduduk</th>
                    <th>Kode Keluarga</th>
                    <th>Nilai Q</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($rankData as $r): ?>
                <tr>
                    <td>
                        <span class="badge bg-primary">
                            <?= $r['rank'] ?>
                        </span>
                    </td>
                    <td><?= e($r['nama']) ?></td>
                    <td><?= e($r['kode']) ?></td>
                    <td><b><?= number_format($r['q'], 6) ?></b></td>
                    <td><?= $r['status'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <?php if($last_id > 0): ?>
            <a href="laporan_bantuan_pdf.php?id=<?= $last_id ?>"
               target="_blank"
               class="btn btn-danger btn-lg">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                Cetak Laporan PDF
            </a>
        <?php endif; ?>
    </div>

    <?php endif; ?>
</div>

<?php include 'inc/footer.php'; ?>
