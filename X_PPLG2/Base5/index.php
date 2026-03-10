<?php
// include = ambil file php,dari mulai varianle
//sampai output

include 'db.php';

//mysqli_query = berguna untuk memanggil data sesuai perintah
$data = mysqli_query(
    $db_connect,
    "SELECT * FROM jadwal"
);
?>
<html>
    <head>
        <title>guru tersayang</title>
    </head>
    <body>
        <h1>daftar guru</h1>
        <a href="tambah.php">tambah data</a>
        <table border=1>
            <tr>
                <th>no</th>
                <th>matpel</th>
                <th>nama guru</th>
                <th>hari</th>
            <tr>
            <?php
            foreach($data as $x){
                ?>
                <tr>
                    <td><?= $x["no"] ?></td>
                    <td><?= $x["mata_pelajaran"] ?></td>
                    <td><?= $x["nama_guru"] ?></td>
                    <td><?= $x["hari"] ?></td>
                </tr>
                <?php
            };
            ?>
        </table>
    </body>
</html>