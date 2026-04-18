<?php
require 'config.php';
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
if($id <= 0){
    header("Location: history.php");
    exit;
}

/* ===============================
   1. HAPUS DATA ANAK (FK)
================================ */
$stmt1 = $mysqli->prepare("
    DELETE FROM rekomendasi_bantuan
    WHERE perhitungan_id = ?
");
$stmt1->bind_param("i", $id);
$stmt1->execute();
$stmt1->close();

/* ===============================
   2. HAPUS DATA PERHITUNGAN
================================ */
$stmt2 = $mysqli->prepare("
    DELETE FROM perhitungan
    WHERE id = ?
");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$stmt2->close();

/* ===============================
   SELESAI
================================ */
header("Location: history.php?msg=deleted");
exit;
