<?php
require 'config.php';
require 'vendor/autoload.php';

use Dompdf\Dompdf;

if(!isset($_SESSION['user_id'])){
    exit('Akses ditolak');
}

$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($pid <= 0){
    exit('ID perhitungan tidak valid');
}

/* ===============================
   AMBIL DATA HASIL PERHITUNGAN
   (LAYAK DULU, BARU TIDAK LAYAK)
================================ */
$q = $mysqli->query("
    SELECT 
        r.nilai_q,
        r.status,
        p.nama_penduduk,
        p.kode_keluarga
    FROM rekomendasi_bantuan r
    JOIN penduduk p ON r.penduduk_id = p.id
    WHERE r.perhitungan_id = $pid
    ORDER BY 
        CASE 
            WHEN r.status = 'LAYAK' THEN 1
            ELSE 2
        END,
        r.nilai_q ASC
");

if($q->num_rows == 0){
    exit('Tidak ada data hasil perhitungan');
}

/* ===============================
   HTML LAPORAN
================================ */
$html = '
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 12px;
}
h2 {
    text-align: center;
    margin-bottom: 5px;
}
hr {
    margin-bottom: 15px;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #000;
    padding: 6px;
}
th {
    background-color: #f0f0f0;
    text-align: center;
}
.text-center { text-align:center; }
.text-right { text-align:right; }
.layak {
    font-weight: bold;
}
.tidak-layak {
    color: #555;
}
.footer {
    margin-top: 30px;
}
</style>

<h2>LAPORAN HASIL PENENTUAN BANTUAN DESA</h2>
<hr>

<table>
<thead>
<tr>
    <th width="5%">No</th>
    <th width="30%">Nama Penduduk</th>
    <th width="20%">Kode Keluarga</th>
    <th width="20%">Nilai Q</th>
    <th width="25%">Status</th>
</tr>
</thead>
<tbody>
';

$no = 1;
while($d = $q->fetch_assoc()){
    $statusClass = ($d['status'] === 'LAYAK') ? 'layak' : 'tidak-layak';

    $html .= '
    <tr>
        <td class="text-center">'.$no++.'</td>
        <td>'.$d['nama_penduduk'].'</td>
        <td class="text-center">'.$d['kode_keluarga'].'</td>
        <td class="text-right">'.number_format($d['nilai_q'], 6).'</td>
        <td class="text-center '.$statusClass.'">'.$d['status'].'</td>
    </tr>';
}

$html .= '
</tbody>
</table>

<div class="footer">
    <p>
        Keterangan:<br>
        <b>LAYAK</b> = Direkomendasikan sebagai penerima bantuan desa<br>
        <b>TIDAK LAYAK</b> = Tidak direkomendasikan menerima bantuan
    </p>

    <p>
        Tanggal Cetak: '.date('d-m-Y').'
    </p>
</div>
';

/* ===============================
   GENERATE PDF
================================ */
$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper('A4', 'portrait');
$pdf->render();
$pdf->stream(
    "laporan_hasil_bantuan_desa.pdf",
    ["Attachment" => false]
);
