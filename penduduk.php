<?php
require 'config.php';
if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

include 'inc/header.php';

/* =====================================
   AUTO GENERATE KODE KELUARGA
===================================== */
function generateKodeKeluarga($mysqli){
    $q = $mysqli->query("
        SELECT kode_keluarga 
        FROM penduduk 
        WHERE kode_keluarga LIKE 'KK%'
        ORDER BY kode_keluarga DESC 
        LIMIT 1
    ");

    if($q && $q->num_rows > 0){
        $last = $q->fetch_assoc()['kode_keluarga'];
        $num  = (int) substr($last, 2);
        $num++;
    } else {
        $num = 1;
    }

    return 'KK' . str_pad($num, 4, '0', STR_PAD_LEFT);
}

function autoInsertNilaiPenduduk($mysqli, $penduduk_id){
    $q = $mysqli->query("SELECT id FROM kriteria");
    while($k = $q->fetch_assoc()){
        $stmt = $mysqli->prepare("
            INSERT INTO nilai_penduduk (id_penduduk, id_kriteria, nilai)
            VALUES (?, ?, 0)
        ");
        $stmt->bind_param("ii", $penduduk_id, $k['id']);
        $stmt->execute();
        $stmt->close();
    }
}

/* =====================================
   TAMBAH DATA
===================================== */
if(isset($_POST['add'])){
    $kode_keluarga = generateKodeKeluarga($mysqli);

    $nama        = trim($_POST['nama']);
    $alamat      = trim($_POST['alamat']);
    $pekerjaan   = trim($_POST['pekerjaan']);
    $penghasilan = (int)$_POST['penghasilan'];
    $tanggungan  = (int)$_POST['tanggungan'];

    $stmt = $mysqli->prepare("
        INSERT INTO penduduk
        (kode_keluarga, nama_penduduk, alamat, pekerjaan, penghasilan, tanggungan)
        VALUES (?,?,?,?,?,?)
    ");
    $stmt->bind_param(
        "ssssii",
        $kode_keluarga,
        $nama,
        $alamat,
        $pekerjaan,
        $penghasilan,
        $tanggungan
    );
    $stmt->execute();

    $penduduk_id = $stmt->insert_id;
    $stmt->close();

    autoInsertNilaiPenduduk($mysqli, $penduduk_id);

    header("Location: penduduk.php");
    exit;
}

/* =====================================
   EDIT DATA
===================================== */
if(isset($_POST['edit'])){
    $id          = (int)$_POST['id'];
    $nama        = trim($_POST['nama']);
    $alamat      = trim($_POST['alamat']);
    $pekerjaan   = trim($_POST['pekerjaan']);
    $penghasilan = (int)$_POST['penghasilan'];
    $tanggungan  = (int)$_POST['tanggungan'];

    $stmt = $mysqli->prepare("
        UPDATE penduduk SET
            nama_penduduk=?,
            alamat=?,
            pekerjaan=?,
            penghasilan=?,
            tanggungan=?
        WHERE id=?
    ");
    $stmt->bind_param(
        "sssiii",
        $nama,
        $alamat,
        $pekerjaan,
        $penghasilan,
        $tanggungan,
        $id
    );
    $stmt->execute();
    $stmt->close();

    header("Location: penduduk.php");
    exit;
}

/* =====================================
   HAPUS DATA
===================================== */
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];

    $mysqli->query("DELETE FROM nilai_penduduk WHERE id_penduduk=$id");
    $mysqli->query("DELETE FROM rekomendasi_bantuan WHERE penduduk_id=$id");
    $mysqli->query("DELETE FROM penduduk WHERE id=$id");

    header("Location: penduduk.php");
    exit;
}

/* =====================================
   LOAD DATA (MASUK PERTAMA → TERAKHIR)
===================================== */
$res = $mysqli->query("SELECT * FROM penduduk ORDER BY id ASC");
?>

<style>
.table-premium thead{
    background:linear-gradient(45deg,#0d6efd,#0dcaf0);
    color:#fff;
}
.btn-add-premium{
    background:linear-gradient(45deg,#0d6efd,#0a58ca);
    color:#fff;border:none;border-radius:10px;
}
.modal-header{
    background:linear-gradient(45deg,#0d6efd,#0dcaf0);
    color:#fff;
}
</style>

<div class="card card-modern">
<div class="card-body">

<div class="d-flex justify-content-between mb-3">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-people-fill me-2"></i> Data Penduduk
    </h4>
    <button class="btn-add-premium" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah
    </button>
</div>

<!-- 🔴 PENTING: class datatable HARUS ADA -->
<table class="table table-striped table-hover table-premium datatable">
<thead>
<tr>
    <th>No</th>
    <th>Kode Keluarga</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Pekerjaan</th>
    <th>Penghasilan</th>
    <th>Tanggungan</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php $no=1; while($r=$res->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><b><?= e($r['kode_keluarga']) ?></b></td>
    <td><?= e($r['nama_penduduk']) ?></td>
    <td><?= e($r['alamat']) ?></td>
    <td><?= e($r['pekerjaan']) ?></td>
    <td><?= number_format($r['penghasilan']) ?></td>
    <td><?= $r['tanggungan'] ?></td>
    <td>
        <button class="btn btn-sm btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#editModal"
            onclick='setEditData(
                "<?= $r['id'] ?>",
                "<?= e($r['kode_keluarga']) ?>",
                "<?= e($r['nama_penduduk']) ?>",
                "<?= e($r['alamat']) ?>",
                "<?= e($r['pekerjaan']) ?>",
                "<?= $r['penghasilan'] ?>",
                "<?= $r['tanggungan'] ?>"
            )'>
            <i class="bi bi-pencil"></i>
        </button>

        <a href="?del=<?= $r['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Hapus data?')">
           <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<form method="post">
<input type="hidden" name="id" id="edit_id">

<div class="modal-header">
    <h5 class="modal-title">Edit Penduduk</h5>
    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row g-2">

    <div class="col-md-6">
        <label>Kode Keluarga</label>
        <input type="text" id="edit_kode" class="form-control" readonly>
    </div>

    <div class="col-md-6">
        <label>Nama</label>
        <input type="text" name="nama" id="edit_nama" class="form-control" required>
    </div>

    <div class="col-md-12">
        <label>Alamat</label>
        <input type="text" name="alamat" id="edit_alamat" class="form-control">
    </div>

    <div class="col-md-6">
        <label>Pekerjaan</label>
        <input type="text" name="pekerjaan" id="edit_pekerjaan" class="form-control">
    </div>

    <div class="col-md-3">
        <label>Penghasilan</label>
        <input type="number" name="penghasilan" id="edit_penghasilan" class="form-control">
    </div>

    <div class="col-md-3">
        <label>Tanggungan</label>
        <input type="number" name="tanggungan" id="edit_tanggungan" class="form-control">
    </div>

</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button type="submit" name="edit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan Perubahan
    </button>
</div>

</form>

</div>
</div>
</div>

</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="post">
<div class="modal-header">
    <h5 class="modal-title">Tambah Penduduk</h5>
    <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body row g-2">
    <div class="col-md-6">
        <label>Kode Keluarga</label>
        <input class="form-control" value="<?= generateKodeKeluarga($mysqli) ?>" readonly>
    </div>
    <div class="col-md-6">
        <label>Nama</label>
        <input name="nama" class="form-control" required>
    </div>
    <div class="col-md-12">
        <label>Alamat</label>
        <input name="alamat" class="form-control">
    </div>
    <div class="col-md-6">
        <label>Pekerjaan</label>
        <input name="pekerjaan" class="form-control">
    </div>
    <div class="col-md-3">
        <label>Penghasilan</label>
        <input name="penghasilan" type="number" class="form-control">
    </div>
    <div class="col-md-3">
        <label>Tanggungan</label>
        <input name="tanggungan" type="number" value="0" class="form-control">
    </div>
</div>
<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary" name="add">Simpan</button>
</div>
</form>
</div>
</div>
</div>

<script>
function setEditData(id,kode,nama,alamat,pekerjaan,penghasilan,tanggungan){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_kode').value = kode;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_pekerjaan').value = pekerjaan;
    document.getElementById('edit_penghasilan').value = penghasilan;
    document.getElementById('edit_tanggungan').value = tanggungan;
}
</script>


<?php include 'inc/footer.php'; ?>
