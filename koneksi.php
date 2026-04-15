<?php
// Koneksi ke database
$host = "localhost";
$user = "root";       // default XAMPP
$pass = "";           // default XAMPP kosong
$db   = "db_jajanan"; // nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>