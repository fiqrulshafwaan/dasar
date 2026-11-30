<?php
// 1. KONEKSI KE DATABASE
$conn = mysqli_connect("localhost", "pikrul", "123", "ujian");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$pesan = "";

// 2. PROSES JIKA TOMBOL SUBMIT DIKLIK
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $rank = $_POST['rank_ml'];
    $wr   = $_POST['wr_ml'];
    $nama_file = "";

    // Proses upload foto
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $nama_file = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama_file);
    }

    // Query simpan ke database
    $query = "INSERT INTO asas (nama, `rank ml`, `wr ml`, `file`) VALUES ('$nama', '$rank', '$wr', '$nama_file')";
    if (mysqli_query($conn, $query)) {
        $pesan = "<p style='color:green;'>Data dan foto berhasil disimpan!</p>";
    } else {
        $pesan = "<p style='color:red;'>Gagal menyimpan: " . mysqli_error($conn) . "</p>";
    }
}

// 3. CETAK FORM LEWAT ECHO PHP
echo "<h2>Form Input Data ML</h2>";
echo $pesan;

echo "<form method='POST' action='' enctype='multipart/form-data'>";
echo "  Nama: <br><input type='text' name='nama' required><br><br>";
echo "  Rank ML: <br><input type='text' name='rank_ml' required><br><br>";
echo "  WR ML: <br><input type='text' name='wr_ml' required><br><br>";
echo "  Foto: <br><input type='file' name='foto' accept='image/*' required><br><br>";
echo "  <input type='submit' value='Submit'>";
echo "</form>";

echo "<br><a href='selek.php'>Lihat Data Masuk</a>";
?>
