<?php
session_start(); // Fungsi session_start() wajib dipanggil di awal file untuk mengaktifkan session
include '../../config/koneksi.php'; // Include file koneksi database

// Ambil parameter aksi dari URL (GET) atau form (POST)
$aksi = $_GET['aksi'] ?? $_POST['aksi'];

if ($aksi == 'tambah') {
    // Ambil data dari URL (karena form menggunakan method GET)
    $id_produk = $_GET['id_produk'];
    $qty = $_GET['qty'];

    // Query untuk mengambil data produk berdasarkan ID
    $query_produk = "SELECT * FROM produk WHERE id_produk = $id_produk";
    $result_produk = mysqli_query($koneksi, $query_produk);
    $produk = mysqli_fetch_assoc($result_produk);

    // Ambil harga jual dari data produk
    $harga_jual = $produk['harga_jual'];
    // Hitung subtotal: harga satuan x jumlah
    $subtotal = $harga_jual * $qty;

    // Buat array data item produk untuk dimasukkan ke keranjang
    $item_produk = [
        'id_produk' => $id_produk,
        'nama_produk' => $produk['nama_produk'],
        'harga_satuan' => $harga_jual,
        'qty' => $qty,
        'subtotal' => $subtotal
    ];

    // Masukkan data item ke dalam array session keranjang
    $_SESSION['keranjang'][] = $item_produk;

    // Redirect kembali ke halaman transaksi
    header("Location: index.php");
    exit();
}

if ($aksi == 'hapus_item') {
    // Ambil key (indeks array) dari item yang akan dihapus
    $key = $_GET['key'];

    // Hapus item dari array session keranjang berdasarkan key
    unset($_SESSION['keranjang'][$key]);

    // Re-index array agar tidak ada indeks yang hilang (ini penting untuk iterasi nanti)
    $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);

    // Redirect kembali ke halaman transaksi
    header("Location: index.php");
    exit();
}

if ($aksi == 'simpan_transaksi') {
    // AMBIL DATA DARI FORM (method POST)
    // Gunakan null coalescing operator (??) untuk hindari "Undefined array key"
    $uang_bayar = $_POST['uang_bayar'] ?? 0;

    // Hitung total harga dari keranjang
    $total_harga = 0;
    foreach ($_SESSION['keranjang'] as $item) {
        $total_harga += $item['subtotal'];
    }

    // Validasi: uang bayar harus mencukupi
    if ($uang_bayar < $total_harga) {
        echo "<script>alert('Uang bayar tidak mencukupi!'); window.location='index.php';</script>";
        exit();
    }

    // Hitung kembalian
    $kembalian = $uang_bayar - $total_harga;

    // SIMPAN KE TABEL PENJUALAN
    // Kolom di database: total_harga, bayar, kembalian
    $query_penjualan = "INSERT INTO penjualan (total_harga, bayar, kembalian) 
                        VALUES ($total_harga, $uang_bayar, $kembalian)";
    $result_penjualan = mysqli_query($koneksi, $query_penjualan);

    if (!$result_penjualan) {
        echo "Gagal menyimpan transaksi: " . mysqli_error($koneksi);
        exit();
    }

    // Ambil ID penjualan yang baru saja dibuat
    $id_penjualan = mysqli_insert_id($koneksi);

    // LOOPING ISI KERANJANG UNTUK SIMPAN DETAIL PENJUALAN
    // Penjelasan: foreach digunakan untuk mengulangi setiap item dalam array $_SESSION['keranjang']
    // Setiap iterasi, variabel $item berisi data satu produk (array asosiatif)
    foreach ($_SESSION['keranjang'] as $item) {
        $id_produk = $item['id_produk'];
        $qty = $item['qty'];
        $subtotal = $item['subtotal'];

        // Simpan ke tabel detail_penjualan
        $query_detail = "INSERT INTO detail_penjualan (id_penjualan, id_produk, qty, subtotal) 
                         VALUES ($id_penjualan, $id_produk, $qty, $subtotal)";
        $result_detail = mysqli_query($koneksi, $query_detail);

        if (!$result_detail) {
            echo "Gagal menyimpan detail penjualan: " . mysqli_error($koneksi);
            exit();
        }

        // Kurangi stok produk di tabel produk
        $query_update_stok = "UPDATE produk SET stok = stok - $qty WHERE id_produk = $id_produk";
        mysqli_query($koneksi, $query_update_stok); // Bisa ditambahkan pengecekan error jika diperlukan
    }

    // KOSONGKAN SESSION KERANJANG SETELAH TRANSAKSI BERHASIL
    $_SESSION['keranjang'] = array();

    // REDIRECT KE HALAMAN LAPORAN
    header("Location: ../laporan/index.php");
    exit();
}
?>