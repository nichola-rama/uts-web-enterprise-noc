<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}

// Panggil database
include 'koneksi.php';

// Tangkap ID dari URL (yang dikirim oleh tombol edit di index.php)
$id = $_GET['id'];

// Cari data tiket di database yang ID-nya cocok
$query = mysqli_query($koneksi, "SELECT * FROM laporan_tiket WHERE id='$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Laporan - NOC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header bg-warning text-dark fw-bold">
                Formulir Edit Tiket
            </div>
            <div class="card-body">
                <form action="proses_edit.php" method="POST">
                    
                    <!-- Ini PENTING: Kita sembunyikan ID tiketnya di sini agar file proses tau data mana yang diupdate -->
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Perangkat</label>
                        <input type="text" name="nama_perangkat" class="form-control" value="<?php echo $data['nama_perangkat']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi Remote / Cabang</label>
                        <input type="text" name="lokasi_remote" class="form-control" value="<?php echo $data['lokasi_remote']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu Down</label>
                        <input type="datetime-local" name="waktu_down" class="form-control" value="<?php echo $data['waktu_down']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Saat Ini</label>
                        <select name="status" class="form-select" required>
                            <!-- Logika PHP kecil untuk memilih opsi yang sesuai dengan database -->
                            <option value="Down" <?php if($data['status'] == 'Down') echo 'selected'; ?>>Down (Masih Mati)</option>
                            <option value="Resolved" <?php if($data['status'] == 'Resolved') echo 'selected'; ?>>Resolved (Sudah Nyala)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan / Kendala</label>
                        <textarea name="keterangan" class="form-control" rows="3"><?php echo $data['keterangan']; ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning fw-bold">Update Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>