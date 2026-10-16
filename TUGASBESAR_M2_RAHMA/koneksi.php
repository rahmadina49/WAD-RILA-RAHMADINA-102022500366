<?php
$host     = "localhost";
$user     = "root";
$password = ""; // Default XAMPP biasanya kosong
$database = "db_nusacart";

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>