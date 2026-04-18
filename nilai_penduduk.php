<?php 
require 'config.php'; 
if(!isset($_SESSION['user_id'])){
    header('Location: login.php'); 
    exit; 
}

/* ============================================================
   FUNGSI: Generate Option HTML
============================================================ */
function getPendudukOptions($mysqli){
    $html = "";
    $q = $mysqli->query("
        SELECT id, nama_penduduk, kode_keluarga
        FROM penduduk
        ORDER BY nama_penduduk ASC
    ");
    while($r = $q->fetch_assoc()){
        $html .= "<option value='{$r['id']}'>
                    {$r['nama_penduduk']} - {$r['kode_keluarga']}
                  </option>";
    }
    return $html;
}

function getKriteriaOptions($mysqli){
    $html = "";
    $q = $mysqli->query("SELECT id, nama FROM kriteria ORDER BY id ASC");
    while($r = $q->fetch_assoc()){
        $html .= "<option value='{$r['id']}'>{$r['nama']}</option>";
    }
    return $html;
}

include 'inc/header.php';

/* ============================================================
   TAMBAH / UPDATE NILAI
============================================================ */
if(isset($_POST['save'])){

    $penduduk = (int)$_POST['penduduk'];
    $kr       = (int)$_POST['kr'];
    $val      = (float)$_POST['val'];
    $id_edit  = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if($id_edit > 0){
        $stmt = $mysqli->prepare("
            UPDATE nilai_penduduk 
            SET id_penduduk=?, id_kriteria=?, nilai=? 
            WHERE id=?
        ");
        $stmt->bind_param("iidi", $penduduk, $kr, $val, $id_edit);
        $stmt->execute();
    } else {
        $stmt = $mysqli->prepare("
            SELECT id 
            FROM nilai_penduduk 
            WHERE id_penduduk=? AND id_kriteria=? 
            LIMIT 1
        ");
        $stmt->bind_param("ii", $penduduk, $kr);
        $stmt->execute();
        $res = $stmt->get_result();

        if($row = $res->fetch_assoc()){
            $u = $mysqli->prepare("
                UPDATE nilai_penduduk SET nilai=? WHERE id=?
            ");
            $u->bind_param("di", $val, $row['id']);
            $u->execute();
        } else {
            $i = $mysqli->prepare("
                INSERT INTO nilai_penduduk(id_penduduk,id_kriteria,nilai)
                VALUES(?,?,?)
            ");
            $i->bind_param("iid", $penduduk, $kr, $val);
            $i->execute();
        }
    }

    header("Location: nilai_penduduk.php");
    exit;
}

/* ============================================================
   HAPUS NILAI
============================================================ */
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];
    $d = $mysqli->prepare("DELETE FROM nilai_penduduk WHERE id=?");
    $d->bind_param("i", $id);
    $d->execute();

    header("Location: nilai_penduduk.php");
    exit;
}

/* ============================================================
   LOAD DATA TABEL (URUT DARI AWAL MASUK)
============================================================ */
$res = $mysqli->query("
    SELECT np.id,
           k.nama AS kriteria, 
           p.nama_penduduk AS penduduk,
           p.kode_keluarga AS kode,
           np.nilai,
           np.id_penduduk,
           np.id_kriteria
    FROM nilai_penduduk np
    JOIN penduduk p ON np.id_penduduk = p.id
    JOIN kriteria k ON np.id_kriteria = k.id
    ORDER BY np.id ASC
");
?>

<style>
.fade-premium { animation: fadeInUp .6s ease; }
@keyframes fadeInUp {
    from { opacity:0; transform:translateY(20px); }
    to   { opacity:1; transform:translateY(0); }
}

.table-premium thead {
    background: linear-gradient(45deg, #0d6efd, #0dcaf0);
    color:white;
}

.badge-nilai {
    background: linear-gradient(45deg, #0d6efd, #0a58ca);
    padding:6px 12px;
    border-radius:8px;
    color:white;
    font-weight:600;
}

.btn-premium {
    background: linear-gradient(45deg, #0d6efd, #0a58ca);
    color:white;
    border:none;
    padding:8px 16px;
    border-radius:10px;
}

.btn-edit {
    background:#0d6efd;
    color:white;
    padding:5px 10px;
    border-radius:8px;
}

.modal-header {
    background:linear-gradient(45deg, #0d6efd, #0dcaf0);
    color:white;
}
</style>

<div class="card card-modern fade-premium">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-list-check me-2"></i> Nilai Alternatif per Kriteria
    </h4>

    <button class="btn-premium btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah / Update
    </button>
</div>

<table class="table table-striped table-hover table-premium datatable">
<thead>
<tr>
    <th>No</th>
    <th>Penduduk</th>
    <th>Kriteria</th>
    <th>Nilai</th>
    <th width="150">Aksi</th>
</tr>
</thead>

<tbody>
<?php $no=1; while($r=$res->fetch_assoc()): ?>
<tr>
    <td><?= $no++ ?></td>
    <td>
        <?= e($r['penduduk']) ?><br>
        <small class="text-muted"><?= e($r['kode']) ?></small>
    </td>
    <td><?= e($r['kriteria']) ?></td>
    <td><span class="badge-nilai"><?= $r['nilai'] ?></span></td>
    <td>
        <button class="btn btn-sm btn-edit"
            data-bs-toggle="modal"
            data-bs-target="#editModal"
            onclick='setEditData(
                "<?= $r['id'] ?>",
                "<?= $r['id_penduduk'] ?>",
                "<?= $r['id_kriteria'] ?>",
                "<?= $r['nilai'] ?>"
            )'>
            <i class="bi bi-pencil"></i>
        </button>

        <a class="btn btn-sm btn-danger"
           href="nilai_penduduk.php?del=<?= $r['id'] ?>"
           onclick="return confirm('Hapus nilai ini?')">
           <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="post">
<div class="modal-header">
  <h5 class="modal-title">Tambah / Update Nilai</h5>
  <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
  <select name="penduduk" class="form-control mb-2"><?= getPendudukOptions($mysqli) ?></select>
  <select name="kr" class="form-control mb-2"><?= getKriteriaOptions($mysqli) ?></select>
  <input name="val" type="number" step="0.01" class="form-control" required>
</div>
<div class="modal-footer">
  <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
  <button class="btn-premium" name="save">Simpan</button>
</div>
</form>
</div>
</div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="post">
<input type="hidden" name="save" value="1">
<input type="hidden" name="id" id="edit_id">

<div class="modal-header">
  <h5 class="modal-title">Edit Nilai</h5>
  <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
  <select name="penduduk" id="edit_penduduk" class="form-control mb-2"></select>
  <select name="kr" id="edit_kr" class="form-control mb-2"></select>
  <input name="val" id="edit_val" type="number" step="0.01" class="form-control" required>
</div>

<div class="modal-footer">
  <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
  <button class="btn-premium">Simpan Perubahan</button>
</div>
</form>
</div>
</div>
</div>

<script>
let pendudukOptions = `<?= getPendudukOptions($mysqli) ?>`;
let kriteriaOptions = `<?= getKriteriaOptions($mysqli) ?>`;

function setEditData(id, penduduk, kr, nilai){
    edit_id.value = id;
    edit_penduduk.innerHTML = pendudukOptions;
    edit_kr.innerHTML = kriteriaOptions;
    edit_penduduk.value = penduduk;
    edit_kr.value = kr;
    edit_val.value = nilai;
}
</script>

<?php include 'inc/footer.php'; ?>
