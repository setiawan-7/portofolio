<?php

$host = "sql308.infinityfree.com";
$user = "if0_42259228";
$pass = "Q2e1DpeSMBc";
$db   = "if0_42259228_portofolio_db";

$conn = mysqli_connect($host,$user,$pass,$db);

if($conn){
    echo "Koneksi Berhasil";
}else{
    echo "Koneksi Gagal";
}

?>