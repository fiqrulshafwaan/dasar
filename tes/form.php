<!DOCTYPE html>
<html>
<head>
    <title>Form Data ML</title>
</head>
<body>
    <h2>Form Input Data ML</h2>
    <form method="POST" action="insert.php" enctype="multipart/form-data">
        Nama : <br>
        <input type="text" name="nama" required>
        <br><br>

        Rank ML : <br>
        <input type="text" name="rank_ml" required>
        <br><br>

        WR ML : <br>
        <input type="text" name="wr_ml" required>
        <br><br>

        Foto / File : <br>
        <input type="file" name="foto" accept="image/*" required>
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>
    
    <p><a href="selek.php">Lihat Data Masuk</a></p>
</body>
</html>
