<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query(
    $conn,
    "SELECT * FROM sekolah WHERE id_sekolah='$id'"
));

if(isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jenjang = $_POST['jenjang'];

    mysqli_query($conn, "UPDATE sekolah SET
        nama_sekolah='$nama',
        alamat='$alamat',
        jenjang='$jenjang'
        WHERE id_sekolah='$id'
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Sekolah</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h1>Edit Sekolah</h1>

    <form method="POST">

        <label>Nama Sekolah</label>
        <input
            type="text"
            name="nama"
            value="<?= $data['nama_sekolah'] ?>"
            required
        >

        <label>Alamat</label>
        <textarea name="alamat" required><?= $data['alamat'] ?></textarea>

        <label>Jenjang</label>
        <select name="jenjang">
            <option value="SD" <?= $data['jenjang'] == 'SD' ? 'selected' : '' ?>>SD</option>
            <option value="SMP" <?= $data['jenjang'] == 'SMP' ? 'selected' : '' ?>>SMP</option>
            <option value="SMA" <?= $data['jenjang'] == 'SMA' ? 'selected' : '' ?>>SMA</option>
        </select>

        <button type="submit" name="submit">Update</button>

    </form>
</div>

</body>
</html>    