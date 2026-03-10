<?php include 'sytsem.php'; ?>
<html>

<head>
    <title>luas lingkaran</title>
</head>

<body>
    <h1>r = <?= cek_data("r"); ?></h1>
    <h1>hasil = <?= luas_lingkaran("r"); ?> </h1>
    <hr>
    <form action="" method="get">
        <label>r</label>
        <input type="number" name="r">
        <input type="submit" value="hasil">
    </form>
    <a href="index.php">
        <button>klik untuk kembali</button>
</body>

</html>