
<?php
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="page-heading">
    <div>
        <h3>Dashboard</h3>
        <p>Selamat datang di MINIMART POS.</p>
    </div>

    <div class="date-box">
        <?= date('d-m-Y') ?>
    </div>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">Rp</div>
            <p>Total Penjualan</p>
            <h4>Rp 2.500.000</h4>
            <small>Contoh data penjualan</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue">▤</div>
            <p>Total Produk</p>
            <h4>125</h4>
            <small>Contoh jumlah produk</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange">🛒</div>
            <p>Total Transaksi</p>
            <h4>48</h4>
            <small>Contoh jumlah transaksi</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple">▣</div>
            <p>Stok Barang</p>
            <h4>350</h4>
            <small>Contoh total stok</small>
        </div>
    </div>

</div>

<div class="content-card">

    <div class="card-heading">
        <div>
            <h5>Transaksi Terbaru</h5>
            <p>Ringkasan transaksi minimarket</p>
        </div>

        <a href="index.php?page=riwayat" class="btn btn-success btn-sm">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>TRX001</td>
                    <td>10-12-2026</td>
                    <td>Rp 75.000</td>
                    <td><span class="status-success">Selesai</span></td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>TRX002</td>
                    <td>10-12-2026</td>
                    <td>Rp 120.000</td>
                    <td><span class="status-success">Selesai</span></td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>TRX003</td>
                    <td>10-12-2026</td>
                    <td>Rp 45.000</td>
                    <td><span class="status-success">Selesai</span></td>
                </tr>
            </tbody>

        </table>

    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
