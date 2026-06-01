<?php 
    session_start();
    include 'koneksi.php';

    if(!isset($_SESSION["user"])){
        header("Location: login.php");
        exit;
    }

    if(isset($_POST["submit"])){
        $nomor_pesanan  = mysqli_real_escape_string($conn, $_POST["nomor_pesanan"]);
        $nama_pemesan   = mysqli_real_escape_string($conn, $_POST["nama_pemesan"]);
        $nama_pesanan   = mysqli_real_escape_string($conn, $_POST["nama_pesanan"]);
        $jumlah_pesanan = mysqli_real_escape_string($conn, $_POST["jumlah_pesanan"]);
        $nomor_meja     = mysqli_real_escape_string($conn, $_POST["nomor_meja"]);
        $total_harga    = mysqli_real_escape_string($conn, $_POST["total_harga"]);

        $query = "INSERT INTO pesanan (nomor_pesanan, nama_pemesan, nama_pesanan, jumlah_pesanan, nomor_meja, total_harga) 
                  VALUES ('$nomor_pesanan', '$nama_pemesan', '$nama_pesanan', '$jumlah_pesanan', '$nomor_meja', '$total_harga')";
        
        $result = mysqli_query($conn, $query);

        if(mysqli_affected_rows($conn) > 0){
            echo "<script>
                    alert('Pesanan Kantin Berhasil Ditambahkan!'); 
                    window.location.href = 'dashboard.php';
                </script>";
        } else { 
            echo "<script>
                    alert('Gagal menambahkan data, periksa kembali inputan Anda.'); 
                    window.location.href = 'dashboard.php';
                </script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan - E-Kantin Polmed</title>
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
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-food:hover {
            background-color: #cc5200;
            color: white;
        }
        .card-custom {
            border: none;
            border-radius: 20px;
        }
    </style>
</head>
<body>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card card-custom shadow-sm border border-light overflow-hidden">
                    
                    <div class="card-header bg-food-primary text-white py-3 text-center">
                        <h5 class="mb-0 fw-bold">📝 Form Input Pesanan Baru</h5>
                    </div>
                    
                    <div class="card-body p-4 bg-white">
                        <form method="POST">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">Nomor Pesanan</label>
                                <input type="number" name="nomor_pesanan" class="form-control rounded-3" placeholder="Contoh: 101" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">Nama Pemesan (Mahasiswa)</label>
                                <input type="text" name="nama_pemesan" class="form-control rounded-3" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">Menu yang Dipesan</label>
                                <input type="text" name="nama_pesanan" class="form-control rounded-3" placeholder="Contoh: Ayam Penyet + Es Teh" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary small">Jumlah Porsi</label>
                                    <input type="number" name="jumlah_pesanan" class="form-control rounded-3" placeholder="Contoh: 2" min="1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary small">Nomor Meja</label>
                                    <input type="text" name="nomor_meja" class="form-control rounded-3" placeholder="Contoh: M-04" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary small">Total Harga (Rp)</label>
                                <input type="number" name="total_harga" class="form-control rounded-3" placeholder="Contoh: 15000" required>
                            </div>
                        
                            <hr class="my-4 text-muted">
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <a href="dashboard.php" class="btn btn-light border rounded-3 px-3">← Kembali</a>
                                <button type="submit" name="submit" class="btn btn-food px-4 py-2 rounded-3 shadow-sm">Tambah Pesanan</button>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>