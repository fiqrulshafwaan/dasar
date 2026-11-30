<?php
$conn = mysqli_connect("localhost", "pikrul", "123", "ujian");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Logika untuk menghapus data beserta filenya jika tombol hapus diklik
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Ambil nama file sebelum datanya dihapus
    $cari_file = mysqli_query($conn, "SELECT `file` FROM asas WHERE no = '$id'");
    if ($row_file = mysqli_fetch_assoc($cari_file)) {
        $file_hapus = 'uploads/' . $row_file['file'];
        if (!empty($row_file['file']) && file_exists($file_hapus)) {
            unlink($file_hapus); // Hapus foto fisik dari folder uploads
        }
    }

    $delete = mysqli_query($conn, "DELETE FROM asas WHERE no = '$id'");
    if ($delete) {
        echo "<p>Data dengan no $id beserta fotonya berhasil dihapus!</p>";
    } else {
        echo "<p>Gagal hapus data: " . mysqli_error($conn) . "</p>";
    }
}

// Mengambil semua data dari tabel asas
$query = mysqli_query($conn, "SELECT * FROM asas");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pemain ML</title>
</head>
<body>
    <h2>Daftar Data Pemain ML</h2>
    
    <p><a href="form.php">+ Tambah Data Baru</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Rank ML</th>
            <th>WR ML</th>
            <th>Aksi</th>
        </tr>
        <?php
        if (mysqli_num_rows($query) > 0) {
            $nomor_urut = 1;
            while ($data = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td><?php echo $nomor_urut++; ?></td>
                    <td align="center">
                        <?php if (!empty($data['file']) && file_exists('uploads/' . $data['file'])) { ?>
                            <img src="uploads/<?php echo $data['file']; ?>" width="80" alt="Foto">
                        <?php } else { ?>
                            <span>(Tidak ada foto)</span>
                        <?php } ?>
                    </td>
                    <td><?php echo $data['nama']; ?></td>
                    <td><?php echo $data['rank ml']; ?></td>
                    <td><?php echo $data['wr ml']; ?></td>
                    <td>
                        <a href="selek.php?hapus=<?php echo $data['no']; ?>" onclick="return confirm('Yakin mau hapus data <?php echo $data['nama']; ?>?')">Hapus</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="6" align="center">Tidak ada data</td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>
</html>
