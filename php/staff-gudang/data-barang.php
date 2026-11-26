<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('staff-gudang');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Persediaan Barang | Cahaya Ilmu</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/staff-gudang/data-barang.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="staff-gudang"></script>
</head>
<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <img src="../assets/icons/store.svg" alt="Logo Toko">
            </div>
            <div class="brand-text">
                <h2>Cahaya Ilmu</h2>
                <p>Toko Alat Tulis</p>
            </div>
        </div>

        <div class="active-role">
            <span>PERAN AKTIF</span>
            <span class="role-badge">Staff Gudang</span>
        </div>

        <div class="sidebar-menu">
            <p class="menu-heading">MENU UTAMA</p>
            <nav class="menu-list">
                <a href="dashboard.php" class="menu-item">
                    <img src="../assets/icons/layout-dashboard.svg" alt="">
                    <span>Dashboard</span>
                </a>
                <a href="data-barang.php" class="menu-item active">
                    <img src="../assets/icons/package.svg" alt="">
                    <span>Data Barang</span>
                </a>
                <a href="klasifikasi.php" class="menu-item">
                    <img src="../assets/icons/git-branch.svg" alt="">
                    <span>Klasifikasi Stok</span>
                </a>
                <a href="laporan.php" class="menu-item">
                    <img src="../assets/icons/file-spreadsheet.svg" alt="">
                    <span>Laporan Persediaan</span>
                </a>
                <a href="pengaturan.php" class="menu-item">
                    <img src="../assets/icons/settings.svg" alt="">
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>

        <a href="../auth/login.html" class="logout-button">
            <img src="../assets/icons/log-out.svg" alt="">
            <span>Keluar (Logout)</span>
        </a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="top-header">
            <div class="page-heading">
                <h1>Data Persediaan Barang</h1>
                <p>Katalog stok, batas minimum, dan rekam penjualan</p>
            </div>
            <div class="user-profile">
                <div class="profile-icon">
                    <img src="../assets/icons/user-round-check.svg" alt="">
                </div>
                <div class="profile-information">
                    <strong><?= e($_SESSION['fullname'] ?? 'Staff Gudang') ?> (Staff Gudang)</strong>
                    <span>@<?= e($_SESSION['username'] ?? '') ?></span>
                </div>
            </div>
        </header>

        <!-- CATALOG SECTION -->
        <section class="catalog-section">
            <div class="catalog-header">
                <div>
                    <h2>Katalog Data Persediaan Barang</h2>
                    <p>Daftar seluruh item alat tulis beserta informasi stok fisik, batas minimum, dan status klasifikasi</p>
                </div>
                <button class="btn-add" id="openModal">
                    <span>+</span> Tambah Barang Baru
                </button>
            </div>

<div class="filter-card">
    <div class="search-box">
        <img src="../assets/icons/search.svg" alt="">
        <input type="text" id="searchInput" placeholder="Cari...">
    </div>
                <div class="status-filter">
                <span>Status:</span>
                <a href="#semua" class="filter-active">Semua</a>
            </div>

</div>

            <!-- TABLE -->
            <div class="table-container">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Min</th>
                            <th>Penjualan / Bln</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productTable">
                    </tbody>
                </table>
                <p class="empty-message" id="emptyMessage">Data barang tidak ditemukan.</p>
            </div>
        </section>
    </main>
</div>

<!-- MODAL TAMBAH BARANG -->
<div class="modal-overlay" id="addModal">
    <div class="modal-card">
        <div class="modal-heading">
            <h3 id="modalTitle">Tambah Barang Baru</h3>
            <p>Isi data stok dan spesifikasi barang untuk Toko Cahaya Ilmu</p>
        </div>
        <form id="addProductForm">
            <input type="hidden" id="productId" name="product_id">
            <div class="modal-stock-information">
                <div class="add-form-grid grid-two">
                    <div class="add-form-group">
                        <label for="kode">Kode Barang</label>
                        <input type="text" id="kode" name="kode" value="BRG-909" required>
                    </div>
                    <div class="add-form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" required>
                            <option value="Buku & Kertas">Buku & Kertas</option>
                            <option value="Alat Tulis" selected>Alat Tulis</option>
                            <option value="Perlengkapan">Perlengkapan</option>
                            <option value="Perekat">Perekat</option>
                        </select>
                    </div>
                </div>

                <div class="add-form-group">
                    <label for="nama">Nama Barang</label>
                    <input type="text" id="nama" name="nama" placeholder="Contoh: Pulpen Standard AE7 0.5mm Hitam" required>
                </div>

                <div class="add-form-grid grid-three">
                    <div class="add-form-group">
                        <label for="stok">Stok Saat Ini</label>
                        <input type="number" id="stok" name="stok" value="20" min="0" required>
                    </div>
                    <div class="add-form-group">
                        <label for="minimum">Stok Minimum</label>
                        <input type="number" id="minimum" name="minimum" value="25" min="1" required>
                    </div>
                    <div class="add-form-group">
                        <label for="satuan">Satuan</label>
                        <select id="satuan" name="satuan" required>
                            <option value="Pcs" selected>Pcs</option>
                            <option value="Rim">Rim</option>
                            <option value="Roll">Roll</option>
                            <option value="Dus">Dus</option>
                        </select>
                    </div>
                </div>

                <div class="add-form-grid grid-three">
                    <div class="add-form-group">
                        <label for="penjualan">Penjualan / Bulan</label>
                        <input type="number" id="penjualan" name="penjualan" value="30" min="0" required>
                    </div>
                    <div class="add-form-group">
                        <label for="harga-modal">Harga Modal (Rp)</label>
                        <input type="number" id="harga-modal" name="harga_modal" value="5000" min="0">
                    </div>
                    <div class="add-form-group">
                        <label for="harga-jual">Harga Jual (Rp)</label>
                        <input type="number" id="harga-jual" name="harga_jual" value="7000" min="0" required>
                    </div>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-button" id="cancelModal">Batal</button>
                <button type="submit" class="save-button">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

 <script src="../Javacrispy/Staf-gudang/data-barang.js" defer></script>
</body>
</html>