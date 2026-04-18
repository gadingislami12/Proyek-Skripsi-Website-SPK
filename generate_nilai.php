<?php
include 'config.php';

// Ambil semua penduduk
$penduduk = mysqli_query($conn, "SELECT id FROM penduduk");

// Ambil semua kriteria
$kriteria = mysqli_query($conn, "SELECT id FROM kriteria");

$count = 0;

while ($p = mysqli_fetch_assoc($penduduk)) {
    $idp = $p['id'];

    mysqli_data_seek($kriteria, 0); // reset pointer kriteria
    while ($k = mysqli_fetch_assoc($kriteria)) {
        $idk = $k['id'];

        // Insert hanya jika belum ada
        $cek = mysqli_query($conn, "
            SELECT * FROM nilai_penduduk 
            WHERE id_penduduk='$idp' AND id_kriteria='$idk'
        ");

        if (mysqli_num_rows($cek) == 0) {
            mysqli_query($conn, "
                INSERT INTO nilai_penduduk (id_penduduk, id_kriteria, nilai)
                VALUES ('$idp', '$idk', 0)
            ");
            $count++;
        }
    }
}

echo "<h3>Generate nilai selesai: $count baris dibuat.</h3>";
?>
