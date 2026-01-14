<?php
// ---------------------------------------------
// File: config/koneksi.php
// Fungsi: Menghubungkan aplikasi PHP ke database MySQL
// ---------------------------------------------

// Menyimpan nama server database (biasanya localhost)
$host = "localhost";

// Menyimpan username database (default XAMPP biasanya root)
$user = "root";

// Menyimpan password database (default XAMPP kosong)
$pass = "";

// Menyimpan nama database yang akan digunakan
$db   = "db_kasir";

// Membuat koneksi ke database menggunakan fungsi mysqli_connect()
// mysqli_connect(host, username, password, nama_database)
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil atau gagal
// Jika gagal, program akan dihentikan dan menampilkan pesan error
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
