<?php

$hostname="localhost";
$username="root";
$password="";
$database_name="resservasi_hotel";


$db =mysqli_connect($hostname,$username,$password,$database_name);

if($db->connect_error) {
    echo "gagal koneksi"; 
    die("error!");

}
?>