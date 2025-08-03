<?php
include "koneksi.php";

// Validasi parameter `id`
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_berita = intval($_GET['id']); // Amankan input agar hanya angka
} else {
    die("Error. No ID selected or ID is not valid.");
}
?>
<html>
<head>
    <title>Berita Lengkap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php">Halaman Depan</a> |
    <a href="arsip_berita.php">Arsip Berita</a> |
    <a href="input_berita.php">Input Berita</a>
    <br><br>

    <h2>Berita Lengkap</h2>

    <?php
    // Query ambil berita lengkap
    $query = "SELECT A.id_berita, B.nm_kategori, A.judul, A.isi, A.pengirim, A.tanggal
              FROM berita A
              JOIN kategori B ON A.id_kategori = B.id_kategori
              WHERE A.id_berita = ?";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_berita);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($hasil = mysqli_fetch_assoc($result)) {
        $kategori = htmlspecialchars($hasil['nm_kategori']);
        $judul = htmlspecialchars($hasil['judul']);
        $isi = nl2br(htmlspecialchars($hasil['isi']));
        $pengirim = htmlspecialchars($hasil['pengirim']);
        $tanggal = htmlspecialchars($hasil['tanggal']);

        // Tampilkan berita
        echo "<font size=5 color=blue>$judul</font><br>";
        echo "<small>Berita dikirimkan oleh <b>$pengirim</b> pada tanggal <b>$tanggal</b> dalam kategori <b>$kategori</b></small>";
        echo "<p>$isi</p>";
    } else {
        echo "<p><font color=red>Berita tidak ditemukan.</font></p>";
    }

    mysqli_stmt_close($stmt);
    ?>
</body>
</html>
