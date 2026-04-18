<?php
require 'config.php';

if(!isset($_SESSION['kode_keluarga'])){
    header("Location: login_warga.php");
    exit;
}

include 'inc/header.php';

$penduduk_id = $_SESSION['penduduk_id'];

/* ===================================================
   DATA STATUS WARGA LOGIN (TERAKHIR)
=================================================== */
$qMe = $mysqli->query("
    SELECT r.nilai_q, r.status,
           p.nama_penduduk, p.kode_keluarga
    FROM rekomendasi_bantuan r
    JOIN penduduk p ON r.penduduk_id = p.id
    JOIN perhitungan h ON r.perhitungan_id = h.id
    WHERE p.id = $penduduk_id
    ORDER BY h.id DESC
    LIMIT 1
");

$me = $qMe->fetch_assoc();

/* ===================================================
   DATA SEMUA WARGA (HASIL TERAKHIR)
=================================================== */
$qAll = $mysqli->query("
    SELECT p.nama_penduduk, p.kode_keluarga,
           r.nilai_q, r.status
    FROM rekomendasi_bantuan r
    JOIN penduduk p ON r.penduduk_id = p.id
    JOIN perhitungan h ON r.perhitungan_id = h.id
    WHERE h.id = (
        SELECT MAX(id) FROM perhitungan
    )
    ORDER BY r.nilai_q ASC
");
?>

<style>
.badge-layak{
    background:#198754;
}
.badge-tidak{
    background:#dc3545;
}
</style>

<div class="row">

<!-- ================================
     STATUS WARGA LOGIN
================================ -->
<div class="col-md-4">
<div class="card card-modern mb-4">
<div class="card-body">

<h5 class="fw-bold text-primary mb-3">
    Status Bantuan Anda
</h5>

<?php if(!$me): ?>
<div class="alert alert-warning">
    Belum ada perhitungan bantuan.
</div>
<?php else: ?>

<table class="table table-bordered">
<tr>
    <th>Kode Keluarga</th>
    <td><?= e($me['kode_keluarga']) ?></td>
</tr>
<tr>
    <th>Nama</th>
    <td><?= e($me['nama_penduduk']) ?></td>
</tr>
<tr>
    <th>Nilai Q</th>
    <td><b><?= number_format($me['nilai_q'],6) ?></b></td>
</tr>
<tr>
    <th>Status</th>
    <td>
        <span class="badge <?= $me['status']=='LAYAK'?'badge-layak':'badge-tidak' ?>">
            <?= $me['status'] ?>
        </span>
    </td>
</tr>
</table>

<?php endif; ?>

</div>
</div>
</div>

<!-- ================================
     DAFTAR SEMUA WARGA
================================ -->
<div class="col-md-8">
<div class="card card-modern">
<div class="card-body">

<h5 class="fw-bold text-primary mb-3">
    Daftar Hasil Bantuan Warga
</h5>

<table class="table table-bordered table-striped">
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
<?php
$rank = 1;
while($r = $qAll->fetch_assoc()):
?>
<tr class="<?= $r['kode_keluarga']==$_SESSION['kode_keluarga']?'table-warning':'' ?>">
    <td><?= $rank++ ?></td>
    <td><?= e($r['nama_penduduk']) ?></td>
    <td><?= e($r['kode_keluarga']) ?></td>
    <td><?= number_format($r['nilai_q'],6) ?></td>
    <td>
        <span class="badge <?= $r['status']=='LAYAK'?'badge-layak':'badge-tidak' ?>">
            <?= $r['status'] ?>
        </span>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<p class="text-muted mt-2">
    Baris berwarna kuning menunjukkan data Anda.
</p>

<a href="logout_warga.php" class="btn btn-danger mt-2">
    Logout
</a>

</div>
</div>
</div>

</div>

<?php include 'inc/footer.php'; ?>
