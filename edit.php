<?php 
session_start();
include 'koneksi.php';

// Pastikan user sudah login sebelum mengedit
if(!isset($_SESSION["user"])){
    header("Location: login.php");
    exit;
}

$message = "";

// 1. AMBIL DATA LAMA BERDASARKAN NOMOR PESANAN YANG DIKIRIM (GET)
if (isset($_GET['id'])) {
    $id_pesanan = $_GET['id'];
    
    // Query untuk mengambil data pesanan spesifik
    $query_select = "SELECT * FROM pesanan WHERE nomor_pesanan = '$id_pesanan'";
    $result_select = mysqli_query($conn, $query_select);
    
    // Simpan ke dalam variabel $pesanan agar tidak undefined variable lagi
    if (mysqli_num_rows($result_select) > 0) {
        $pesanan = mysqli_fetch_assoc($result_select);
    } else {
        echo "<script>alert('Data tidak ditemukan!'); window.location='dashboard.php';</script>";
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}

// 2. PROSES UPDATE DATA KETIKA TOMBOL UPDATE DIKLIK (POST)
if (isset($_POST['update'])) {
    $nama_pemesan   = $_POST['nama_pemesan'];
    $nama_pesanan   = $_POST['nama_pesanan'];
    $jumlah_pesanan = $_POST['jumlah_pesanan'];
    $nomor_meja     = $_POST['nomor_meja'];
    $total_harga    = $_POST['total_harga'];

    $query_update = "UPDATE pesanan SET 
                        nama_pemesan = '$nama_pemesan', 
                        nama_pesanan = '$nama_pesanan', 
                        jumlah_pesanan = '$jumlah_pesanan', 
                        nomor_meja = '$nomor_meja', 
                        total_harga = '$total_harga' 
                     WHERE nomor_pesanan = '$id_pesanan'";

    if (mysqli_query($conn, $query_update)) {
        echo "<script>alert('Data Pesanan Berhasil Diperbarui!'); window.location='dashboard.php';</script>";
        exit;
    } else {
        $message = "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan - E-Kantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card-custom {
            max-width: 500px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-radius: 8px;
        }
        .form-control {
            border-color: #dee2e6;
            padding: 0.6rem 0.75rem;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #e65c00;
        }
        .btn-update {
            background-color: #ffc107;
            color: #000;
            font-weight: 600;
            border: none;
        }
        .btn-update:hover {
            background-color: #e0a800;
        }
        label {
            color: #495057;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
        <div class="card card-custom w-100 bg-white p-4">
            
            <h3 class="text-center mb-4 fw-bold" style="color: #e65c00;">Form Edit Pesanan</h3>

            <?php if($message): ?>
                <div class="alert alert-danger alert-dismissible fade show small py-2">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label>Nomor Pesanan</label>
                    <input type="text" class="form-control bg-light text-muted" value="<?= htmlspecialchars($pesanan['nomor_pesanan']) ?>" readonly>
                </div>

                <div class="mb-3">
                    <label>Nama Pemesan (Mahasiswa)</label>
                    <input type="text" name="nama_pemesan" class="form-control" value="<?= htmlspecialchars($pesanan['nama_pemesan']) ?>" required>
                </div>

                <div class="mb-3">
                    <label>Menu yang Dipesan</label>
                    <input type="text" name="nama_pesanan" class="form-control" value="<?= htmlspecialchars($pesanan['nama_pesanan']) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Jumlah Porsi</label>
                        <input type="number" name="jumlah_pesanan" class="form-control" value="<?= htmlspecialchars($pesanan['jumlah_pesanan']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Nomor Meja</label>
                        <input type="text" name="nomor_meja" class="form-control" value="<?= htmlspecialchars($pesanan['nomor_meja']) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label>Total Harga (Rp)</label>
                    <input type="number" name="total_harga" class="form-control" value="<?= htmlspecialchars($pesanan['total_harga']) ?>" required>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="dashboard.php" class="btn btn-light border w-100 py-2 fw-medium">Kembali</a>
                    <button type="submit" name="update" class="btn btn-update w-100 py-2 rounded-2">Update Data</button>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>