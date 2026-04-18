<?php
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Validasi data POST
$nama = trim($_POST['nama_penduduk'] ?? '');
$nik  = trim($_POST['nik'] ?? '');

if($nama === '' || $nik === ''){
    echo "<script>alert('Data tidak lengkap!'); history.back();</script>";
    exit;
}

// -----------------------------
// 1. INSERT DATA PENDUDUK
// -----------------------------
$stmt = $mysqli->prepare("
    INSERT INTO penduduk (nama_penduduk, nik)
    VALUES (?, ?)
");
$stmt->bind_param("ss", $nama, $nik);
$stmt->execute();

$id_penduduk = $mysqli->insert_id;
$stmt->close();

if($id_penduduk <= 0){
    echo "<script>alert('Gagal menambah penduduk!'); history.back();</script>";
    exit;
}

// -----------------------------
// 2. AMBIL SEMUA KRITERIA
// -----------------------------
$qKriteria = $mysqli->query("SELECT id FROM kriteria");
if($qKriteria->num_rows > 0){

    // -----------------------------
    // 3. AUTO GENERATE NILAI = 0
    // -----------------------------
    $stmtNilai = $mysqli->prepare("
        INSERT INTO nilai_penduduk (id_penduduk, id_kriteria, nilai)
        VALUES (?, ?, 0)
    ");

    while($k = $qKriteria->fetch_assoc()){
        $id_kriteria = $k['id'];
        $stmtNilai->bind_param("ii", $id_penduduk, $id_kriteria);
        $stmtNilai->execute();
    }

    $stmtNilai->close();
}

// -----------------------------
// 4. SELESAI
// -----------------------------
echo "<script>
        alert('Penduduk & nilai default berhasil dibuat!');
        window.location='penduduk.php';
      </script>";
exit;
?>
