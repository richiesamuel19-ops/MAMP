<?php
function tampil($data){
if(isset($_GET[$data]) == true){
    if($_GET[$data] == NULL)
                echo $_GET[$data];
            return//"tombol udh diklik,tapi belum isi"
             }else{
                return $_GET[$data];
}
else{
    return//"anda belom mengisi dan klik tombol";
}
}
?>
<html>
    <head>
        <title>kalkulator</title>
    </head>
<body>
    <h1> <?php echo cek_data('angka1'); ?></h1>
    <hr>
        <form action=""  methotd="get">
            <label>angka pertama</label>
            <input type="number" name="angka1">
            <input type="submit" value="cek angka">
        </form>
</body>
</html>