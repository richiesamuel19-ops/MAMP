<?php
include 'proses.php';

function hapus($id){
    $query = "DELETE FROM list_harian WHERE id_list = '$id'";
    mysqli_query(db(), $query);
}

if(isset($_GET['id'])){
    hapus($_GET['id']);
}
?>
<script>
    alert("Data telah dihapuskan!");
    location.href="index.php";
</script>