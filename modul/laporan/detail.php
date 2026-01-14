<?php
session_start();
include '../../config/koneksi.php'; // Include file koneksi database

// Ambil ID penjualan dari URL
$id_penjualan = $_GET['id'];

// Query untuk mengambil data penjualan berdasarkan ID
$query_penjualan = "SELECT * FROM penjualan WHERE id_penjualan = $id_penjualan";
$result_penjualan = mysqli_query($koneksi, $query_penjualan);
$data_penjualan = mysqli_fetch_assoc($result_penjualan);

// Query JOIN untuk mengambil detail penjualan dan informasi produk
// JOIN digunakan untuk menggabungkan data dari dua tabel (detail_penjualan dan produk)
// INNER JOIN artinya hanya akan menampilkan record yang cocok di kedua tabel
// ON adalah kondisi penggabungan, yaitu detail_penjualan.id_produk = produk.id_produk
$query_detail = "
    SELECT 
        dp.qty,
        dp.subtotal,
        p.nama_produk,
        p.harga_jual
    FROM detail_penjualan dp
    INNER JOIN produk p ON dp.id_produk = p.id_produk
    WHERE dp.id_penjualan = $id_penjualan
";

$result_detail = mysqli_query($koneksi, $query_detail);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #<?php echo $id_penjualan; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Detail Transaksi #<?php echo $id_penjualan; ?></h2>

        <!-- Informasi Umum Transaksi -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <strong>Tanggal:</strong><br>
                        <?php echo $data_penjualan['tanggal']; ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Total Harga:</strong><br>
                        Rp <?php echo number_format($data_penjualan['total_harga'], 0, ',', '.'); ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Bayar:</strong><br>
                        Rp <?php echo number_format($data_penjualan['bayar'], 0, ',', '.'); ?>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <strong>Kembalian:</strong><br>
                        Rp <?php echo number_format($data_penjualan['kembalian'], 0, ',', '.'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Rincian Barang -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga Jual</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Looping untuk menampilkan setiap item detail penjualan
                    // Di sini kita menampilkan data dari hasil JOIN antara detail_penjualan dan produk
                    while ($row = mysqli_fetch_assoc($result_detail)) {
                        $nama_produk = htmlspecialchars($row['nama_produk']); // Hindari XSS
                        $harga_jual = $row['harga_jual'];
                        $qty = $row['qty'];
                        $subtotal = $row['subtotal'];
                    ?>
                    <tr>
                        <td><?php echo $nama_produk; ?></td>
                        <td>Rp <?php echo number_format($harga_jual, 0, ',', '.'); ?></td>
                        <td><?php echo $qty; ?></td>
                        <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="index.php" class="btn btn-secondary mt-3">
            <i class="fas fa-arrow-left"></i> Kembali ke Laporan
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>