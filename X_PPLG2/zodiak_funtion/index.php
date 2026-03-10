<?php include 'setingan.php'?>
<html>
    <head>
        <title>zodiak</title>
    </head>
    <body>
        <h1>Cek zodiak bedasarkan tanggal dan bulan</h1>
        <h1>zodiak:
        </h1>
        <hr>
        <formm action="" method="get">
            <!-- zodiak  -->
        <!-- aries= 21 maret - 17 april -->
        <!-- taurus= 20 april - 20 mei -->
        <!-- gemini= 21 mei - 20 juni -->
        <!-- cancer= 21 juni - 22 juli -->
        <!-- libra= 23 september - 22 oktober -->
        <!-- scorpio= 23 oktober - 21 november -->
        <!-- sagitarius= 22 november - 21 desember -->
        <!-- capricon= 22 desember - 19 januari -->
        <!-- aquarius= 20 januari - 18 februari -->
        <!-- pisces= 19 febuari - 20 maret -->
            <label>bulan</label>
            <select name="bulan">
                <option value="1">Januari</option>
                <option value="2">Febuari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">mei</option>
                <option value="6">Juni</option>
                <option value="7">July</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>
            <br>
            <label>Tanggal</label>
            <input type="number" name="tgl">
            <input type="submit" value="cek zodiak">
        </from>
        <a href="index.php">
            <button>bersihkan</button>
        </a>
    </body>
</html>