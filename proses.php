<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses UTS</title>
</head>
<body>
    <h4>UTS</h4>
<?php
    $nim   = $_GET['nim'];
    $nama  = $_GET['nama'];
    $absen = $_GET['absen'];
    $tugas = $_GET['Tugas'];
    $uts   = $_GET['UTS'];
    $uas   = $_GET['UAS'];

    $nilai = ($absen * 0.10) + ($tugas * 0.25) + ($uts * 0.30) + ($uas * 0.35);

    echo "NIM : $nim <br>";
    echo "Nama : $nama <br>";
    echo "Absen : $absen <br>";
    echo "Tugas : $tugas <br>";
    echo "UTS : $uts <br>";
    echo "UAS : $uas <br>";
    echo "<hr>";
    echo "Nilai Akhir : $nilai <br>";

    if ($nilai >= 85) {
        echo "NILAI MUTU A";
    } elseif ($nilai >= 75 && $nilai < 85) {
        echo "NILAI MUTU B";
    } elseif ($nilai >= 65 && $nilai < 75) {
        echo "NILAI MUTU C";
    } else {
        echo "NILAI MUTU D";
    }
?>
<hr>
85 - 100 = A<br>
75 - 84,99 = B<br>
65 - 74,99 = C<br>
0 - 64,99 = D <br><br>

<?php
    $servername = "localhost";
    $username   = "root";
    $password   = "1234";
    $dbname     = "db_perbaikan_nilai";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Koneksi Database Gagal: " . mysqli_connect_error());
    }

    // Query INSERT data ke Database
    $sql = "INSERT INTO data_nilai (nim, nama, absen, tugas, uts, uas, na)
            VALUES ('$nim', '$nama', '$absen', '$tugas', '$uts', '$uas', '$nilai')";

    if (mysqli_query($conn, $sql)) {
        echo "Data berhasil disimpan <br><br>";
    } else {
        echo "Query Gagal: " . mysqli_error($conn) . "<br><br>";
    }

    mysqli_close($conn);
?>

<a href="index.php">Input Data Lagi</a> | 
<a href="lihat.php">Lihat, Cari & Edit Data Mahasiswa</a>

</body>
</html>