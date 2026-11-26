<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Utama | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="admin"></script>
</head>

<body>

<main class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="sidebar-brand">

            <div class="brand-logo">
                <img
                    src="../assets/images/logo-toko.png"
                    alt="Logo Cahaya Ilmu"
                >
            </div>

            <div>
                <h1>Cahaya Ilmu</h1>
                <p>Toko Alat Tulis</p>
            </div>

        </div>

        <div class="sidebar-role">
            <span>PERAN AKTIF</span>
            <span class="role-badge">Administrator</span>
        </div>

        <nav class="sidebar-navigation">

            <h2>MENU UTAMA</h2>

            <div class="sidebar-menu">

                <a href="dashboard.php"
                   class="sidebar-link active"
                   aria-current="page">

                    <img
                        class="menu-icon"
                        src="../assets/icons/layout-dashboard.svg"
                        alt=""
                    >

                    <span>Dashboard</span>
                </a>

                <a href="data-barang.php" class="sidebar-link">

                    <img
                        class="menu-icon"
                        src="../assets/icons/package.svg"
                        alt=""
                    >

                    <span>Data Barang</span>
                </a>

                <a href="klasifikasi.php" class="sidebar-link">

                    <img
                        class="menu-icon"
                        src="../assets/icons/git-branch.svg"
                        alt=""
                    >

                    <span>Klasifikasi Stok</span>
                </a>

                <a href="laporan.php" class="sidebar-link">

                    <img
                        class="menu-icon"
                        src="../assets/icons/file-spreadsheet.svg"
                        alt=""
                    >

                    <span>Laporan Persediaan</span>
                </a>

                <a href="manajemen-pengguna.php" class="sidebar-link">

                    <img
                        class="menu-icon"
                        src="../assets/icons/users-round.svg"
                        alt=""
                    >

                    <span>Manajemen Pengguna</span>

                    <span class="menu-notification" hidden></span>
                </a>

                <a href="pengaturan.php" class="sidebar-link">

                    <img
                        class="menu-icon"
                        src="../assets/icons/settings.svg"
                        alt=""
                    >

                    <span>Pengaturan</span>
                </a>

            </div>

        </nav>

        <div class="sidebar-footer">

            <a href="../auth/login.html" class="logout-link">

                <img
                    class="logout-icon"
                    src="../assets/icons/log-out.svg"
                    alt=""
                >

                <span>Keluar (Logout)</span>

            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <section class="dashboard-content">

        <!-- HEADER -->
        <header class="dashboard-header">

            <div class="page-heading">

                <h2>Dashboard Utama</h2>

                <p>
                    Ringkasan operasional dan status persediaan barang
                </p>

            </div>

            <div class="header-actions">

                <button
                    type="button"
                    class="notification-button"
                    aria-label="Notifikasi"
                >

                    <img
                        src="../assets/icons/bell.svg"
                        alt=""
                    >

                    <span class="notification-dot"></span>

                </button>

                <div class="admin-profile">

                    <img
                        src="../assets/icons/shield-check.svg"
                        alt=""
                    >

                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Administrator Toko') ?></strong>
                        <small>@<?= e($_SESSION['username'] ?? 'admin') ?></small>
                    </div>

                </div>

            </div>

        </header>


        <!-- STATISTIK DASHBOARD -->
        <section class="dashboard-statistics">

            <!-- TOTAL PENGGUNA -->
            <article class="dashboard-stat-card">

                <div>
                    <p>Total Pengguna</p>
                    <h3>5</h3>
                    <small>2 akun pending</small>
                </div>

                <div class="stat-icon users-icon">

                    <img
                        src="../assets/icons/users-round - Copy.svg"
                        alt=""
                    >

                </div>

            </article>


            <!-- TOTAL BARANG -->
            <article class="dashboard-stat-card">

                <div>
                    <p>Total Barang</p>
                    <h3>11</h3>
                    <small>Item terdaftar</small>
                </div>

                <div class="stat-icon products-icon">

                    <img
                        src="../assets/icons/package copy.svg"
                        alt=""
                    >

                </div>

            </article>


            <!-- STOK AMAN -->
            <article class="dashboard-stat-card">

                <div>
                    <p>Stok Aman</p>
                    <h3>4</h3>
                    <small>Persediaan mencukupi</small>
                </div>

                <div class="stat-icon safe-icon">

                    <img
                        src="../assets/icons/shield-check.svg"
                        alt=""
                    >

                </div>

            </article>


            <!-- STOK KRITIS -->
            <article class="dashboard-stat-card">

                <div>
                    <p>Stok Kritis</p>
                    <h3 class="critical-number">4</h3>
                    <small>Perlu tindakan segera</small>
                </div>

                <div class="stat-icon critical-icon">

                    <img
                        src="../assets/icons/triangle-exclamation-point.svg"
                        alt=""
                    >

                </div>

            </article>

        </section>


        <!-- STOK DAN AKTIVITAS -->
        <section class="dashboard-lower">

            <!-- TABEL STOK -->
            <article class="stock-card">

                <div class="card-heading">

                    <div>
                        <h3>Stok Perlu Diperhatikan</h3>

                        <p>
                            Barang dengan tingkat persediaan
                            Kritis (4) dan Menipis (3)
                        </p>
                    </div>

                    <a href="data-barang.php">
                        Lihat Semua
                    </a>

                </div>


                <div class="table-responsive">

                    <table class="dashboard-table">

                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Stok Saat Ini</th>
                                <th>Stok Minimum</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>BRG-011</td>
                                <td>
                                    <strong>Tipe-Ex Kertas Kenko Correction Tape</strong>
                                    <small>Alat Tulis</small>
                                </td>
                                <td>5 Pcs</td>
                                <td>30 Pcs</td>
                                <td>
                                    <span class="stock-badge critical">
                                        Kritis
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>BRG-008</td>
                                <td>
                                    <strong>Spidol Whiteboard Snowman Hitam</strong>
                                    <small>Alat Tulis</small>
                                </td>
                                <td>7 Pcs</td>
                                <td>30 Pcs</td>
                                <td>
                                    <span class="stock-badge critical">
                                        Kritis
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>BRG-004</td>
                                <td>
                                    <strong>Pulpen Standard AE7 0.5mm Hitam</strong>
                                    <small>Alat Tulis</small>
                                </td>
                                <td>12 Pcs</td>
                                <td>50 Pcs</td>
                                <td>
                                    <span class="stock-badge critical">
                                        Kritis
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>BRG-006</td>
                                <td>
                                    <strong>Penggaris Besi 30cm Butterfly</strong>
                                    <small>Perlengkapan</small>
                                </td>
                                <td>6 Pcs</td>
                                <td>25 Pcs</td>
                                <td>
                                    <span class="stock-badge critical">
                                        Kritis
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>BRG-009</td>
                                <td>
                                    <strong>Lakban Coklat Daimaru 2 Inch</strong>
                                    <small>Perekat</small>
                                </td>
                                <td>14 Roll</td>
                                <td>20 Roll</td>
                                <td>
                                    <span class="stock-badge low">
                                        Menipis
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>BRG-003</td>
                                <td>
                                    <strong>Kertas HVS A4 Sinar Dunia 75gr</strong>
                                    <small>Buku &amp; Kertas</small>
                                </td>
                                <td>34 Rim</td>
                                <td>40 Rim</td>
                                <td>
                                    <span class="stock-badge low">
                                        Menipis
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>BRG-007</td>
                                <td>
                                    <strong>Penghapus Joyko Hitam</strong>
                                    <small>Perlengkapan</small>
                                </td>
                                <td>22 Pcs</td>
                                <td>35 Pcs</td>
                                <td>
                                    <span class="stock-badge low">
                                        Menipis
                                    </span>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </article>


            <!-- AKTIVITAS TERBARU -->
                <aside class="activity-card">

                    <!-- HEADER -->
                    <div class="activity-heading">
                        <h3>Aktivitas Terbaru</h3>
                        <p>Catatan audit kegiatan sistem</p>
                    </div>

                    <!-- 1. LOGIN PENGGUNA -->
                    <div class="activity-item">

                        <div class="activity-title">
                            <strong>Login Pengguna</strong>

                            <span class="activity-time">
                                <img src="../assets/icons/clock copy.svg" alt="">
                                <span>11.21 AM</span>
                            </span>
                        </div>

                        <p>Admin berhasil masuk</p>
                        <small>Oleh: Admin</small>

                    </div>

                    <!-- 2. PENDAFTARAN AKUN -->
                    <div class="activity-item">

                        <div class="activity-title">
                            <strong>Pendaftaran Akun</strong>

                            <span class="activity-time">
                                <img src="../assets/icons/clock copy.svg" alt="">
                                <span>11.21 AM</span>
                            </span>
                        </div>

                        <p>Lisa mengajukan akun staff gudang</p>
                        <small>Oleh: Lisa</small>

                    </div>

                    <!-- 3. LOGOUT -->
                    <div class="activity-item">

                        <div class="activity-title">
                            <strong>Logout</strong>

                            <span class="activity-time">
                                <img src="../assets/icons/clock copy.svg" alt="">
                                <span>09.36 AM</span>
                            </span>
                        </div>

                        <p>Admin keluar dari sistem</p>
                        <small>Oleh: Admin</small>

                    </div>

                    <!-- 4. LOGIN PENGGUNA -->
                    <div class="activity-item">

                        <div class="activity-title">
                            <strong>Login Pengguna</strong>

                            <span class="activity-time">
                                <img src="../assets/icons/clock copy.svg" alt="">
                                <span>09.32 AM</span>
                            </span>
                        </div>

                        <p>Admin berhasil masuk</p>
                        <small>Oleh: Admin</small>

                    </div>

                    <!-- 5. PEMBARUAN STOK -->
                    <div class="activity-item">

                        <div class="activity-title">
                            <strong>Pembaruan Stok</strong>

                            <span class="activity-time">
                                <img src="../assets/icons/clock copy.svg" alt="">
                                <span>10.10 AM</span>
                            </span>
                        </div>

                        <p>Pembaruan stok buku tulis kiky 38 lembar</p>
                        <small>Oleh: Budi Santoso</small>

                    </div>

            </aside>

        </section>

    </section>

</main>
<script src="../Javacrispy/AdminJS/dashboard-db.js" defer></script>

<script src="../Javacrispy/AdminJS/admin-common.js" defer></script>
</body>
</html>