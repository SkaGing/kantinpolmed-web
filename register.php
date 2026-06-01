<?php 
include 'koneksi.php';

$message = "";

if(isset($_POST['register'])){
    $nama = $_POST["nama"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi"];

    if ($password != $konfirmasi){
        $message = "Konfirmasi password tidak cocok!";
    } else {
        $check_query = "SELECT * FROM users WHERE username = '$username'";
        $check_result = mysqli_query($conn , $check_query);

        if(mysqli_num_rows($check_result) > 0){
            $message = "Username sudah digunakan oleh pengguna lain!";
        } else {
            $insert_query = "INSERT INTO users (nama_lengkap, username, password) VALUES ('$nama', '$username', '$password')";

            if (mysqli_query($conn, $insert_query)) {
                echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
            } else {
                $message = "Terjadi kesalahan: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - E-Kantin Polmed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #fdfaf6; 
            font-family: 'Poppins', sans-serif;
        }
        .bg-food-primary {
            background-color: #e65c00 !important;
        }
        .btn-food {
            background-color: #e65c00;
            color: white;
            font-weight: 600;
            transition: 0.3s;
            border: none;
        }
        .btn-food:hover {
            background-color: #cc5200;
            color: white;
            transform: translateY(-1px);
        }
        .text-food-primary {
            color: #e65c00 !important;
        }
        .card-register {
            border: none;
            border-radius: 20px;
        }
        .form-control:focus {
            border-color: #e65c00;
            box-shadow: 0 0 0 0.25 size rem rgba(230, 92, 0, 0.25);
        }
    </style>
</head>
<body>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark m-0">🍔 E-Kantin Polmed</h2>
                    <p class="text-muted small">Sistem Informasi Pemesanan Jajanan Mahasiswa</p>
                </div>

                <div class="card card-register shadow-sm overflow-hidden">
                    <div class="bg-food-primary text-white text-center py-4">
                        <h4 class="fw-bold m-0">📝 Form Register Akun</h4>
                        <p class="small m-0 text-white-50">Lengkapi data untuk mulai memesan</p>
                    </div>

                    <div class="card-body p-4 bg-white">

                        <?php if($message): ?>
                            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm small rounded-3 mb-4">
                                <strong>Gagal:</strong> <?php echo $message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-dark fw-bold small">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control py-2 rounded-3" placeholder="Contoh: Duta Perdana" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark fw-bold small">Username</label>
                                <input type="text" name="username" class="form-control py-2 rounded-3" placeholder="Buat username unik" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-dark fw-bold small">Password</label>
                                <input type="password" name="password" class="form-control py-2 rounded-3" placeholder="Buat kata sandi aman" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-dark fw-bold small">Konfirmasi Password</label>
                                <input type="password" name="konfirmasi" class="form-control py-2 rounded-3" placeholder="Ulangi kata sandi di atas" required>
                            </div>
                            
                            <button type="submit" name="register" class="btn btn-food w-100 py-2.5 rounded-3 shadow-sm">Daftar Sekarang 🚀</button>
                        </form>

                        <hr class="text-muted my-4">

                        <div class="text-center">
                            <p class="small text-muted mb-1">Sudah punya akun resmi? <a href="login.php" class="text-food-primary fw-bold text-decoration-none">Login di sini</a></p>
                            <a href="index.php" class="text-decoration-none text-secondary small">← Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>

                <div class="text-center text-muted mt-4">
                    <small class="small" style="font-size: 0.75rem;">Sistem Informasi E-Kantin Polmed &copy; 2026</small>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>