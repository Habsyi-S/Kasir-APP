<?php
session_start();
include '../../config/koneksi.php'; // Include file koneksi database

// Ambil parameter filter tanggal dari form (jika ada)
$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';

// Query dasar untuk mengambil data penjualan
$query = "SELECT * FROM penjualan";

// Tambahkan filter tanggal jika kedua parameter diisi
if ($tgl_mulai && $tgl_selesai) {
    $query .= " WHERE tanggal BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'";
} elseif ($tgl_mulai) {
    $query .= " WHERE tanggal >= '$tgl_mulai 00:00:00'";
} elseif ($tgl_selesai) {
    $query .= " WHERE tanggal <= '$tgl_selesai 23:59:59'";
}

// Urutkan berdasarkan tanggal terbaru
$query .= " ORDER BY tanggal DESC";

$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../asset/style.css">
</head>
<body>

    <?php include '../../component/navbar.php' ?>

    <div class="container mt-4">
        <h2 class="mb-4">Laporan Penjualan</h2>

        <!-- Form Filter Tanggal -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="get">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="tgl_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="tgl_mulai" id="tgl_mulai" value="<?php echo $tgl_mulai; ?>">
                        </div>
                        <div class="col-md-4">
                            <label for="tgl_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="tgl_selesai" id="tgl_selesai" value="<?php echo $tgl_selesai; ?>">
                        </div>
                        <div class="col-md-4 align-self-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tombol Export CSV -->
        <div class="mb-3">
            <a href="export_csv.php?tgl_mulai=<?php echo $tgl_mulai; ?>&tgl_selesai=<?php echo $tgl_selesai; ?>" class="btn btn-success">
                <i class="fas fa-file-csv"></i> Export ke CSV
            </a>
        </div>

        <!-- Tabel Laporan -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No Nota</th>
                        <th>Tanggal</th>
                        <th>Total Harga</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Looping untuk menampilkan setiap baris hasil query
                    while ($row = mysqli_fetch_assoc($result)) {
                        $id_penjualan = $row['id_penjualan'];
                        $tanggal = $row['tanggal'];
                        $total_harga = $row['total_harga'];
                        $bayar = $row['bayar'];
                        $kembalian = $row['kembalian'];
                    ?>
                    <tr>
                        <td>#<?php echo $id_penjualan; ?></td>
                        <td><?php echo $tanggal; ?></td>
                        <td>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($bayar, 0, ',', '.'); ?></td>
                        <td>Rp <?php echo number_format($kembalian, 0, ',', '.'); ?></td>
                        <td>
                            <!-- Tombol Lihat Detail -->
                            <a href="detail.php?id=<?php echo $id_penjualan; ?>" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
                <!-- Footer kecil (opsional) -->
        <div class="text-center mt-5 text-muted">
            <small>&copy; 2026 Aplikasi Kasir - Habsyi</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>