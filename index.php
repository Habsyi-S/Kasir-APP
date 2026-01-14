<?php
// Include koneksi database dari folder config
include 'config/koneksi.php';

// Query untuk menghitung total jenis produk
$query_produk = "SELECT COUNT(*) as total_produk FROM produk";
$result_produk = mysqli_query($koneksi, $query_produk);
$row_produk = mysqli_fetch_assoc($result_produk);
$total_produk = $row_produk['total_produk'];

// Query untuk menghitung total transaksi
$query_transaksi = "SELECT COUNT(*) as total_transaksi FROM penjualan";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
$row_transaksi = mysqli_fetch_assoc($result_transaksi);
$total_transaksi = $row_transaksi['total_transaksi'];

// Query untuk menghitung total pendapatan (jumlah semua total_harga)
$query_pendapatan = "SELECT SUM(total_harga) as total_pendapatan FROM penjualan";
$result_pendapatan = mysqli_query($koneksi, $query_pendapatan);
$row_pendapatan = mysqli_fetch_assoc($result_pendapatan);
$total_pendapatan = $row_pendapatan['total_pendapatan'] ?? 0; // Jika belum ada transaksi, default 0
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Kasir</title>
    <!-- Load Bootstrap 5 dari CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon (opsional tapi disarankan) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/style.css">
</head>
<body>

    <?php include 'component/navbar.php' ?>

    <div class="container py-4">
        <!-- Jumbotron / Ucapan Selamat Datang -->
        <div class="jumbotron text-center mb-4">
            <h1 class="display-5 fw-bold text-primary">
                <i class="fas fa-cash-register me-2"></i>Selamat Datang di Aplikasi Kasir
            </h1>
            <p class="lead text-muted mt-2">
                Kelola penjualan, produk, dan laporan dengan mudah dan cepat.
            </p>
        </div>

        <!-- Statistik Dashboard -->
        <div class="row g-4">
            <!-- Card 1: Total Jenis Produk -->
            <div class="col-md-4 col-sm-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="icon bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="fas fa-box-open fa-2x text-primary"></i>
                        </div>
                        <h5 class="card-title">Total Jenis Produk</h5>
                        <h2 class="display-6 fw-bold text-primary mt-2"><?php echo number_format($total_produk, 0, ',', '.'); ?></h2>
                        <a href="modul/produk/index.php" class="btn btn-outline-primary btn-sm mt-3">
                            <i class="fas fa-list"></i> Lihat Produk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Transaksi -->
            <div class="col-md-4 col-sm-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="icon bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="fas fa-receipt fa-2x text-success"></i>
                        </div>
                        <h5 class="card-title">Total Transaksi</h5>
                        <h2 class="display-6 fw-bold text-success mt-2"><?php echo number_format($total_transaksi, 0, ',', '.'); ?></h2>
                        <a href="modul/laporan/index.php" class="btn btn-outline-success btn-sm mt-3">
                            <i class="fas fa-file-invoice"></i> Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3: Total Pendapatan -->
            <div class="col-md-4 col-sm-6">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="icon bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="fas fa-chart-line fa-2x text-info"></i>
                        </div>
                        <h5 class="card-title">Total Pendapatan</h5>
                        <h2 class="display-6 fw-bold text-info mt-2">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h2>
                        <a href="modul/transaksi/index.php" class="btn btn-outline-info btn-sm mt-3">
                            <i class="fas fa-plus-circle"></i> Tambah Transaksi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer kecil (opsional) -->
        <div class="text-center mt-5 text-muted">
            <small>&copy; 2026 Aplikasi Kasir - Habsyi</small>
        </div>
    </div>

    <!-- Load Bootstrap JS (untuk interaktivitas jika diperlukan) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>