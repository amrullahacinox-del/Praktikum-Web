<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('staff-gudang');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Staff Gudang | Cahaya Ilmu</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/staff-gudang/dashboard.css">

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

                <a href="dashboard.php" class="menu-item active">
                    <img src="../assets/icons/layout-dashboard.svg" alt="">
                    <span>Dashboard</span>
                </a>

                <a href="data-barang.php" class="menu-item">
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
        <header class="dashboard-header">

            <div class="header-title">
                <h1>Dashboard Utama</h1>
                <p>Ringkasan operasional dan status persediaan barang</p>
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


        <!-- INFORMASI OPERASIONAL -->
        <section class="operational-banner">

            <div>
                <h3>Operasional Gudang &amp; Persediaan</h3>
                <p>
                    Perbarui jumlah fisik persediaan dan jalankan klasifikasi
                    Decision Tree secara berkala
                </p>
            </div>

            <a href="data-barang.php" class="banner-button">
                <img src="../assets/icons/pen.svg" alt="">
                Input / Kelola Barang
            </a>

        </section>


        <!-- RINGKASAN STOK -->
        <section class="stock-summary">

            <article class="summary-card safe-card">
                <div class="summary-information">
                    <span>Stok Aman</span>
                    <h2 id="safeCount">5</h2>
                    <p>Persediaan mencukupi</p>
                </div>

                <div class="summary-icon safe-icon">
                    <img src="../assets/icons/shield-check.svg" alt="">
                </div>
            </article>


            <!-- PERUBAHAN LOGO MENIPIS DI SINI -->
            <article class="summary-card warning-card">
                <div class="summary-information">
                    <span>Stok Menipis</span>
                    <h2 id="warningCount">3</h2>
                    <p>Perlu persiapan pesan</p>
                </div>

                <div class="summary-icon warning-icon">
                    <img src="../assets/icons/bulat-seru.svg" alt="Icon Stok Menipis">
                </div>
            </article>


            <article class="summary-card critical-card">
                <div class="summary-information">
                    <span>Stok Kritis</span>
                    <h2 id="criticalCount">4</h2>
                    <p>Butuh pengadaan segera</p>
                </div>

                <div class="summary-icon critical-icon">
                    <img src="../assets/icons/staff-gudang-triangle-exclamation-point.svg" alt="">
                </div>
            </article>

        </section>


        <!-- DAFTAR BARANG PRIORITAS -->
        <section class="priority-section">

            <div class="priority-heading">

                <div>
                    <h3>Daftar Barang Prioritas Gudang</h3>
                    <p>
                        Barang berstatus Kritis dan Menipis yang memerlukan
                        cek fisik dan pembaruan stok
                    </p>
                </div>

                <a href="data-barang.php" class="all-items-link">
                    Semua Barang <span>→</span>
                </a>

            </div>


            <!-- TABEL BARANG -->
            <div class="table-wrapper">

                <table class="priority-table">

                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimum</th>
                            <th>Status</th>
                            <th>Aksi Cepat</th>
                        </tr>
                    </thead>

                    <tbody id="priorityTable">
                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>


<!-- POPUP UPDATE STOK -->
<div class="modal-overlay" id="stockModal" aria-hidden="true">

    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">

        <div class="modal-heading">
            <h3 id="modalTitle">Update Jumlah Stok</h3>
            <p id="modalProductName">Barang yang dipilih</p>
        </div>

        <div class="modal-stock-information">

            <div class="modal-info-row">
                <span>Stok Saat Ini:</span>
                <strong id="currentStock">5 Pcs</strong>
            </div>

            <div class="modal-info-row">
                <span>Stok Minimum:</span>
                <strong id="minimumStock">30 Pcs</strong>
            </div>

            <div class="modal-info-row">
                <span>Status Sekarang:</span>
                <span id="currentStatus" class="status critical">Kritis</span>
            </div>

        </div>

        <form id="stockForm">

            <label for="newStock">Masukkan Jumlah Stok Baru Fisik (Pcs)</label>

            <input type="number" id="newStock" min="0" step="1" required>

            <p class="modal-note">
                * Sistem akan langsung menghitung ulang status Decision Tree setelah disimpan.
            </p>

            <div class="modal-actions">
                <button type="button" class="cancel-button" id="cancelModal">Batal</button>
                <button type="submit" class="save-button">Simpan Stok</button>
            </div>

        </form>

    </div>

</div>




<script src="../Javacrispy/Staf-gudang/dashboard.js" defer></script>

</body>
</html>