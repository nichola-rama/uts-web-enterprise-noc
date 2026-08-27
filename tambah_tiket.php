<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Laporan - NOC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header bg-success text-white fw-bold">
                Formulir Laporan Tiket Baru
            </div>
            <div class="card-body">
                <form action="proses_tambah.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Perangkat</label>
                        <input type="text" name="nama_perangkat" class="form-control" placeholder="Contoh: Router MikroTik CCR1009" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi Remote / Cabang</label>
                        <input type="text" name="lokasi_remote" class="form-control" placeholder="Contoh: Cabang BSD Raya" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu Down</label>
                        <!-- Tipe 'datetime-local' akan memunculkan kalender dan jam otomatis! -->
                        <input type="datetime-local" name="waktu_down" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Saat Ini</label>
                        <select name="status" class="form-select" required>
                            <option value="Down">Down (Masih Mati)</option>
                            <option value="Resolved">Resolved (Sudah Nyala)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Keterangan / Kendala</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Indikasi kabel fiber optik putus..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>