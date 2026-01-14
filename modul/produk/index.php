<?php
// ---------------------------------------------
// Memanggil file koneksi database
// ../../ artinya naik 2 folder (dari modul/produk ke config)
// ---------------------------------------------
include '../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>

    <!-- Memanggil Bootstrap 5 melalui CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../asset/style.css">
</head>
<body>

    <?php include '../../component/navbar.php' ?>


<div class="container mt-5">
    <!-- Judul halaman -->
    <h3 class="mb-4">Data Produk</h3>

    <!-- Tombol Tambah Produk -->
    <!-- data-bs-toggle="modal" berfungsi membuka modal -->
    <!-- data-bs-target menunjuk ke id modal -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        Tambah Produk
    </button>

    <!-- Tabel Data Produk -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // ---------------------------------------------
        // Query untuk mengambil semua data dari tabel produk
        // mysqli_query digunakan untuk menjalankan perintah SQL
        // ---------------------------------------------
        $query = mysqli_query($koneksi, "SELECT * FROM produk");

        // Variabel nomor urut
        $no = 1;

        // mysqli_fetch_assoc digunakan untuk mengambil data
        // dalam bentuk array asosiatif
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['nama_produk']; ?></td>
                <td><?= number_format($data['harga_beli'],0,',','.'); ?></td>
                <td><?= number_format($data['harga_jual'],0,',','.'); ?></td>
                <td><?= $data['stok']; ?></td>
                <td>
                    <!-- Tombol Edit -->
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $data['id_produk']; ?>">
                        Edit
                    </button>

                    <!-- Tombol Hapus -->
                    <!-- Mengirim id lewat parameter GET -->
                    <a href="proses.php?hapus=<?= $data['id_produk']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                        Hapus
                    </a>
                </td>
            </tr>

            <!-- ================= MODAL EDIT ================= -->
            <div class="modal fade" id="modalEdit<?= $data['id_produk']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <!-- Form Edit Produk -->
                        <form method="POST" action="proses.php">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Produk</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <!-- Input hidden untuk mengirim ID produk -->
                                <input type="hidden" name="id_produk" value="<?= $data['id_produk']; ?>">

                                <div class="mb-3">
                                    <label>Nama Produk</label>
                                    <input type="text" name="nama_produk" class="form-control" value="<?= $data['nama_produk']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Harga Beli</label>
                                    <input type="number" name="harga_beli" class="form-control" value="<?= $data['harga_beli']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Harga Jual</label>
                                    <input type="number" name="harga_jual" class="form-control" value="<?= $data['harga_jual']; ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <!-- name="update" digunakan sebagai penanda aksi update -->
                                <button type="submit" name="update" class="btn btn-warning">Update</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        <?php } ?>
        </tbody>
    </table>

    <!-- Footer kecil (opsional) -->
    <div class="text-center mt-5 text-muted">
        <small>&copy; 2026 Aplikasi Kasir - Habsyi</small>
    </div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Form Tambah Produk -->
            <form method="POST" action="proses.php">

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <!-- name="tambah" sebagai penanda aksi insert -->
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
