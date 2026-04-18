<?php
require 'config.php';
if(!isset($_SESSION['user_id'])){
    header('Location: login.php'); 
    exit;
}
include 'inc/header.php';

/* ===============================
   LOAD DATA PENDUDUK (URUT RAPI)
================================ */
$alts = $mysqli->query("
    SELECT id, nama_penduduk, kode_keluarga
    FROM penduduk
    ORDER BY CAST(SUBSTRING(kode_keluarga,3) AS UNSIGNED) ASC,
             nama_penduduk ASC
");

$results = null;
$err = '';

/* ===============================
   PROSES VIKOR
================================ */
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $selected = $_POST['alts'] ?? [];
    $v = isset($_POST['v']) ? (float)$_POST['v'] : 0.5;
    if($v < 0 || $v > 1) $v = 0.5;

    if(count($selected) < 1){
        $err = "Pilih minimal 1 penduduk.";
    } else {

        /* ===============================
           AMBIL KRITERIA
        ================================ */
        $kriteria = [];
        $totalBobot = 0;

        $qk = $mysqli->query("SELECT * FROM kriteria ORDER BY id ASC");
        while($r = $qk->fetch_assoc()){
            $r['bobot']   = (float)$r['bobot'];
            $r['atribut'] = (int)$r['atribut'];
            $kriteria[$r['id']] = $r;
            $totalBobot += $r['bobot'];
        }

        if($totalBobot == 0){
            $err = "Total bobot kriteria = 0. Periksa data kriteria.";
        } else {

            foreach($kriteria as &$k){
                $k['w'] = $k['bobot'] / $totalBobot;
            }
            unset($k);

            /* ===============================
               MATRIKS NILAI
            ================================ */
            $matrix = [];
            $stmt = $mysqli->prepare("
                SELECT nilai 
                FROM nilai_penduduk
                WHERE id_penduduk=? AND id_kriteria=?
                LIMIT 1
            ");

            foreach($selected as $aid){
                foreach($kriteria as $kid => $k){
                    $stmt->bind_param("ii", $aid, $kid);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    $matrix[$aid][$kid] = $res->fetch_assoc()['nilai'] ?? 0;
                }
            }
            $stmt->close();

            /* ===============================
               fbest & fworst
            ================================ */
            $fbest = $fworst = [];
            foreach($kriteria as $kid => $k){
                $vals = array_column($matrix, $kid);
                if($k['atribut'] == 1){
                    $fbest[$kid]  = max($vals);
                    $fworst[$kid] = min($vals);
                } else {
                    $fbest[$kid]  = min($vals);
                    $fworst[$kid] = max($vals);
                }
            }

            /* ===============================
               NORMALISASI
            ================================ */
            $d = [];
            foreach($matrix as $aid => $row){
                foreach($kriteria as $kid => $k){
                    $den = $fbest[$kid] - $fworst[$kid];
                    $d[$aid][$kid] = ($den == 0) ? 0 : ($fbest[$kid] - $row[$kid]) / $den;
                }
            }

            /* ===============================
               HITUNG S & R
            ================================ */
            $S = $R = [];
            foreach($d as $aid => $row){
                $S[$aid] = 0;
                $R[$aid] = 0;
                foreach($row as $kid => $val){
                    $tmp = $kriteria[$kid]['w'] * $val;
                    $S[$aid] += $tmp;
                    if($tmp > $R[$aid]) $R[$aid] = $tmp;
                }
            }

            $Sbest = min($S); 
            $Sworst = max($S);
            $Rbest = min($R); 
            $Rworst = max($R);

            /* ===============================
            HITUNG Q (AMAN)
            ================================ */
            $Q = [];
            foreach($S as $aid => $Si){

            $QS = ($Sworst - $Sbest) == 0 ? 0 : ($Si - $Sbest) / ($Sworst - $Sbest);
            $QR = ($Rworst - $Rbest) == 0 ? 0 : ($R[$aid] - $Rbest) / ($Rworst - $Rbest);

            $Q[$aid] = ($v * $QS) + ((1 - $v) * $QR);
            }

            /* ===============================
               SIMPAN HASIL
            ================================ */
            $json = json_encode([
                'S'=>$S,
                'R'=>$R,
                'Q'=>$Q,
                'matrix'=>$matrix,
                'kriteria'=>$kriteria,
                'v'=>$v
            ]);

            $stmt = $mysqli->prepare("
                INSERT INTO perhitungan(nama,user_id,data_created,hasil_json)
                VALUES(?,?,NOW(),?)
            ");
            $nama = "Perhitungan VIKOR ".date('Y-m-d H:i:s');
            $uid  = $_SESSION['user_id'];
            $stmt->bind_param("sis", $nama, $uid, $json);
            $stmt->execute();
            $history_id = $mysqli->insert_id;
            $stmt->close();

            /* ===============================
               SIMPAN STATUS
            ================================ */
            $kuota = 5;
            $rank = 1;

            $rec = $mysqli->prepare("
                INSERT INTO rekomendasi_bantuan
                (perhitungan_id, penduduk_id, nilai_q, status)
                VALUES (?,?,?,?)
            ");

            foreach($Q as $pid => $qv){
                $status = ($rank <= $kuota) ? 'LAYAK' : 'TIDAK LAYAK';
                $rec->bind_param("iids", $history_id, $pid, $qv, $status);
                $rec->execute();
                $rank++;
            }
            $rec->close();

            $results = ['Q'=>$Q];
        }
    }
}
?>

<!-- ===============================
     TAMPILAN
================================ -->
<div class="card card-modern">
<div class="card-body">

<h4 class="text-primary fw-bold mb-3">
    <i class="bi bi-calculator"></i> Perhitungan VIKOR
</h4>

<?php if($err): ?>
<div class="alert alert-danger"><?= $err ?></div>
<?php endif; ?>

<form method="post">

<!-- PILIH SEMUA -->
<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" id="checkAll">
    <label class="form-check-label fw-bold" for="checkAll">
        Pilih Semua Penduduk
    </label>
</div>

<label class="fw-bold">Daftar Penduduk</label>
<select name="alts[]" id="pendudukSelect" multiple class="form-control mb-3" size="10">
<?php while($a=$alts->fetch_assoc()): ?>
<option value="<?= $a['id'] ?>">
    <?= e($a['kode_keluarga'].' - '.$a['nama_penduduk']) ?>
</option>
<?php endwhile; ?>
</select>

<label class="fw-bold">Parameter v</label>
<input type="number" name="v" step="0.01" min="0" max="1"
       value="0.5" class="form-control mb-3">

<button class="btn btn-primary">
    <i class="bi bi-play-fill"></i> Proses VIKOR
</button>
</form>


<?php if($results): ?>
<hr>
<h5 class="fw-bold text-success">Hasil Ranking</h5>

<table class="table table-bordered mt-3">
<thead class="table-primary">
<tr>
    <th>Rank</th>
    <th>Nama Penduduk</th>
    <th>Nilai Q</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
<?php
$r=1;
foreach($results['Q'] as $pid=>$q):
$p=$mysqli->query("SELECT nama_penduduk FROM penduduk WHERE id=$pid")->fetch_assoc();
?>
<tr>
<td><?= $r ?></td>
<td><?= e($p['nama_penduduk']) ?></td>
<td><?= number_format($q,6) ?></td>
<td>
<span class="badge <?= $r<=5?'bg-success':'bg-danger' ?>">
<?= $r<=5?'LAYAK':'TIDAK LAYAK' ?>
</span>
</td>
</tr>
<?php $r++; endforeach; ?>
</tbody>
</table>
<?php endif; ?>

</div>
<script>
const checkAll = document.getElementById('checkAll');
const selectBox = document.getElementById('pendudukSelect');

checkAll.addEventListener('change', function () {
    for (let option of selectBox.options) {
        option.selected = this.checked;
    }
});

// Sinkronisasi jika pilih manual
selectBox.addEventListener('change', function () {
    let total = selectBox.options.length;
    let selected = [...selectBox.options].filter(o => o.selected).length;
    checkAll.checked = (total === selected);
});
</script>

</div>

<?php include 'inc/footer.php'; ?>
