<?php
// Panggil koneksi database
include 'koneksi.php';

// Tangkap semua data dari form edit
$id             = $_POST['id'];
$nama_perangkat = $_POST['nama_perangkat'];
$lokasi_remote  = $_POST['lokasi_remote'];
$waktu_down     = $_POST['waktu_down'];
$status         = $_POST['status'];
$keterangan     = $_POST['keterangan'];

// Perintah SQL untuk UPDATE data (timpa data lama dengan data baru)
mysqli_query($koneksi, "UPDATE laporan_tiket SET 
                        nama_perangkat = '$nama_perangkat', 
                        lokasi_remote = '$lokasi_remote', 
                        waktu_down = '$waktu_down', 
                        status = '$status', 
                        keterangan = '$keterangan' 
                        WHERE id = '$id'");

// Lempar kembali ke dashboard
header("location:index.php");
?>