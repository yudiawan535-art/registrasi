<?php
session_start();
require "fungsi.php";

if (isset($_SESSION['login'])) {
    $target = (strtolower($_SESSION['role'] ?? '') === 'pelamar') ? 'pelamar/indeks.php' : 'panitia/indeks.php';
    header("Location: $target");
    exit;
}

if (isset($_POST['registrasi'])) {
    $hasil = buatAkun($_POST);

    if ($hasil === 1) {
        echo "<script>
                alert('Berhasil! Registrasi akun berhasil.');
                window.location.href = 'login.php';
              </script>";
    } else if ($hasil === -1) {
        echo "<script>
                alert('Gagal! Username sudah terdaftar.');
              </script>";
    } else {
        echo "<script>
                alert('Gagal! Lengkapi semua data sebelum mendaftar.');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - ASPMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f9ff 0%, #eef5ff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card-custom {
            border: 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        .left-panel {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 35px;
        }

        .right-panel {
            padding: 35px;
            background: #fff;
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 14px;
        }

        .btn-primary {
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #1d4ed8, #2563eb);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="indeks.php">ASPMB</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="indeks.php">Beranda</a>
                <a class="nav-link active" href="registrasi.php">Registrasi</a>
                <a class="nav-link" href="login.php">Login</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card card-custom">
                    <div class="row g-0">
                        <div class="col-md-5 left-panel">
                            <h3 class="fw-bold mb-3">Buat akun baru</h3>
                            <p class="mb-4">Daftarkan diri Anda untuk mulai mengakses sistem pendaftaran dengan mudah.</p>
                            <ul class="list-unstyled">
                                <li>✓ Mudah dan cepat</li>
                                <li>✓ Aman dan terpercaya</li>
                                <li>✓ Bisa dipakai untuk akses sistem</li>
                            </ul>
                        </div>
                        <div class="col-md-7 right-panel">
                            <h4 class="fw-bold mb-2">Form Registrasi</h4>
                            <p class="text-muted mb-4">Silakan isi data berikut dengan benar.</p>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Username</label>
                                    <input type="text" class="form-control" name="username" placeholder="Masukkan username" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kata Sandi</label>
                                    <input type="password" class="form-control" name="password" placeholder="Masukkan kata sandi" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Peran</label>
                                    <select class="form-select" name="peran">
                                        <option value="pelamar">Pelamar</option>
                                        <option value="panitia">Panitia</option>
                                    </select>
                                </div>
                                <button type="submit" name="registrasi" class="btn btn-primary w-100 mt-2">Daftar Sekarang</button>
                                <p class="text-center mt-3 mb-0">
                                    Sudah punya akun? <a href="login.php">Login di sini</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>