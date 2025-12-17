<!doctype html>
<html lang="en">

<head>
    <title>Dashboard Supermarket | Fresh & Modern</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* CSS Kustom */
        body {
            background-color: #f0f2f5; /* Background sangat terang */
        }
        .main-header {
            background: linear-gradient(135deg, #0d6efd 0%, #0c4d96 100%); /* Gradien biru yang menarik */
            color: white;
            padding: 3rem 0;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            margin-bottom: 2rem;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="#produk.php">
                    <i class="bi bi-shop me-2"></i> SUPERMARKET DASHBOARD
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active fw-bold" href="./produk/index.php">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./staff/index.php">Staff</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./order/index.php">Order</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-sm btn-outline-primary ms-2" href="#">
                                <i class="bi bi-person-circle"></i> Admin
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="main-header">
            <div class="container">
                <h1 class="display-4 fw-light">Ringkasan Hari Ini</h1>
                <p class="lead">Selasa, 15 Desember 2025 | Waktu Server: 11:38 WIB</p>
            </div>
        </div>

    </header>

    <main class="container">
        
        <h2 class="h4 mb-4 fw-bold text-secondary">Statistik Kunci</h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5" style="margin-top: -6rem;"> 
            <div class="col">
                <div class="card stat-card bg-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-primary text-uppercase small">Penjualan (Net)</h6>
                                <div class="h2 fw-bold text-dark">Rp 4.5 Jt</div>
                                <span class="badge bg-success-subtle text-success">
                                    <i class="bi bi-arrow-up"></i> +12%
                                </span> dari kemarin
                            </div>
                            <i class="bi bi-currency-dollar display-5 text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col">
                <div class="card stat-card bg-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-warning text-uppercase small">Pesanan Baru</h6>
                                <div class="h2 fw-bold text-dark">12</div>
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="bi bi-arrow-down"></i> -5%
                                </span> dari target
                            </div>
                            <i class="bi bi-cart-fill display-5 text-warning opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stat-card bg-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-success text-uppercase small">Item Stok Rendah</h6>
                                <div class="h2 fw-bold text-dark">18</div>
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Mendesak
                                </span>
                            </div>
                            <i class="bi bi-box-seam display-5 text-success opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card stat-card bg-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-info text-uppercase small">Staff Hadir</h6>
                                <div class="h2 fw-bold text-dark">32/35</div>
                                <span class="badge bg-info-subtle text-info">
                                    91%
                                </span> Kehadiran
                            </div>
                            <i class="bi bi-person-check-fill display-5 text-info opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white fw-bold">
                        <i class="bi bi-activity me-2"></i> Aktivitas dan Log Terbaru
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Penambahan Stok Massal (Kategori Minyak)
                                <span class="badge bg-success">Selesai</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Pesanan #202403 Menunggu Pembayaran
                                <span class="badge bg-warning text-dark">Pending</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Pengajuan Cuti Staf (Kasir B)
                                <span class="badge bg-info">Review</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                Produk 'Beras 5kg' mencapai batas stok minimum.
                                <span class="badge bg-danger">Urgent</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-light fw-bold">
                        <i class="bi bi-lightning-fill me-2"></i> Tindakan Cepat
                    </div>
                    <div class="card-body d-grid gap-3">
                        <a href="tambah.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-plus-circle-fill me-2"></i> Tambah Produk Baru
                        </a>
                        <a href="order.php?status=pending" class="btn btn-outline-warning">
                            <i class="bi bi-receipt me-2"></i> Proses Pesanan Pending
                        </a>
                        <a href="laporan.php" class="btn btn-outline-secondary">
                            <i class="bi bi-file-earmark-text me-2"></i> Unduh Laporan Penjualan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-top text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0 small text-muted">&copy; 2025 Fresh & Modern Dashboard. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>