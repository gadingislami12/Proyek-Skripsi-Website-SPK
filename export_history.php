<?php
require 'config.php';

if(!isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit;
}

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0){
    die("ID tidak valid.");
}

// Ambil data perhitungan
$stmt = $mysqli->prepare("SELECT * FROM perhitungan WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if(!$row = $res->fetch_assoc()){
    die("Data tidak ditemukan.");
}

// Decode data JSON yang tersimpan dari VIKOR
$hasil = json_decode($row['hasil_json'], true);

// Buat folder export jika belum ada
$export_folder = __DIR__ . "/exports/";
if(!is_dir($export_folder)){
    mkdir($export_folder, 0777, true);
}

// Nama file premium
$filename = "perhitungan_vikor_" . $id . "_" . date("Ymd_His") . ".json";
$filepath = $export_folder . $filename;

// Format data yang akan diexport
$data_export = [
    "id"            => $row["id"],
    "nama"          => $row["nama"],
    "user_id"       => $row["user_id"],
    "created_at"    => $row["data_created"],
    "hasil_vikor"   => $hasil
];

// Simpan file JSON
file_put_contents($filepath, json_encode($data_export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Header download
header("Content-Disposition: attachment; filename=$filename");
header("Content-Type: application/json");
readfile($filepath);
exit;
?>
