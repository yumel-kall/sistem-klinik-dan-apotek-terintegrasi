<?php
$host = "localhost";
$user = "root";
$pass = "Lihua2026";
$db   = "db_klinik_apotek";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>