<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Laporan Jaringan</title>
    <!-- Kita pakai Bootstrap CDN agar tampilan formulirnya langsung rapi dan modern -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">

    <div class="card shadow p-4" style="width: 350px;">
        <h4 class="text-center mb-3 fw-bold">NOC System Login</h4>
        
        <!-- Notifikasi jika gagal login -->
        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
            <div class="alert alert-danger p-2 text-center" style="font-size: 14px;">
                Username atau Password salah!
            </div>
        <?php endif; ?>

        <!-- Formulir Login -->
        <form action="proses_login.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-2">Masuk</button>
        </form>
    </div>

</body>
</html>