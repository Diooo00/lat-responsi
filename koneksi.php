<?php
$host = "localhost";
$port = "3306";
$username = "root";
$password = "";
$database = "toko_roti";

$connection = null;

try{
    $connection = new mysqli($host, $username, $password, $database, $port);
}catch(exception $e){
    echo "Koneksi gagal : " . $e->getMessage();
    die();
}
?>