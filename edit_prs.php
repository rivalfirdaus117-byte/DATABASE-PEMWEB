<?php
    $servername = "localhost";
    $username   = "root";
    $password   = "1234";
    $dbname     = "db_perbaikan_nilai";

    $conn = mysqli_connect($servername, $username, $password, $dbname);
    if (!$conn) {
        die("tidak dapat terhubung: " . mysqli_connect_error());
    }

    $nim   = $_GET['nim'];
    $nama  = $_GET['nama'];
    $absen = $_GET['absen'];
    $tugas = $_GET['tugas'];
    $uts   = $_GET['uts'];
    $uas   = $_GET['uas'];

    // Menggunakan bobot rumus Anda (10%, 25%, 30%, 35%)
    $na = ($absen * 0.10) + ($tugas * 0.25) + ($uts * 0.30) + ($uas * 0.35);

    $sql = "UPDATE data_nilai 
            SET nama='$nama', absen='$absen', tugas='$tugas', uts='$uts', uas='$uas', na='$na' 
            WHERE nim='$nim'";

    if (mysqli_query($conn, $sql)) {
        mysqli_close($conn);
        header("Location: lihat.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        mysqli_close($conn);
    }
?>