<?php

$host       = "localhost";
$username   = "root";
$password   = "";
$database   = "db_jaringan";


$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die("Aduh, koneksi ke database gagal: " . mysqli_connect_error());
}
?>