<?php
$koneksi = mysqli_connect("localhost", "root", "", "receptionis");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
