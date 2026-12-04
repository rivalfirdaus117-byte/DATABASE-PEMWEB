<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lihat & Cari Data Nilai</title>
</head>
<body>
    <h4>Daftar Nilai Mahasiswa</h4>
    <a href="index.php">+ Tambah Data Baru</a>
    <br><br>

    <!-- Form Pencarian menggunakan GET -->
    <form action="lihat.php" method="GET">
        <label for="cari">Cari Mahasiswa (NIM atau Nama):</label>
        <input type="text" name="cari" id="cari" placeholder="Masukkan NIM atau Nama..." 
               value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
        <input type="submit" value="Cari">
        <a href="lihat.php">Reset</a>
    </form>
    <br>

    <?php
        $servername = "localhost";
        $username   = "root";
        $password   = "1234";
        $dbname     = "db_perbaikan_nilai";

        $conn = mysqli_connect($servername, $username, $password, $dbname);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Logika Pencarian (SELECT dengan GET)
        if (isset($_GET['cari']) && $_GET['cari'] != "") {
            $cari = mysqli_real_escape_string($conn, $_GET['cari']);
            $sql  = "SELECT * FROM data_nilai WHERE nim LIKE '%$cari%' OR nama LIKE '%$cari%'";
        } else {
            $sql  = "SELECT * FROM data_nilai";
        }

        $result = mysqli_query($conn, $sql);
    ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Absen</th>
            <th>Tugas</th>
            <th>UTS</th>
            <th>UAS</th>
            <th>Nilai Akhir</th>
            <th>Aksi</th>
        </tr>

        <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['nim'] . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td>" . $row['absen'] . "</td>";
                    echo "<td>" . $row['tugas'] . "</td>";
                    echo "<td>" . $row['uts'] . "</td>";
                    echo "<td>" . $row['uas'] . "</td>";
                    echo "<td>" . $row['na'] . "</td>";
                    echo "<td><a href='edit.php?nim=" . $row['nim'] . "'>Edit</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='8' align='center'>Data tidak ditemukan (0 Result)</td></tr>";
            }

            mysqli_close($conn);
        ?>
    </table>
</body>
</html>