<?php
// Memulai sesi untuk mengingat bahwa user sudah login
session_start();

// Panggil file koneksi ke database yang tadi sudah dibuat
include 'koneksi.php';

// Ambil data yang dikirim dari formulir login
$username = $_POST['username'];
$password = $_POST['password'];

// Cari data user di database yang username dan password-nya cocok
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
$cek   = mysqli_num_rows($query);

if ($cek > 0) {
    // Jika data ditemukan, simpan informasi login ke dalam sesi
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role'];
    $_SESSION['status']   = "login";

    // Lempar pengguna masuk ke halaman utama/dashboard
    header("location: index.php");
} else {
    // Jika tidak ditemukan, kembalikan ke halaman login dengan pesan gagal
    header("location: login.php?pesan=gagal");
}
?>