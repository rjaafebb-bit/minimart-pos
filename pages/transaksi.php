
<?php

// Fungsi untuk format rupiah
function formatRupiahTransaksi($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi menghitung subtotal barang
function hitungSubtotalTransaksi($harga, $jumlah) {
    return $harga * $jumlah;
}

// Mengambil data barang dari session
$daftarBarang = $_SESSION['barang'] ?? [];

// Menyiapkan pesan
$pesan = '';
$jenisPesan = 'danger';

// Memproses transaksi ketika tombol ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $barangDipilih = [];
    $totalBelanja = 0;
    $valid = true;

    // Memeriksa barang yang dipilih
    foreach ($_POST['jumlah'] ?? [] as $id => $jumlah) {

        $id = (int) $id;
        $jumlah = filter_var($jumlah, FILTER_VALIDATE_INT);

        // Barang dengan jumlah 0 tidak ikut dibeli
        if ($jumlah === 0) {
            continue;
        }

        if ($jumlah === false || $jumlah < 0) {
            $valid = false;
            $pesan = 'Jumlah pembelian tidak valid.';
            break;
        }

        // Mencari barang berdasarkan ID
        $barangDitemukan = null;

        foreach ($daftarBarang as $barang) {
            if ($barang->getId() === $id) {
                $barangDitemukan = $barang;
                break;
            }
        }

        if (!$barangDitemukan) {
            $valid = false;
            $pesan = 'Barang tidak ditemukan.';
            break;
        }

        // Memeriksa stok
        if ($jumlah > $barangDitemukan->getStok()) {
            $valid = false;
            $pesan = 'Stok ' . $barangDitemukan->getNama() . ' tidak mencukupi.';
            break;
        }

        // Menghitung subtotal
        $harga = $barangDitemukan->getHargaJual();
        $subtotal = hitungSubtotalTransaksi($harga, $jumlah);

        $barangDipilih[] = [
            'objek' => $barangDitemukan,
            'id' => $id,
            'nama' => $barangDitemukan->getNama(),
            'harga' => $harga,
            'jumlah' => $jumlah,
            'subtotal' => $subtotal
        ];

        $totalBelanja += $subtotal;
    }

    // Memastikan ada barang yang dibeli
    if ($valid && empty($barangDipilih)) {
        $valid = false;
        $pesan = 'Pilih minimal satu barang untuk transaksi.';
    }

    // Memeriksa pembayaran
    $uangBayar = filter_var(
        $_POST['uang_bayar'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($valid && ($uangBayar === false || $uangBayar < 0)) {
        $valid = false;
        $pesan = 'Masukkan jumlah pembayaran yang valid.';
    }

    if ($valid && $uangBayar < $totalBelanja) {
        $valid = false;
        $pesan = 'Uang pembayaran masih kurang.';
    }

    // Jika semua validasi berhasil
    if ($valid) {

        $kembalian = $uangBayar - $totalBelanja;

        // Menyimpan detail transaksi
        $detailTransaksi = [];

        foreach ($barangDipilih as $item) {

            $barang = $item['objek'];

            // Mengurangi stok barang
            $stokBaru = $barang->getStok() - $item['jumlah'];

            $barang->updateBarang(
                $barang->getNama(),
                $barang->getKategori(),
                $barang->getHargaBeli(),
                $barang->getHargaJual(),
                $stokBaru
            );

            // Menyimpan detail barang untuk riwayat
            $detailTransaksi[] = [
                'nama' => $item['nama'],
                'harga' => $item['harga'],
                'jumlah' => $item['jumlah'],
                'subtotal' => $item['subtotal']
            ];
        }

        // Menyimpan transaksi ke session
        if (!isset($_SESSION['riwayat_transaksi'])) {
            $_SESSION['riwayat_transaksi'] = [];
        }

        $_SESSION['riwayat_transaksi'][] = [
            'id' => count($_SESSION['riwayat_transaksi']) + 1,
            'tanggal' => date('d-m-Y H:i:s'),
            'items' => $detailTransaksi,
            'total' => $totalBelanja,
            'bayar' => $uangBayar,
            'kembalian' => $kembalian
        ];

        // Pesan berhasil
        $_SESSION['flash_transaksi'] =
            'Transaksi berhasil! Kembalian: ' .
            formatRupiahTransaksi($kembalian);

        // Mencegah transaksi terkirim ulang saat halaman di-refresh
        header('Location: index.php?page=transaksi');
        exit;
    }
}

// Mengambil pesan transaksi
if (isset($_SESSION['flash_transaksi'])) {
    $pesan = $_SESSION['flash_transaksi'];
    $jenisPesan = 'success';
    unset($_SESSION['flash_transaksi']);
}

// Memanggil tampilan
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Transaksi Kasir</h2>
            <p class="text-muted">Lakukan transaksi pembelian barang.</p>
        </div>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-<?= $jenisPesan ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=transaksi">

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Daftar Barang</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="150">Jumlah Beli</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($daftarBarang)): ?>

                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada barang. Silakan tambahkan barang terlebih dahulu.
                                    </td>
                                </tr>

                            <?php else: ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarBarang as $barang): ?>

                                    <tr>
                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= htmlspecialchars($barang->getNama()) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang->getKategori()) ?>
                                        </td>

                                        <td>
                                            <?= formatRupiahTransaksi($barang->getHargaJual()) ?>
                                        </td>

                                        <td>
                                            <?= $barang->getStok() ?>
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                class="form-control"
                                                name="jumlah[<?= $barang->getId() ?>]"
                                                min="0"
                                                max="<?= $barang->getStok() ?>"
                                                value="0"
                                                <?= $barang->getStok() <= 0 ? 'disabled' : '' ?>
                                            >
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

                <small class="text-muted">
                    Masukkan jumlah barang yang dibeli. Isi 0 jika tidak ingin membeli barang tersebut.
                </small>

            </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Pembayaran</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Uang Pembayaran (Rp)
                    </label>

                    <input
                        type="number"
                        name="uang_bayar"
                        class="form-control"
                        min="0"
                        placeholder="Masukkan uang pembayaran"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-success">
                    Proses Transaksi
                </button>

                <a href="index.php?page=barang" class="btn btn-secondary">
                    Kelola Barang
                </a>

            </div>
        </div>

    </form>

</div>

<?php require_once 'includes/footer.php'; ?>
