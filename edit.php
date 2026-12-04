<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Nilai</title>
</head>
<body>
    <a href="lihat.php">Lihat Data</a>
    <p>
    <?php
        $servername = "localhost";
        $username   = "root";
        $password   = "1234";
        $dbname     = "db_perbaikan_nilai";

        $conn = mysqli_connect($servername, $username, $password, $dbname);
        if (!$conn) {
            die("tidak dapat terhubung: " . mysqli_connect_error());
        }

        $NIM   = mysqli_real_escape_string($conn, $_GET["nim"]);
        $SQL   = "SELECT * FROM data_nilai WHERE nim='$NIM'";
        $hasil = mysqli_query($conn, $SQL) or die("Gagal Memproses Query");
        $row   = mysqli_fetch_array($hasil);

        $NIM   = $row["nim"];
        $NAMA  = $row["nama"];
        $ABSEN = $row["absen"];
        $TUGAS = $row["tugas"];
        $UTS   = $row["uts"];
        $UAS   = $row["uas"];

        mysqli_close($conn);
    ?>

    <h4>Edit Data Mahasiswa</h4>
    <form action="edit_prs.php" method="GET">
        NIM : <br>
        <input type="text" name="nim" value="<?php echo $NIM; ?>" readonly>
        <br><br>
        Nama : <br>
        <input type="text" name="nama" value="<?php echo $NAMA; ?>" required>
        <br><br>
        Absen : <br>
        <input type="number" name="absen" value="<?php echo $ABSEN; ?>" required>
        <br><br>
        Tugas : <br>
        <input type="number" name="tugas" value="<?php echo $TUGAS; ?>" required>
        <br><br>
        UTS : <br>
        <input type="number" name="uts" value="<?php echo $UTS; ?>" required>
        <br><br>
        UAS : <br>
        <input type="number" name="uas" value="<?php echo $UAS; ?>" required>
        <br><br>
        <input type="submit" value="UPDATE">
    </form>
</body>
</html>