<?php
$conn = mysqli_connect("localhost", "root", "", "sim_gizi");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
