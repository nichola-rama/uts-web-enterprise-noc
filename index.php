<?php
// Selalu mulai sesi di setiap halaman yang butuh login
session_start();

// Keamanan: Cek apakah user sudah login. Jika belum, tendang balik ke halaman login!
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard NOC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* Mengubah font bawaan menjadi lebih modern */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f4f7f6; /* Warna abu-abu sangat terang untuk latar belakang */
    }
    
    /* Membuat navbar menu atas lebih gelap dan tegas */
    .navbar {
        background-color: #1a2226 !important; /* Warna hitam kebiruan khas ruang server/NOC */
        box-shadow: 0 4px 6px rgba(0,0,0,0.2); /* Menambah efek bayangan ke bawah */
    }

    /* Mengubah gaya kotak tabel biar lebih elegan */
    .card-header {
        background-color: #2c3e50 !important; /* Biru dongker gelap */
        border-bottom: 3px solid #e67e22 !important; /* Garis aksen oranye tegas di bawah header */
        letter-spacing: 1px;
    }
    
    /* Efek menyala saat mouse melewati baris tabel */
    tbody tr:hover {
        background-color: #d1ecf1 !important;
        transition: 0.2s ease-in-out;
        cursor: pointer;
    }
</style>
</head>
<body class="bg-light">

    <!-- Navbar / Menu Atas -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">NOC System</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container mt-5">
        <div class="alert alert-info">
            <h4 class="mb-0">Selamat datang, <strong><?php echo $_SESSION['username']; ?></strong>!</h4>
            <small>Anda login dengan hak akses sebagai: <strong><?php echo $_SESSION['role']; ?></strong></small>
        </div>

        <div class="card shadow mt-4">
            <div class="card-header bg-primary text-white fw-bold">
                Rekap Data Remote Down
            </div>
            <div class="card-body">
                <a href="tambah_tiket.php" class="btn btn-success mb-3">+ Tambah Laporan Tiket</a>
                
                <!-- Tabel Data -->
                <table class="table table-bordered table-striped">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Perangkat</th>
                            <th>Lokasi Remote</th>
                            <th>Waktu Down</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
<tbody>
                        <?php
                        // Panggil koneksi ke database
                        include 'koneksi.php';
                        
                        // Ambil data dari tabel, urutkan dari laporan paling baru (ID terbesar)
                        $data = mysqli_query($koneksi, "SELECT * FROM laporan_tiket ORDER BY id DESC");
                        $no = 1;

                        // Cek apakah ada data di dalam database
                        if (mysqli_num_rows($data) > 0) {
                            // Jika ada, keluarkan satu per satu datanya
                            while ($row = mysqli_fetch_array($data)) {
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td><?php echo $row['nama_perangkat']; ?></td>
                                <td><?php echo $row['lokasi_remote']; ?></td>
                                
                                <!-- Mengubah format tanggal menjadi rapi -->
                                <td><?php echo date('d-m-Y H:i', strtotime($row['waktu_down'])); ?></td>
                                
                                <td>
                                    <?php if ($row['status'] == 'Down'): ?>
                                        <span class="badge bg-danger">Down</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Resolved</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit_tiket.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <!-- Tombol hapus yang sudah aktif -->
                                    <a href="hapus_tiket.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus tiket ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php 
                            } // penutup kurung kurawal 'while'
                        } else {
                            // Jika tabel kosong, tampilkan pesan ini
                            echo '<tr><td colspan="6" class="text-center text-muted">Belum ada data tiket yang dilaporkan.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>