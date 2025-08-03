<?php
include "koneksi.php"; // Pastikan koneksi.php menggunakan mysqli

// Proses input berita
if (isset($_POST['Input'])) {
    // Ambil dan filter input
    $judul = htmlspecialchars(trim($_POST['judul']));
    $kategori = intval($_POST['kategori']);
    $headline = htmlspecialchars(trim($_POST['headline']));
    $isi_berita = htmlspecialchars(trim($_POST['isi']));
    $pengirim = htmlspecialchars(trim($_POST['pengirim']));

    // Query insert dengan prepared statement
    $query = "INSERT INTO berita (id_kategori, judul, headline, isi, pengirim, tanggal) 
              VALUES (?, ?, ?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "issss", $kategori, $judul, $headline, $isi_berita, $pengirim);

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2><font color=blue>Berita telah berhasil ditambahkan</font></h2>";
    } else {
        echo "<h2><font color=red>Berita gagal ditambahkan</font></h2>";
    }

    mysqli_stmt_close($stmt);
}
?>
<html>
<head>
    <title>Input Berita</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="index.php">Halaman Depan</a> |
    <a href="arsip_berita.php">Arsip Berita</a> |
    <a href="input_berita.php">Input Berita</a>
    <br><br>

    <form action="" method="POST" name="input">
        <table cellpadding="0" cellspacing="0" border="0" width="700">
            <tr>
                <td colspan="2"><h2>Input Berita</h2></td>
            </tr>
            <tr>
                <td width="200">Judul Berita</td>
                <td>: <input type="text" name="judul" size="30"></td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>:
                    <select name="kategori">
                        <?php
                        $query = "SELECT id_kategori, nm_kategori FROM kategori ORDER BY nm_kategori";
                        $sql = mysqli_query($conn, $query);
                        while ($hasil = mysqli_fetch_assoc($sql)) {
                            echo "<option value='{$hasil['id_kategori']}'>{$hasil['nm_kategori']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Headline Berita</td>
                <td>: <textarea name="headline" cols="50" rows="4"></textarea></td>
            </tr>
            <tr>
                <td>Isi Berita</td>
                <td>: <textarea name="isi" cols="50" rows="10"></textarea></td>
            </tr>
            <tr>
                <td>Pengirim</td>
                <td>: <input type="text" name="pengirim" size="20"></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;&nbsp;
                    <input type="submit" name="Input" value="Input Berita">&nbsp;
                    <input type="reset" name="reset" value="Cancel">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
