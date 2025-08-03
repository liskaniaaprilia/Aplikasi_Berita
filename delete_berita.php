<?php
include "koneksi.php";

// Cek apakah parameter ID ada
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_berita = $_GET['id'];
} else {
    die("Error. No ID Selected!");
}
?>
<html>
<head>
    <title>Delete Berita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php">Halaman Depan</a> |
    <a href="arsip_berita.php">Arsip Berita</a> |
    <a href="input_berita.php">Input Berita</a>
    <br><br>

<?php
// Proses delete
$query = "DELETE FROM berita WHERE id_berita = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_berita);
$execute = mysqli_stmt_execute($stmt);

if ($execute) {
    echo "<h2><font color='blue'>Berita telah berhasil dihapus</font></h2>";
} else {
    echo "<h2><font color='red'>Berita gagal dihapus</font></h2>";
}

echo "Klik <a href='arsip_berita.php'>di sini</a> untuk kembali ke halaman arsip berita.";
?>
</body>
</html>
