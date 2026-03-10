<?php

include 'proses.php';

function hapus($data){
    $query = "DELETE FROM sayur WHERE nama = '$data'";
    mysqli_query(db(), $query);
}

hapus(cek_data("nama"));
?>
<script>
    alert("Data Telah Dihapus!");
    location.href="index.php";
</script>
<?php
?>  