
<?php

// 1. Memanggil class Barang terlebih dahulu
// agar objek Barang dikenali saat session dibuka.
require_once 'includes/Barang.php';

// 2. Memulai session
session_start();

// 3. Menyiapkan data barang jika session masih kosong
if (!isset($_SESSION['barang'])) {

    $_SESSION['barang'] = [];

    // Data barang contoh
    $_SESSION['barang'][] = new Barang(
        1,
        'Beras Premium 5kg',
        'Sembako',
        65000,
        75000,
        20
    );

    $_SESSION['barang'][] = new Barang(
        2,
        'Minyak Goreng 1L',
        'Sembako',
        16000,
        19000,
        35
    );

    $_SESSION['barang'][] = new Barang(
        3,
        'Indomie Goreng',
        'Makanan',
        2500,
        3500,
        100
    );

    $_SESSION['next_barang_id'] = 4;
}

// 4. Menentukan halaman yang akan dibuka
$page = $_GET['page'] ?? 'dashboard';

// 5. Daftar halaman yang tersedia
$halaman = [
    'dashboard' => 'dashboard.php',
    'barang'    => 'barang.php',
    'transaksi' => 'transaksi.php',
    'riwayat'   => 'riwayat.php'
];

// 6. Memeriksa apakah halaman tersedia
if (array_key_exists($page, $halaman)) {

    // Membuka halaman sesuai pilihan menu
    require_once 'pages/' . $halaman[$page];

} else {

    // Jika halaman tidak ditemukan
    http_response_code(404);
    echo "<h2>404 - Halaman Tidak Ditemukan</h2>";
    echo "<p>Halaman yang kamu cari tidak tersedia.</p>";
    echo '<a href="index.php">Kembali ke Dashboard</a>';

}

?>
