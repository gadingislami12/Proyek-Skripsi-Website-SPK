<?php 
require 'config.php'; 
if(!isset($_SESSION['user_id'])){
    header('Location: login.php'); 
    exit; 
}
include 'inc/header.php';

$res = $mysqli->query("
    SELECT 
        p.id,
        p.nama,
        u.name AS user,
        p.data_created
    FROM perhitungan p 
    LEFT JOIN users u ON p.user_id = u.id 
    ORDER BY p.id DESC
");
?>

<style>
/* Animasi */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Card premium */
.history-card {
    border-radius: 18px;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(8px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.08);
    animation: fadeIn .7s ease-out;
}

/* Tabel premium */
.table-premium thead {
    background: #0d6efd;
    color: white;
}

.table-premium tbody tr {
    transition: 0.25s;
}

.table-premium tbody tr:hover {
    background: rgba(13,110,253,0.08);
    transform: scale(1.01);
}

/* Tombol */
.btn-premium {
    border-radius: 10px !important;
    padding: 6px 12px !important;
}

</style>


<div class="history-card p-4">

    <h4 class="text-primary fw-bold mb-4" style="animation: fadeIn .9s;">
        <i class="bi bi-clock-history me-2"></i>
        Riwayat Perhitungan
    </h4>

    <div class="table-responsive" style="animation: fadeIn 1s;">
        <table class="table table-bordered table-hover table-premium datatable align-middle">
            <thead class="text-center">
                <tr>
                    <th style="width:70px;">ID</th>
                    <th>Nama Perhitungan</th>
                    <th>User</th>
                    <th style="width:200px;">Tanggal Dibuat</th>
                    <th style="width:250px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php while($r = $res->fetch_assoc()): ?>
                <tr>
                    <td class="text-center">
                        <span class="badge bg-primary px-3 py-2" style="font-size:14px;">
                            <?php echo $r['id']; ?>
                        </span>
                    </td>

                    <td><?php echo e($r['nama']); ?></td>

                    <td><?php echo e($r['user'] ?: '—'); ?></td>

                    <td class="text-center">
                        <?php echo date("d-m-Y H:i", strtotime($r['data_created'])); ?>
                    </td>

                    <td class="text-center">

                        <!-- Lihat detail -->
                        <a class="btn btn-sm btn-primary btn-premium"
                           href="view_history.php?id=<?php echo $r['id']; ?>">
                           <i class="bi bi-eye"></i> Lihat
                        </a>

                        <!-- Download / Export -->
                        <a class="btn btn-sm btn-success btn-premium"
                           href="export_history.php?id=<?php echo $r['id']; ?>">
                           <i class="bi bi-download"></i> Export
                        </a>

                        <!-- Hapus file JSON -->
                        <a class="btn btn-sm btn-danger btn-premium"
                           href="history_delete_file.php?id=<?php echo $r['id']; ?>"
                           onclick="return confirm('Yakin ingin menghapus file JSON dari riwayat ini? File tidak dapat dikembalikan.');">
                           <i class="bi bi-trash"></i> Hapus File
                        </a>

                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include 'inc/footer.php'; ?>
