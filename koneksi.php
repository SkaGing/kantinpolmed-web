<?php 
    $server = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'dbkantin';

    $conn = mysqli_connect($server, $user, $pass, $db);

    if(!$conn){
        die("Koneksi gagal" . mysqli_connect_error() );
    }else{
        echo "Koneksi ke database ".$db." Berhasil";
    }
?>
