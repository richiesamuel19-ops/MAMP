<?php

function db(){
    global $koneksi;
    $koneksi = mysqli_connect(
        "localhost",
        "root",
        "root",
        "vegan"
    );
    return $koneksi;
}

function cek_data($data){
        if(isset($_GET[$data]) == true){
            if($_GET[$data] == null){
                return 0;
            }else{
                return $_GET[$data];
            }
        }else{
            return 0;
            }
    }

function Tambah($judul, $isi){
    $query = "INSERT INTO list_harian VALUES(NULL,'$judul','$isi')";
    mysqli_query(db(),$query);
}

function tampil(){
    $query = "SELECT * FROM list_harian";
    return mysqli_query(db(),$query);
}

if(cek_data("dor") == "Tambah"){
    Tambah(
        cek_data("judul_catatan"), 
        cek_data("isi_catatan"));
    }else if(cek_data("dor") == "rubah"){
}

function Rubah($id, $judul, $isi){
    $query = "UPDATE list_harian SET judul_catatan='$judul', isi_catatan='$isi' WHERE id_list=$id";
    mysqli_query(db(), $query);
}

if(cek_data("dor") == "Simpan Perubahan"){
    Rubah(
        cek_data("id_list"), 
        cek_data("judul_catatan"), 
        cek_data("isi_catatan")
    );
    header("Location: index.php");
}
?>