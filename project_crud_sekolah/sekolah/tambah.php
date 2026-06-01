<?php
include '../koneksi.php';

if(isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenjang = $_POST['jenjang'];

    mysqli_query($conn, "INSERT INTO sekolah VALUES(
        NULL,
        '$nama',
        '$alamat',
        '$jenjang'
    )");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
</head>

    <title>Tambah Sekolah</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h1>Tambah Sekolah</h1>

    <form method="POST">

        <label>Nama Sekolah</label>
        <input type="text" name="nama" required>

        <label>Alamat</label>
        <textarea name="alamat" required></textarea>

        <label>Jenjang</label>
        <select name="jenjang">
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
            <option value="SMA">SMA</option>
        </select>
        <button type="submit" name="submit">Simpan</button>

    </form>
</div>

</body>
</html>