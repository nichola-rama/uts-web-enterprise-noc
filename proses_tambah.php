<?php
// Panggil koneksi database
include 'koneksi.php';

// Tangkap semua data yang diketik dari form tambah_tiket.php
$nama_perangkat = $_POST['nama_perangkat'];
$lokasi_remote  = $_POST['lokasi_remote'];
$waktu_down     = $_POST['waktu_down'];
$status         = $_POST['status'];
$keterangan     = $_POST['keterangan'];

// Perintah SQL untuk memasukkan data ke dalam tabel laporan_tiket
mysqli_query($koneksi, "INSERT INTO laporan_tiket (nama_perangkat, lokasi_remote, waktu_down, status, keterangan) 
                        VALUES ('$nama_perangkat', '$lokasi_remote', '$waktu_down', '$status', '$keterangan')");

// Setelah berhasil disimpan, tendang balik ke halaman utama (Dashboard)
header("location:index.php");
?>