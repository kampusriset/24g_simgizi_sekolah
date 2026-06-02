<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM sekolah WHERE id_sekolah='$id'");

header("Location:index.php");
?>