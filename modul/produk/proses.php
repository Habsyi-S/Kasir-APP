<?php
// Include file koneksi database dari folder config
include '../../config/koneksi.php';

// Cek apakah tombol 'tambah' diklik (melalui metode POST)
if (isset($_POST['tambah'])) {
    // Ambil data dari form input
    $nama_produk = $_POST['nama_produk'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    // Query INSERT untuk menambahkan data produk baru ke tabel 'produk'
    $query_insert = "INSERT INTO produk (nama_produk, harga_beli, harga_jual, stok) VALUES ('$nama_produk', '$harga_beli', '$harga_jual', '$stok')";
    // Eksekusi query insert
    $result_insert = mysqli_query($koneksi, $query_insert);

    // Cek apakah query insert berhasil
    if ($result_insert) {
        // Redirect ke halaman index.php jika berhasil
        header("Location: index.php");
        exit(); // Hentikan eksekusi script setelah redirect
    } else {
        // Tampilkan pesan error jika gagal
        echo "Gagal menambahkan produk: " . mysqli_error($koneksi);
    }
}

// Cek apakah tombol 'update' diklik (melalui metode POST)
if (isset($_POST['update'])) {
    // Ambil data dari form input termasuk ID produk
    $id_produk = $_POST['id_produk'];
    $nama_produk = $_POST['nama_produk'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    // Query UPDATE untuk mengubah data produk berdasarkan ID produk
    $query_update = "UPDATE produk SET nama_produk='$nama_produk', harga_beli='$harga_beli', harga_jual='$harga_jual', stok='$stok' WHERE id_produk=$id_produk";
    // Eksekusi query update
    $result_update = mysqli_query($koneksi, $query_update);

    // Cek apakah query update berhasil
    if ($result_update) {
        // Redirect ke halaman index.php jika berhasil
        header("Location: index.php");
        exit(); // Hentikan eksekusi script setelah redirect
    } else {
        // Tampilkan pesan error jika gagal
        echo "Gagal mengupdate produk: " . mysqli_error($koneksi);
    }
}

// Cek apakah parameter 'hapus' ada di URL (melalui metode GET)
if (isset($_GET['hapus'])) {
    // Ambil ID produk dari URL
    $id_produk = $_GET['hapus'];

    // Query DELETE untuk menghapus data produk berdasarkan ID produk
    $query_delete = "DELETE FROM produk WHERE id_produk=$id_produk";
    // Eksekusi query delete
    $result_delete = mysqli_query($koneksi, $query_delete);

    // Cek apakah query delete berhasil
    if ($result_delete) {
        // Redirect ke halaman index.php jika berhasil
        header("Location: index.php");
        exit(); // Hentikan eksekusi script setelah redirect
    } else {
        // Tampilkan pesan error jika gagal
        echo "Gagal menghapus produk: " . mysqli_error($koneksi);
    }
}
?>