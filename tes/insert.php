<?php
$conn = mysqli_connect("localhost", "pikrul", "123", "ujian");

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = isset($_POST['nama']) ? $_POST['nama'] : '';
    $rank = isset($_POST['rank_ml']) ? $_POST['rank_ml'] : '';
    $wr   = isset($_POST['wr_ml']) ? $_POST['wr_ml'] : '';

    $nama_file_tersimpan = '';

    // Proses upload file jika ada
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $nama_file = $_FILES['foto']['name'];
        $tmp_file  = $_FILES['foto']['tmp_name'];

        // Buat folder uploads jika belum ada
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        // Beri prefix waktu agar nama file tidak bentrok jika namanya sama
        $nama_file_tersimpan = time() . '_' . basename($nama_file);
        $tujuan = 'uploads/' . $nama_file_tersimpan;

        if (!move_uploaded_file($tmp_file, $tujuan)) {
            die("Gagal mengupload file ke folder uploads.");
        }
    }

    // Simpan ke database (kolom `rank ml`, `wr ml`, dan `file`)
    $simdb = "INSERT INTO asas (nama, `rank ml`, `wr ml`, `file`) 
              VALUES ('$nama', '$rank', '$wr', '$nama_file_tersimpan')";

    if (mysqli_query($conn, $simdb)) {
        echo "<h3>Data dan Foto berhasil disimpan!</h3>";
        echo "<p>Nama: $nama<br>Rank: $rank<br>WR: $wr</p>";
        if (!empty($nama_file_tersimpan)) {
            echo "<p><img src='uploads/$nama_file_tersimpan' width='120'></p>";
        }
        echo "<a href='form.php'>Kembali ke Form</a> | <a href='selek.php'>Lihat Semua Data</a>";
    } else {
        echo "<h3>Gagal menyimpan data ke database:</h3>" . mysqli_error($conn);
    }
} else {
    header("Location: form.php");
    exit();
}
?>
