<?php
include '../../config/koneksi.php'; // Include file koneksi database

// Ambil parameter filter tanggal dari URL
$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';

// Buat nama file CSV berdasarkan rentang tanggal
$filename = "laporan_penjualan_" . ($tgl_mulai ? $tgl_mulai : 'awal') . "_sampai_" . ($tgl_selesai ? $tgl_selesai : 'sekarang') . ".csv";

// Set header agar browser langsung mendownload file CSV
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Buka pointer file untuk menulis ke output
$output = fopen('php://output', 'w');

// Tulis header kolom ke file CSV
fputcsv($output, ['No Nota', 'Tanggal', 'Total Harga', 'Bayar', 'Kembalian']);

// Query untuk mengambil data penjualan berdasarkan filter tanggal
$query = "SELECT * FROM penjualan";

if ($tgl_mulai && $tgl_selesai) {
    $query .= " WHERE tanggal BETWEEN '$tgl_mulai 00:00:00' AND '$tgl_selesai 23:59:59'";
} elseif ($tgl_mulai) {
    $query .= " WHERE tanggal >= '$tgl_mulai 00:00:00'";
} elseif ($tgl_selesai) {
    $query .= " WHERE tanggal <= '$tgl_selesai 23:59:59'";
}

$query .= " ORDER BY tanggal DESC";

$result = mysqli_query($koneksi, $query);

// Looping untuk menulis setiap baris data ke file CSV
while ($row = mysqli_fetch_assoc($result)) {

        // Ambil tanggal asli dari database
        $tanggal_db = $row['tanggal']; // Format: 2025-01-15 14:30:00

        // Konversi ke format yang ramah Excel: dd-mm-yyyy hh:mm:ss
        // strtotime() mengubah string tanggal menjadi timestamp Unix
        // date() memformat ulang timestamp tersebut
        if ($tanggal_db && $tanggal_db !== '0000-00-00 00:00:00') {
            $tanggal_excel = date('d-m-Y H:i:s', strtotime($tanggal_db));
        } else {
            $tanggal_excel = '';
        }
    

    // Siapkan data baris dalam bentuk array
    $data_row = [
        '#' . $row['id_penjualan'],
        $tanggal_excel,
        $row['total_harga'],
        $row['bayar'],
        $row['kembalian']
    ];
    // Tulis baris ke file CSV
    fputcsv($output, $data_row);
}

// Tutup pointer file
fclose($output);
exit(); // Hentikan eksekusi script setelah download
?>