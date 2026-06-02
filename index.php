<?php
include '../koneksi.php';

$keyword = "";

if(isset($_GET['cari'])) {

    $keyword = $_GET['keyword'];

    $data = mysqli_query($conn,
    "SELECT * FROM sekolah
    WHERE nama_sekolah LIKE '%$keyword%'
    OR alamat LIKE '%$keyword%'
    OR jenjang LIKE '%$keyword%'");

} else {

    $data = mysqli_query($conn,
    "SELECT * FROM sekolah");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Sekolah</title>

    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Data Sekolah</h1>

    <a href="tambah.php" class="btn tambah">
        + Tambah Sekolah
    </a>

    <form method="GET" class="search-form">

        <input
            type="text"
            name="keyword"
            placeholder="Cari nama sekolah, alamat, jenjang..."
            value="<?= $keyword ?>"
        >

        <button type="submit" name="cari">
            Cari
        </button>

    </form>

    <table>

        <tr>
            <th>No</th>
            <th>Nama Sekolah</th>
            <th>Alamat</th>
            <th>Jenjang</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>

        <?php while($d = mysqli_fetch_array($data)) { ?>

        <tr>

            <td><?= $no++ ?></td>

            <td><?= $d['nama_sekolah'] ?></td>

            <td><?= $d['alamat'] ?></td>

            <td><?= $d['jenjang'] ?></td>

            <td>

                <a
                    class="btn edit"
                    href="edit.php?id=<?= $d['id_sekolah'] ?>"
                >
                    Edit
                </a>

                <a
                    class="btn hapus"
                    href="hapus.php?id=<?= $d['id_sekolah'] ?>"
                    onclick="return confirm('Yakin ingin menghapus data?')"
                >
                    Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>