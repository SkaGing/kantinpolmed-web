<?php 
    session_start();
    include 'koneksi.php';

    $message = "";
    if(isset($_POST["login"])){
        $username = mysqli_real_escape_string($conn, $_POST["username"]);
        $password = mysqli_real_escape_string($conn, $_POST["password"]);

        $query = "SELECT * FROM users WHERE username ='$username' AND password = '$password' ";
        $cek = mysqli_query($conn, $query);

        if(mysqli_num_rows($cek) > 0){
            $_SESSION["user"] = $username;
            header("Location: dashboard.php");
            exit;
        }else{
            $message = "Username atau password salah, coba cek kembali!";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Kantin Polmed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #fdfaf6; 
            font-family: 'Poppins', sans-serif;
        }
        .text-food-primary {
            color: #e65c00 !important;
        }
        .btn-food {
            background-color: #e65c00;
            color: white;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-food:hover {
            background-color: #cc5200;
            color: white;
        }
        .card-login {
            border: none;
            border-radius: 20px;
        }
    </style>
</head>
<body>

    <div class="container mt-5 pt-4">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card card-login shadow-sm border border-light">
                    <div class="card-body p-5 bg-white rounded-4">
                        
                        <div class="text-center mb-3">
                            <span class="fs-1">🍔</span>
                            <h3 class="fw-bold text-food-primary mt-2">E-Kantin Polmed</h3>
                            <p class="text-muted small">Silakan login untuk memesan makanan</p>
                        </div>

                        <?php if($message): ?>
                            <div class="alert alert-danger p-2 text-center small border-0 rounded-3"><?= $message ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg fs-6 rounded-3" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg fs-6 rounded-3" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" name="login" class="btn btn-food w-100 mt-3 py-2.5 rounded-3 shadow-sm">
                                Masuk & Mulai Pesan
                            </button>
                        </form>
                        
                        <div class="text-center mt-4 pt-2 border-top">
                            <small class="text-muted">Belum punya akun? <a href="register.php" class="text-food-primary text-decoration-none fw-bold">Daftar di sini</a></small><br>
                            <small class="d-block mt-2"><a href="index.php" class="text-decoration-none text-muted small">← Kembali ke Beranda</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>