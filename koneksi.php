<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbnm = "pw2";

// Koneksi ke MySQL dan database
$conn = mysqli_connect($host, $user, $pass, $dbnm);

// Cek koneksi
if (!$conn) {
    die("Koneksi ke server MySQL gagal: " . mysqli_connect_error());
}

?>
