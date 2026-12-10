
<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-icon">M</div>
        <div>
            <h5>MINIMART</h5>
            <small>Point of Sale</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard"
           class="menu-link <?= $page == 'dashboard' ? 'active' : '' ?>">
            <span>▦</span> Dashboard
        </a>

        <a href="index.php?page=barang"
           class="menu-link <?= $page == 'barang' ? 'active' : '' ?>">
            <span>▤</span> Data Barang
        </a>

        <a href="index.php?page=transaksi"
           class="menu-link <?= $page == 'transaksi' ? 'active' : '' ?>">
            <span>🛒</span> Transaksi Kasir
        </a>

        <a href="index.php?page=riwayat"
           class="menu-link <?= $page == 'riwayat' ? 'active' : '' ?>">
            <span>◷</span> Riwayat Transaksi
        </a>

    </nav>

    <div class="sidebar-bottom">
        <small>MINIMART POS v1.0</small>
        <p>Management System</p>
    </div>

</aside>

<div class="main-content">

    <header class="topbar">
        <button class="toggle-btn" id="toggleSidebar">☰</button>

        <div class="topbar-info">
            <span>Administrator</span>
            <div class="admin-avatar">A</div>
        </div>
    </header>

    <main class="content-area">
