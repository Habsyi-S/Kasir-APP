<?php
session_start(); // Fungsi session_start() wajib dipanggil di awal file untuk mengaktifkan session
include '../../config/koneksi.php'; // Include file koneksi database

// Inisialisasi session keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = array(); // Membuat array kosong untuk keranjang belanja
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../../asset/style.css">
</head>
<body>

    <?php include '../../component/navbar.php' ?>

    <div class="container mt-4">
        <h2 class="mb-4">Form Transaksi Penjualan</h2>

        <div class="card">
            <div class="card-body">
                <form method="get" action="proses.php">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="produk" class="form-label">Pilih Produk</label>
                            <!-- Select2 digunakan untuk membuat dropdown searchable -->
                            <select name="id_produk" id="produk" class="form-select" required>
                                <option value="">-- Pilih Produk --</option>
                                <?php
                                // Query untuk mengambil semua data produk
                                $query_produk = "SELECT * FROM produk ORDER BY nama_produk ASC";
                                $result_produk = mysqli_query($koneksi, $query_produk);

                                // Looping untuk menampilkan semua produk sebagai opsi
                                while ($row_produk = mysqli_fetch_assoc($result_produk)) {
                                    $id_produk = $row_produk['id_produk'];
                                    $nama_produk = htmlspecialchars($row_produk['nama_produk']);
                                    $harga_jual = $row_produk['harga_jual'];
                                    echo "<option value='$id_produk' data-harga='$harga_jual'>$nama_produk - Rp " . number_format($harga_jual, 0, ',', '.') . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="qty" class="form-label">Qty</label>
                            <input type="number" class="form-control" name="qty" id="qty" value="1" min="1" required>
                        </div>
                        <div class="col-md-3 align-self-end">
                            <input type="hidden" name="aksi" value="tambah"> <!-- Parameter aksi untuk proses.php -->
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Rincian Belanja</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Produk</th>
                                <th>Harga Satuan</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Variabel untuk menghitung total belanja
                            $total_belanja = 0;

                            // Cek apakah ada item di keranjang
                            if (count($_SESSION['keranjang']) > 0) {
                                // Looping untuk menampilkan setiap item di keranjang
                                foreach ($_SESSION['keranjang'] as $key => $item) {
                                    $id_produk = $item['id_produk'];
                                    $nama_produk = $item['nama_produk'];
                                    $harga_satuan = $item['harga_satuan'];
                                    $qty = $item['qty'];
                                    $subtotal = $item['subtotal'];

                                    // Tambahkan subtotal ke total belanja
                                    $total_belanja += $subtotal;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($nama_produk); ?></td>
                                <td>Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></td>
                                <td><?php echo $qty; ?></td>
                                <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                                <td>
                                    <!-- Link untuk menghapus item dari keranjang -->
                                    <a href="proses.php?aksi=hapus_item&key=<?php echo $key; ?>" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php
                                }
                            } else {
                                // Tampilkan pesan jika keranjang kosong
                                echo '<tr><td colspan="5" class="text-center">Keranjang belanja masih kosong</td></tr>';
                            }
                            ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3">TOTAL BELANJA</th>
                                <th>Rp <?php echo number_format($total_belanja, 0, ',', '.'); ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Form untuk input pembayaran -->
                <form method="post" action="proses.php">
                    <input type="hidden" name="aksi" value="simpan_transaksi">
                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label for="total_harga" class="form-label">Total Harga</label>
                            <input type="text" class="form-control" id="total_harga" value="<?php echo $total_belanja; ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label for="uang_bayar" class="form-label">Uang Bayar</label>
                            <input type="number" class="form-control" name="uang_bayar" id="uang_bayar" required>
                        </div>
                        <div class="col-md-4">
                            <label for="kembalian" class="form-label">Kembalian</label>
                            <input type="text" class="form-control" id="kembalian" readonly>
                        </div>
                    </div>

                    <!-- Tombol Simpan Transaksi -->
                    <?php if(count($_SESSION['keranjang']) > 0): ?>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-success" id="btn_simpan" disabled>
                            <i class="fas fa-save"></i> Simpan Transaksi
                        </button>
                    </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
                <!-- Footer kecil (opsional) -->
        <div class="text-center mt-5 text-muted">
            <small>&copy; 2026 Aplikasi Kasir - Habsyi</small>
        </div>
    </div>

    <!-- Load CDN JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function() {
        // Inisialisasi Select2 pada elemen select dengan id 'produk'
        $('#produk').select2({
            placeholder: "Cari produk...",
            allowClear: true
        });

        // Fungsi untuk menghitung kembalian secara otomatis
        $('#uang_bayar').on('input', function() {
            // Ambil nilai total harga dari input field
            var total_harga = parseFloat($('#total_harga').val()) || 0;
            // Ambil nilai uang bayar yang diketik oleh user
            var uang_bayar = parseFloat($(this).val()) || 0;
            
            // Hitung kembalian: Uang Bayar - Total Harga
            var kembalian = uang_bayar - total_harga;
            
            // Tampilkan hasil perhitungan di input kembalian
            $('#kembalian').val(kembalian.toFixed(0)); // toFixed(0) untuk menghilangkan desimal

            // Aktifkan atau nonaktifkan tombol simpan berdasarkan validitas pembayaran
            if(uang_bayar >= total_harga && total_harga > 0){
                $('#btn_simpan').prop('disabled', false); // Aktifkan tombol
            } else {
                $('#btn_simpan').prop('disabled', true); // Nonaktifkan tombol
            }
        });
    });
    </script>
</body>
</html>