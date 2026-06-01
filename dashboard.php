<?php 
    session_start();
    include 'koneksi.php';

    if(!isset($_SESSION["user"])){
        header("Location: login.php");
        exit;
    }

    $query = "SELECT * FROM pesanan";
    $pesanan = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pesanan - E-Kantin Polmed</title>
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
        .text-food-primary {
            color: #e65c00 !important;
        }
        .table-food-header {
            background-color: #fbeee6 !important;
            color: #cc5200 !important;
        }
        .card-menu {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }
        .card-menu:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-food-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">🍔 Dashboard E-Kantin</a>
            <div class="d-flex align-items-center text-white">
                <span class="small me-3">Halo, <strong><?= htmlspecialchars($_SESSION["user"]) ?></strong> 👋</span>
                <a href="logout.php" class="btn btn-light btn-sm text-danger fw-bold rounded-3 px-3" onclick="return confirm('Yakin ingin logout?')">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark m-0">Daftar Antrean Pesanan</h2>
                <p class="text-muted small mb-0">Kelola data pesanan makanan dan minuman mahasiswa</p>
            </div>
            <a href="tambah.php" class="btn btn-success shadow-sm rounded-3 fw-bold px-3 py-2">
                ➕ Tambah Pesanan Baru
            </a>
        </div>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-5">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="table-food-header border-bottom">
                                <th class="px-4 py-3 text-center">No</th>
                                <th class="py-3">No. Pesanan</th>
                                <th class="py-3">Nama Pemesan</th>
                                <th class="py-3">Menu Pesanan</th>
                                <th class="py-3 text-center">Jumlah</th>
                                <th class="py-3 text-center">No. Meja</th>
                                <th class="py-3">Total Harga</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            while($row = mysqli_fetch_assoc($pesanan)) : 
                            ?>
                            <tr class="border-bottom">
                                <td class="px-4 text-center text-muted"><?= $no ?></td>
                                <td class="text-secondary fw-bold"><?= htmlspecialchars($row["nomor_pesanan"]) ?></td>
                                <td class="fw-bold text-dark"><?= htmlspecialchars($row["nama_pemesan"]) ?></td>
                                <td><?= htmlspecialchars($row["nama_pesanan"]) ?></td>
                                <td class="text-center"><span class="badge bg-secondary rounded-pill"><?= $row["jumlah_pesanan"] ?></span></td>
                                <td class="text-center fw-bold text-secondary"><?= htmlspecialchars($row["nomor_meja"]) ?></td>
                                <td class="fw-bold text-food-primary">Rp <?= number_format($row["total_harga"], 0, ',', '.') ?></td>
                                <td class="px-4 text-center">
                                    <div class="btn-group gap-1">
                                        <button type="button" onclick="window.location.href='edit.php?id=<?= $row['nomor_pesanan'] ?>'" class="btn btn-warning btn-sm rounded-2 px-3 fw-bold text-white">Edit</button>
                                        
                                        <button type="button" onclick="if(confirm('Apakah data pesanan ini ingin dihapus?')) window.location.href='hapus.php?id=<?= $row['nomor_pesanan'] ?>'" class="btn btn-danger btn-sm rounded-2 px-3 fw-bold text-white">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <?php 
                            $no++; 
                            endwhile; 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="my-5">
            <h4 class="fw-bold text-dark mb-1">Katalog Menu & Harga Kantin 📋</h4>
            <p class="text-muted small mb-4">Referensi menu aktif yang tersedia untuk dipesan</p>
            
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card card-menu shadow-sm p-3 bg-white text-center">
                        <div class="fs-1 mb-2">🍗</div>
                        <h6 class="fw-bold mb-1 text-dark">Ayam Penyet</h6>
                        <p class="text-food-primary fw-bold small mb-0">Rp 15.000</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-menu shadow-sm p-3 bg-white text-center">
                        <div class="fs-1 mb-2">🍜</div>
                        <h6 class="fw-bold mb-1 text-dark">Mie Sop Kampung</h6>
                        <p class="text-food-primary fw-bold small mb-0">Rp 12.000</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-menu shadow-sm p-3 bg-white text-center">
                        <div class="fs-1 mb-2">🍱</div>
                        <h6 class="fw-bold mb-1 text-dark">Nasi Goreng Spesial</h6>
                        <p class="text-food-primary fw-bold small mb-0">Rp 14.000</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-menu shadow-sm p-3 bg-white text-center">
                        <div class="fs-1 mb-2">🍹</div>
                        <h6 class="fw-bold mb-1 text-dark">Teh Manis Dingin</h6>
                        <p class="text-food-primary fw-bold small mb-0">Rp 3.000</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <footer class="text-center text-muted py-4 mt-5 bg-white border-top">
        <p class="mb-0 small">Sistem Informasi E-Kantin Polmed &copy; 2026</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>