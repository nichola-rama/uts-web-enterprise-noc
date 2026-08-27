<?php
// Panggil koneksi ke database
include 'koneksi.php';

// Ambil ID tiket dari URL (angka 2 tadi)
$id = $_GET['id'];

// Perintah SQL untuk menghapus data berdasarkan ID tersebut
mysqli_query($koneksi, "DELETE FROM laporan_tiket WHERE id='$id'");

// Setelah dihapus, lempar kembali ke halaman dashboard
header("location:index.php");
?>