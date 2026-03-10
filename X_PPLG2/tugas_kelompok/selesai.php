<?php
include 'proses.php';
$id = $_GET['id'];
$conn = db();
$query = "DELETE FROM list_harian WHERE id_list = $id";
$hasil = mysqli_query($conn, $query);
if($hasil){
    echo "
    <script>
        alert('Selamat! Kegiatan anda telah selesai dan dihapus dari daftar.');
        window.location.href = 'index.php';
    </script>
    ";
}
?>