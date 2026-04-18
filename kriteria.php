<?php 
require 'config.php'; 
if(!isset($_SESSION['user_id'])){
    header('Location: login.php'); 
    exit; 
}

include 'inc/header.php';

/* -------------------------------
   TAMBAH KRITERIA
--------------------------------*/
if(isset($_POST['add'])){
    $nama   = $mysqli->real_escape_string($_POST['nama']);
    $bobot  = (float)$_POST['bobot'];
    $atribut = (int)$_POST['atribut']; // 1 = Benefit, 0 = Cost

    $stmt=$mysqli->prepare("INSERT INTO kriteria(nama,bobot,atribut) VALUES(?,?,?)");
    $stmt->bind_param('sdi',$nama,$bobot,$atribut);
    $stmt->execute();

    header("Location: kriteria.php");
    exit;
}

/* -------------------------------
   EDIT KRITERIA
--------------------------------*/
if(isset($_POST['edit'])){
    $id = (int)$_POST['id'];
    $nama = $mysqli->real_escape_string($_POST['nama']);
    $bobot = (float)$_POST['bobot'];
    $atribut = (int)$_POST['atribut'];

    $stmt = $mysqli->prepare("UPDATE kriteria SET nama=?, bobot=?, atribut=? WHERE id=?");
    $stmt->bind_param('sdii',$nama,$bobot,$atribut,$id);
    $stmt->execute();

    header("Location: kriteria.php");
    exit;
}

/* -------------------------------
   HAPUS KRITERIA
--------------------------------*/
if(isset($_GET['del'])){
    $id=(int)$_GET['del'];
    $stmt=$mysqli->prepare("DELETE FROM kriteria WHERE id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();

    header("Location: kriteria.php");
    exit;
}

$res=$mysqli->query("SELECT * FROM kriteria ORDER BY id ASC");
?>

<style>
.btn-edit { background:#0d6efd; color:#fff; }
.btn-edit:hover { background:#0b5ed7; color:#fff; }

.badge-benefit { background:#198754; }
.badge-cost { background:#dc3545; }

.card-modern h5 {
    font-weight: 700;
    font-size: 20px;
}
</style>

<div class="card card-modern">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="text-primary">
        <i class="bi bi-sliders"></i> Kriteria
    </h5>

    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="bi bi-plus-circle"></i> Tambah
    </button>
</div>

<table class="table table-hover table-striped datatable mt-3">
<thead class="table-primary">
<tr>
    <th>#</th>
    <th>Nama</th>
    <th>Bobot</th>
    <th>Atribut</th>
    <th width="150">Aksi</th>
</tr>
</thead>

<tbody>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['nama']) ?></td>
    <td><?= number_format($r['bobot'], 4) ?></td>
    <td>
        <?php if($r['atribut'] == 1): ?>
            <span class="badge badge-benefit">Benefit</span>
        <?php else: ?>
            <span class="badge badge-cost">Cost</span>
        <?php endif; ?>
    </td>

    <td>
        <button 
            class="btn btn-sm btn-edit"
            data-bs-toggle="modal"
            data-bs-target="#editModal"
            onclick='setEditData(
                "<?= $r['id'] ?>",
                "<?= htmlspecialchars($r['nama']) ?>",
                "<?= $r['bobot'] ?>",
                "<?= $r['atribut'] ?>"
            )'
        ><i class="bi bi-pencil-square"></i></button>

        <a class="btn btn-sm btn-danger" 
           href="kriteria.php?del=<?= $r['id'] ?>" 
           onclick="return confirm('Hapus kriteria ini?')">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>

<!-- =========================================
        MODAL TAMBAH
========================================= -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">

<form method="post">
<div class="modal-header bg-primary text-white">
    <h5 class="modal-title">Tambah Kriteria</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <div class="mb-2">
        <label>Nama</label>
        <input name="nama" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Bobot</label>
        <input name="bobot" type="number" step="0.01" class="form-control" value="1">
    </div>

    <div class="mb-2">
        <label>Atribut</label>
        <select name="atribut" class="form-control">
            <option value="1">Benefit</option>
            <option value="0">Cost</option>
        </select>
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

<!-- =========================================
        MODAL EDIT
========================================= -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">

<form method="post">
<input type="hidden" name="id" id="edit_id">

<div class="modal-header bg-primary text-white">
    <h5>Edit Kriteria</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">

    <div class="mb-2">
        <label>Nama</label>
        <input name="nama" id="edit_nama" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Bobot</label>
        <input name="bobot" id="edit_bobot" type="number" step="0.01" class="form-control">
    </div>

    <div class="mb-2">
        <label>Atribut</label>
        <select name="atribut" id="edit_atribut" class="form-control">
            <option value="1">Benefit</option>
            <option value="0">Cost</option>
        </select>
    </div>

</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary" name="edit">Simpan Perubahan</button>
</div>

</form>

</div>
</div>
</div>

<script>
function setEditData(id,nama,bobot,atribut){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_bobot').value = bobot;
    document.getElementById('edit_atribut').value = atribut;
}
</script>

<?php include 'inc/footer.php'; ?>
