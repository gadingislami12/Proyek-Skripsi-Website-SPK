<?php require 'config.php'; if(!isset($_SESSION['user_id'])){ header('Location: login.php'); exit; }
$res = $mysqli->query('SELECT nik,kk,nama_penduduk,alamat,pekerjaan,penghasilan,tanggungan FROM penduduk');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=penduduk.csv');
$out = fopen('php://output','w');
fputcsv($out, ['NIK','KK','Nama','Alamat','Pekerjaan','Penghasilan','Tanggungan']);
while($r=$res->fetch_assoc()) fputcsv($out, [$r['nik'],$r['kk'],$r['nama_penduduk'],$r['alamat'],$r['pekerjaan'],$r['penghasilan'],$r['tanggungan']]);
fclose($out); exit; ?>