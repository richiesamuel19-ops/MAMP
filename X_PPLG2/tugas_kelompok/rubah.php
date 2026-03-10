<?php 
include 'proses.php';
$id = $_GET['id'];
$query = "SELECT * FROM list_harian WHERE id_list = $id";
$data = mysqli_query(db(), $query);
$x = mysqli_fetch_assoc($data);
?>

<html>
<head>
     <link rel="stylesheet" href="style.css">
    <title>Rubah Catatan</title>
</head>
<body>
    <h1>Rubah Catatan</h1>
    <form action="" method="GET">
        <input type="hidden" name="id_list" value="<?= $x['id_list']; ?>">

        <label>Judul Catatan:</label><br>
        <input type="text" name="judul_catatan" value="<?= $x['judul_catatan']; ?>"><br><br>

        <label>Isi Catatan:</label>
        <br>
        <textarea name="isi_catatan" rows="4" cols="40"><?= $x['isi_catatan']; ?></textarea><br><br>

        <input type="submit" name="dor" value="Simpan Perubahan">
    </form>
    <a href="index.php">Batal</a>
</body>
</html>