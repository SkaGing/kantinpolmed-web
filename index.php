<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Kantin Polmed - Pemesanan Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #fdfaf6; /* Warna broken white hangat khas kuliner */
            font-family: 'Poppins', sans-serif;
        }
        /* Custom warna tema food (Orange-Red) */
        .bg-food-primary {
            background-color: #e65c00 !important;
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
            transform: translateY(-2px);
        }
        .card-menu {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }
        .card-menu:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-food-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                🍔 Kantin Digital Polmed
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-line"></span>
            </button>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="p-5 mb-4 bg-white rounded-4 shadow-sm border border-light text-center">
            <div class="container-fluid py-3">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">Politeknik Negeri Medan</span>
                <h1 class="display-5 fw-bold text-food-primary mb-3">Lapar di Sela Kuliah?</h1>
                <p class="col-md-8 fs-5 mx-auto text-muted mb-4">
                    Gak perlu antre lama lagi di kantin pas jam istirahat. Pilih menu kesukaanmu, pesan lewat aplikasi, dan tinggal ambil saat sudah siap!
                </p>
                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <a href="login.php" class="btn btn-food btn-lg px-5 py-3 rounded-pill shadow-sm">
                        Mulai Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <h3 class="fw-bold mb-4 text-center">Menu Terpopuler Hari Ini 🔥</h3>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-menu shadow-sm p-3 bg-white text-center">
                    <div class="fs-1 mb-2">🍗</div>
                    <h5 class="fw-bold mb-1">Ayam Penyet Kantin</h5>
                    <p class="text-muted small">Nasi + Ayam Goreng + Sambal Korek</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-menu shadow-sm p-3 bg-white text-center">
                    <div class="fs-1 mb-2">🍜</div>
                    <h5 class="fw-bold mb-1">Mie Sop Kampung</h5>
                    <p class="text-muted small">Mie + Kuah Kaldu Gurih + Suwiran Ayam</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-menu shadow-sm p-3 bg-white text-center">
                    <div class="fs-1 mb-2">🍹</div>
                    <h5 class="fw-bold mb-1">Teh Manis Dingin</h5>
                    <p class="text-muted small">Segar, Manis, Pas buat Pelepas Dahaga</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center text-muted py-4 mt-5 border-top bg-white">
        <p class="mb-0 small">&copy; 2026 Proyek Tugas Akhir / Pemrograman Web - Polmed</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>