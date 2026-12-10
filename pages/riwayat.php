
<?php

// Fungsi format rupiah
function formatRupiahRiwayat($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Mengambil data riwayat transaksi
$riwayat = $_SESSION['riwayat_transaksi'] ?? [];

// Memanggil tampilan
require_once 'includes/header.php';
require_once 'includes/sidebar.php';

?>

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold">Riwayat Transaksi</h2>
        <p class="text-muted">
            Daftar transaksi pembelian yang telah dilakukan.
        </p>
    </div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Data Transaksi</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total Belanja</th>
                            <th>Uang Bayar</th>
                            <th>Kembalian</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($riwayat)): ?>

                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    Belum ada transaksi.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $transaksi): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        TRX-<?= str_pad($transaksi['id'], 4, '0', STR_PAD_LEFT) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($transaksi['tanggal']) ?>
                                    </td>

                                    <td>
                                        <?= formatRupiahRiwayat($transaksi['total']) ?>
                                    </td>

                                    <td>
                                        <?= formatRupiahRiwayat($transaksi['bayar']) ?>
                                    </td>

                                    <td class="text-success fw-bold">
                                        <?= formatRupiahRiwayat($transaksi['kembalian']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="6" class="bg-light">
                                        <strong>Detail Barang:</strong>

                                        <ul class="mb-0 mt-2">
                                            <?php foreach ($transaksi['items'] as $item): ?>
                                                <li>
                                                    <?= htmlspecialchars($item['nama']) ?>
                                                    — <?= $item['jumlah'] ?> ×
                                                    <?= formatRupiahRiwayat($item['harga']) ?>
                                                    = <?= formatRupiahRiwayat($item['subtotal']) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                <span class="badge bg-success">
                    Total Transaksi: <?= count($riwayat) ?>
                </span>
            </div>

        </div>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
