<?php  include 'sytsem.php';//include=mencegah app jalan jika ada eror?>
<?php //requre=mau eror mau enga tetap jalan appnya4?>
<html>
    <head>
        <title>Luas segitiga</title>
    </head>
    <body>
        <h1>alas = <?= cek_data("alas"); ?></h1>
        <h1>Hasil = <?= Luas_segitiga("alas","tinggi"); ?></h1>
        <hr>
        <form action="" method="get">
            <label>Alas</label>
            <input type="number" name="alas">
            <label>Tinggi</label>
            <input type="number" name="tinggi">
            <input type="submit" value="Hasil">
    </form> 
    <a href="index.php">
        <button>klik untuk kembali</button>
    </body>
</html>