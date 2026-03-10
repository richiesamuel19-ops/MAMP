<?php include 'proses.php'; ?>
<html>
    <head>
         <link rel="stylesheet" href="style.css">
        <title>To Do List Harian</title>
    </head>
    <body>

        <h1>TO DO LIST HARIAN</h1>

        <h2>Tambah Catatan</h2>

        <form action="" method="GET">
            <label>Judul</label>
            <input type="text" name="judul_catatan">

            <br><br>

            <label>Isi Catatan</label>
            <br>
            <textarea id="id_list" name="isi_catatan" rows="4" cols="40" placeholder="Tulis komentar di sini..."></textarea><br><br>

            <br><br>

            <input type="submit" name="dor" value="Tambah">
        </form>

        <a href="index.php">
            <button>Refresh</button>
        </a>

        <hr>

        <h2>Daftar Catatan</h2>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Isi Catatan</th>
                    <th colspan="3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $num = 1;
                // Memulai perulangan data
                foreach(tampil() as $data){
                ?>
                <tr>
                    <td><?= $num; ?></td>
                    <td><?= $data['judul_catatan']; ?></td>
                    <td><?= $data['isi_catatan']; ?></td>
                    <td><a href="hapus.php?id=<?= $data['id_list']; ?>">Hapus</a></td>
                    <td><a href="rubah.php?id=<?= $data['id_list']; ?>">Rubah</a></td>
                    <td><a href="selesai.php?id=<?= $data['id_list']; ?>">Selesai</a></td>
                </tr>
                <?php
                    $num++;
                } // Penutup foreach
                ?>
            </tbody>
        </table> </body>
</html>