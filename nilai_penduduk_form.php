<?php 
require 'config.php';
if(!isset($_SESSION['user_id'])){ 
    header("Location: login.php"); 
    exit; 
}

include 'inc/header.php';

/* ------------------------------------------------
   LOAD DATA
-------------------------------------------------*/
$penduduk = $mysqli->query("SELECT * FROM penduduk ORDER BY nama_penduduk ASC");
$kriteria = $mysqli->query("SELECT * FROM kriteria ORDER BY id ASC");

/* ------------------------------------------------
   SIMPAN NILAI
-------------------------------------------------*/
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_penduduk = intval($_POST['id_penduduk']);

    foreach ($_POST['nilai'] as $id_kriteria => $nilai) {
        $nilai = floatval($nilai);

        // cek apakah nilai sudah ada
        $cek = $mysqli->query("
            SELECT id FROM nilai_penduduk
            WHERE id_penduduk=$id_penduduk 
            AND id_kriteria=$id_kriteria
            LIMIT 1
        ");

        if($cek->num_rows > 0){
            // update
            $row = $cek->fetch_assoc();
            $mysqli->query("
                UPDATE nilai_penduduk
                SET nilai=$nilai
                WHERE id=".$row['id']
            );
        } else {
            // insert
            $mysqli->query("
                INSERT INTO nilai_penduduk(id_penduduk,id_kriteria,nilai)
                VALUES($id_penduduk,$id_kriteria,$nilai)
            ");
        }
    }

    echo "<script>alert('Nilai berhasil disimpan!'); window.location='nilai_penduduk_form.php';</script>";
    exit;
}

?>

<!-- ===================================================================
     PREMIUM BLUE CSS
==================================================================== -->
<style>
.fade-premium {
    animation: fadeInUp .7s ease;
}
@keyframes fadeInUp {
    from { opacity:0; transform:translateY(20px); }
    to   { opacity:1; transform:translateY(0); }
}

.card-modern {
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.table-premium thead {
    background: linear-gradient(45deg, #0d6efd, #0dcaf0);
    color:white;
}

.badge-attr {
    padding:6px 12px;
    font-size:13px;
    border-radius:8px;
}

.badge-weight {
    background:#0dcaf0;
    padding:6px 12px;
    font-weight:bold;
    border-radius:8px;
}

.input-premium {
    border-radius:8px;
    border:1px solid #bcd0ff;
}

.input-premium:focus {
    border-color:#0d6efd;
    box-shadow:0 0 8px rgba(13,110,253,0.4);
}

.btn-premium {
    background:linear-gradient(45deg,#0d6efd,#0a58ca);
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:10px;
    transition:.2s;
}
.btn-premium:hover {
    transform:scale(1.05);
    color:white;
}

.select-premium {
    border-radius:8px;
    border:1px solid #bcd0ff;
    padding:10px;
}
.select-premium:focus {
    border-color:#0d6efd;
    box-shadow:0 0 6px rgba(13,110,253,0.4);
}

</style>

<!-- ===================================================================
     HTML CONTENT
==================================================================== -->

<div class="card card-modern fade-premium">
<div class="card-body">

<h4 class="text-primary fw-bold mb-3">
    <i class="bi bi-journal-check me-2"></i> Input Nilai Penduduk
</h4>

<form method="POST">

    <!-- PILIH PENDUDUK -->
    <div class="mb-3">
        <label class="form-label"><b>Pilih Penduduk</b></label>
        <select name="id_penduduk" id="selectPenduduk" class="form-control select-premium" required>
            <option value="">--- pilih penduduk ---</option>
            <?php while($p = $penduduk->fetch_assoc()): ?>
            <option value="<?= $p['id']; ?>">
                <?= htmlspecialchars($p['nama_penduduk']).' - '.$p['nik']; ?>
            </option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- TABEL NILAI -->
    <div class="table-responsive">
    <table class="table table-bordered table-striped table-premium mt-3">
        <thead>
            <tr>
                <th style="width:40%">Kriteria</th>
                <th style="width:20%">Atribut</th>
                <th style="width:20%">Bobot</th>
                <th style="width:20%">Nilai</th>
            </tr>
        </thead>
        <tbody id="tableNilai">

        <?php 
        mysqli_data_seek($kriteria, 0);
        while($k = $kriteria->fetch_assoc()): 
        ?>
        <tr>
            <td><b><?= htmlspecialchars($k['nama']); ?></b></td>

            <td>
                <span class="badge badge-attr <?= $k['atribut'] ? 'bg-success' : 'bg-danger' ?>">
                    <?= $k['atribut'] ? 'Benefit' : 'Cost'; ?>
                </span>
            </td>

            <td>
                <span class="badge-weight"><?= $k['bobot']; ?></span>
            </td>

            <td>
                <input 
                    type="number" 
                    class="form-control input-premium nilai-input"
                    step="0.01"
                    name="nilai[<?= $k['id']; ?>]"
                    required>
            </td>
        </tr>
        <?php endwhile; ?>

        </tbody>
    </table>
    </div>

    <button class="btn-premium mt-3">
        <i class="bi bi-save"></i> Simpan Nilai
    </button>

</form>

</div>
</div>

<!-- ===================================================================
     AUTO LOAD NILAI PENDUDUK
==================================================================== -->
<script>
document.getElementById("selectPenduduk").addEventListener("change", function(){

    let id = this.value;
    if(id === "") return;

    fetch("load_nilai.php?id_penduduk=" + id)
        .then(res => res.json())
        .then(data => {

            document.querySelectorAll(".nilai-input").forEach(input => {
                let kid = input.getAttribute("name").match(/\[(.*?)\]/)[1];
                input.value = data[kid] ?? "";
            });

        });
});
</script>

<?php include 'inc/footer.php'; ?>
