<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>uts</title>
</head>
<body>
    <h4>UTS</h4>
</body>
</html>
<?php

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$absen = $_POST['absen'];
$tugas = $_POST['Tugas'];
$uts = $_POST['UTS'];
$uas = $_POST['UAS'];

$nilai = ($absen * 0.10) + ($tugas * 0.25) + ($uts * 0.30) + ($uas * 0.35);

echo "NIM : $nim <br>";
echo "Nama : $nama <br>";
echo "absen : $absen <br>";
echo "Tugas : $tugas <br>";
echo "UTS : $uts <br>";
echo "UAS : $uas <br>";

echo "<hr>";

echo "Nilai Akhir : $nilai <br>";

if ($nilai >= 85) {
    echo "NILAI MUTU A";
} elseif ($nilai >= 75 && $nilai <85){
    echo "NILAI MUTU B";
} elseif ($nilai >= 65 && $nilai <75){
    echo "NILAI MUTU C";
} else {
    echo "NILAI MUTU D";
}
?>
<hr>

85 - 100 =A<br>
75 - 84,99 =B<br>
65 - 74,99 =C<br>
0 - 64,99 = D

<?php
// Koneksi ke Database (sesuai kode dosen)
$servername = "localhost";
$username   = "root";
$password   = "1234";
$dbname     = "db_perbaikan_nilai";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    echo "Koneksi Database Gagal";
}

// Query INSERT data ke DataBase (sesuai kode dosen)
$sql = "insert into nilai (nim, nama, absen, tugas, uts, uas, na)
        values ('$nim','$nama','$absen','$tugas','$uts','$uas','$nilai')";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil disimpan";
} else {
    echo "Query Gagal";
}
?>