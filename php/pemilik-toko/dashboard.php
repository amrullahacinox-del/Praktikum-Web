<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('pemilik-toko');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Toko | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/pemilik-toko/dashboard.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="pemilik-toko"></script>
</head>

<body>

<div class="owner-page">

    <!-- SIDEBAR -->
    <aside class="owner-sidebar">

        <!-- IDENTITAS TOKO -->
        <div class="sidebar-brand">
            <div class="brand-logo">
                <img src="../assets/images/logo-toko.png"
                     alt="Logo Cahaya Ilmu">
            </div>

            <div class="brand-text">
                <h1>Cahaya Ilmu</h1>
                <p>Toko Alat Tulis</p>
            </div>
        </div>

        <!-- PERAN AKTIF -->
        <div class="sidebar-role">
            <span>PERAN AKTIF</span>
            <span class="role-badge">Pemilik Toko</span>
        </div>

        <!-- MENU SIDEBAR -->
        <nav class="sidebar-navigation">

            <h2>MENU UTAMA</h2>

            <div class="sidebar-menu">

                <a href="dashboard.php" class="sidebar-link active">
                    <img src="../assets/icons/layout-dashboard.svg" alt="">
                    <span>Dashboard</span>
                </a>

                <a href="data-barang.php" class="sidebar-link">
                    <img src="../assets/icons/package.svg" alt="">
                    <span>Data Barang</span>
                </a>

                <a href="klasifikasi.php" class="sidebar-link">
                    <img src="../assets/icons/git-branch.svg" alt="">
                    <span>Klasifikasi Stok</span>
                </a>

                <a href="laporan.php" class="sidebar-link">
                    <img src="../assets/icons/file-spreadsheet.svg" alt="">
                    <span>Laporan Persediaan</span>
                </a>

                <a href="pengaturan.php" class="sidebar-link">
                    <img src="../assets/icons/settings.svg" alt="">
                    <span>Pengaturan</span>
                </a>

            </div>
        </nav>

        <!-- LOGOUT -->
        <div class="sidebar-footer">
            <a href="../auth/login.html" class="logout-link">
                <img src="../assets/icons/log-out.svg" alt="">
                <span>Keluar (Logout)</span>
            </a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="owner-main">

        <!-- HEADER -->
        <header class="dashboard-header">

            <div class="header-title">
                <h1>Dashboard Utama</h1>
                <p>Ringkasan operasional dan status persediaan barang</p>
            </div>

            <div class="owner-account">

                <img src="../assets/icons/shield-check.svg" alt="">

                <div>
                    <strong><?= e($_SESSION['fullname'] ?? 'Pemilik Toko') ?> (Pemilik Toko)</strong>
                    <small>@<?= e($_SESSION['username'] ?? '') ?></small>
                </div>

            </div>

        </header>


        <!-- EXECUTIVE SUMMARY -->
        <section class="executive-summary">

            <div class="summary-description">

                <span class="summary-label">EXECUTIVE SUMMARY</span>

                <h2>Persediaan Toko Alat Tulis</h2>

                <p>
                    Pantau ketersediaan barang dan daftar prioritas pengadaan
                    (Restock) untuk menjaga kelancaran penjualan.
                </p>

            </div>

            <div class="summary-actions">

                <a href="laporan.php" class="btn-report">
                    <img src="../assets/icons/printer.svg" alt="">
                    Cetak Laporan
                </a>

                <a href="data-barang.php" class="btn-catalog">
                    <img src="../assets/icons/file-spreadsheet.svg" alt="">
                    Katalog Lengkap
                </a>

            </div>

        </section>


        <!-- STATISTIK PERSEDIAAN -->
        <section class="inventory-statistics">

            <!-- TOTAL PERSEDIAAN -->
            <article class="stat-card">

                <div class="stat-information">
                    <span>Total Persediaan</span>
                    <h2>570</h2>
                    <small>12 jenis barang</small>
                </div>

                <div class="stat-icon stat-total">
                    <img src="../assets/icons/package.svg" alt="">
                </div>

            </article>


            <!-- STOK AMAN -->
            <article class="stat-card">

                <div class="stat-information">
                    <span>Stok Aman</span>
                    <h2>5</h2>
                    <small>Tidak perlu belanja</small>
                </div>

                <div class="stat-icon stat-safe">
                    <img src="../assets/icons/shield-check.svg" alt="">
                </div>

            </article>


            <!-- STOK MENIPIS -->
            <article class="stat-card">

                <div class="stat-information">
                    <span>Stok Menipis</span>
                    <h2>3</h2>
                    <small>Rencana order baru</small>
                </div>

                <div class="stat-icon stat-low">
                    <img src="../assets/icons/circle-exclamation-point.svg" alt="">
                </div>

            </article>


            <!-- STOK KRITIS -->
            <article class="stat-card">

                <div class="stat-information">
                    <span>Stok Kritis</span>
                    <h2>4</h2>
                    <small>Segera adakan stok</small>
                </div>

                <div class="stat-icon stat-critical">
                    <img src="../assets/icons/triangle-exclamation-point.svg" alt="">
                </div>

            </article>

        </section>


        <!-- DAFTAR PRIORITAS PENGADAAN -->
        <section class="priority-section">

            <div class="priority-header">

                <div>
                    <h2>Daftar Prioritas Pengadaan Barang</h2>

                    <p>
                        Diurutkan berdasarkan Rasio Stok
                        (Stok Saat Ini / Stok Minimum).
                        Nilai rasio terendah diprioritaskan untuk dipesan ke supplier.
                    </p>
                </div>

                <a href="data-barang.php" class="all-items-link">
                    Semua Barang
                    <span>→</span>
                </a>

            </div>


            <!-- TABEL BARANG -->
            <div class="priority-table-wrapper">

                <table class="priority-table">

                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Stok Min</th>
                            <th>Rasio</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                <div class="product-name">
                                    Tipe-Ex Kertas Kenko Correction Tape
                                </div>
                                <small class="product-code">BRG-011</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td class="stock-value">5 Pcs</td>
                            <td>30 Pcs</td>
                            <td>
                                <span class="ratio ratio-critical">0.17x</span>
                            </td>
                            <td>
                                <span class="status status-critical">Kritis</span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <div class="product-name">
                                    Spidol Whiteboard Snowman Hitam
                                </div>
                                <small class="product-code">BRG-008</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td class="stock-value">7 Pcs</td>
                            <td>30 Pcs</td>
                            <td>
                                <span class="ratio ratio-critical">0.23x</span>
                            </td>
                            <td>
                                <span class="status status-critical">Kritis</span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <div class="product-name">
                                    Pulpen Standard AE7 0.5mm Hitam
                                </div>
                                <small class="product-code">BRG-004</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td class="stock-value">12 Pcs</td>
                            <td>50 Pcs</td>
                            <td>
                                <span class="ratio ratio-critical">0.24x</span>
                            </td>
                            <td>
                                <span class="status status-critical">Kritis</span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <div class="product-name">
                                    Penggaris Besi 30cm Butterfly
                                </div>
                                <small class="product-code">BRG-006</small>
                            </td>

                            <td>Perlengkapan</td>
                            <td class="stock-value">6 Pcs</td>
                            <td>25 Pcs</td>
                            <td>
                                <span class="ratio ratio-critical">0.24x</span>
                            </td>
                            <td>
                                <span class="status status-critical">Kritis</span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <div class="product-name">
                                    Lakban Coklat Daimaru 2 Inch
                                </div>
                                <small class="product-code">BRG-009</small>
                            </td>

                            <td>Perekat</td>
                            <td class="stock-value">14 Roll</td>
                            <td>20 Roll</td>
                            <td>
                                <span class="ratio ratio-low">0.7x</span>
                            </td>
                            <td>
                                <span class="status status-low">Menipis</span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <div class="product-name">
                                    Kertas HVS A4 Sinar Dunia 75gr
                                </div>
                                <small class="product-code">BRG-003</small>
                            </td>

                            <td>Buku &amp; Kertas</td>
                            <td class="stock-value">34 Rim</td>
                            <td>40 Rim</td>
                            <td>
                                <span class="ratio ratio-low">0.85x</span>
                            </td>
                            <td>
                                <span class="status status-low">Menipis</span>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <div class="product-name">
                                    Penghapus Joyko Hitam
                                </div>
                                <small class="product-code">BRG-007</small>
                            </td>

                            <td>Perlengkapan</td>
                            <td class="stock-value">22 Pcs</td>
                            <td>25 Pcs</td>
                            <td>
                                <span class="ratio ratio-low">0.88x</span>
                            </td>
                            <td>
                                <span class="status status-low">Menipis</span>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>
<script src="../Javacrispy/Pemilik-toko/dashboard.js" defer></script>
</body>
</html>
