<?php
include "koneksi.php";

// Validasi ID dari GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_berita = intval($_GET['id']);
} else {
    die("Error. No ID Selected!");
}

// Ambil data berita untuk diedit
$query = "SELECT id_berita, id_kategori, judul, headline, isi, pengirim, tanggal FROM berita WHERE id_berita = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id_berita);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$hasil = mysqli_fetch_assoc($result);

if (!$hasil) {
    die("Berita tidak ditemukan.");
}

$id_kategori = $hasil['id_kategori'];
$judul = htmlspecialchars($hasil['judul']);
$headline = htmlspecialchars($hasil['headline']);
$isi = htmlspecialchars($hasil['isi']);
$pengirim = htmlspecialchars($hasil['pengirim']);

// Proses edit berita
if (isset($_POST['Edit'])) {
    $id_berita = intval($_POST['hidberita']);
    $judul = htmlspecialchars(trim($_POST['judul']));
    $kategori = intval($_POST['kategori']);
    $headline = htmlspecialchars(trim($_POST['headline']));
    $isi_berita = htmlspecialchars(trim($_POST['isi']));
    $pengirim = htmlspecialchars(trim($_POST['pengirim']));

    $query = "UPDATE berita SET id_kategori = ?, judul = ?, headline = ?, isi = ?, pengirim = ? WHERE id_berita = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "issssi", $kategori, $judul, $headline, $isi_berita, $pengirim, $id_berita);

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2><font color=blue>Berita telah berhasil diedit</font></h2>";
        // Optionally: redirect or reload
    } else {
        echo "<h2><font color=red>Berita gagal diedit</font></h2>";
    }

    mysqli_stmt_close($stmt);
}
?>
<html>
<head>
    <title>Edit Berita</title>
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
                <td colspan="2"><h2>Edit Berita</h2></td>
            </tr>
            <tr>
                <td width="200">Judul Berita</td>
                <td>: <input type="text" name="judul" size="30" value="<?= $judul ?>"></td>
            </tr>
            <tr>
                <td>Kategori</td>
                <td>:
                    <select name="kategori">
                        <?php
                        $sql = mysqli_query($conn, "SELECT id_kategori, nm_kategori FROM kategori ORDER BY nm_kategori");
                        while ($row = mysqli_fetch_assoc($sql)) {
                            $selected = ($row['id_kategori'] == $id_kategori) ? "selected" : "";
                            echo "<option value='{$row['id_kategori']}' $selected>{$row['nm_kategori']}</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Headline Berita</td>
                <td>: <textarea name="headline" cols="50" rows="4"><?= $headline ?></textarea></td>
            </tr>
            <tr>
                <td>Isi Berita</td>
                <td>: <textarea name="isi" cols="50" rows="10"><?= $isi ?></textarea></td>
            </tr>
            <tr>
                <td>Pengirim</td>
                <td>: <input type="text" name="pengirim" size="20" value="<?= $pengirim ?>"></td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>&nbsp;&nbsp;
                    <input type="hidden" name="hidberita" value="<?= $id_berita ?>">
                    <input type="submit" name="Edit" value="Edit Berita">&nbsp;
                    <input type="reset" name="reset" value="Cancel">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
