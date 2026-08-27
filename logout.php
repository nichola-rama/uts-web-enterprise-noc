<?php 
// Mulai sesi
session_start();

// Hancurkan semua data sesi login
session_destroy();

// Arahkan kembali ke halaman login
header("location:login.php");
?>