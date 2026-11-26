<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('pemilik-toko');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/pemilik-toko/data-barang.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="pemilik-toko"></script>
</head>

<body>

<div class="inventory-page">

    <!-- SIDEBAR PEMILIK TOKO -->
    <aside class="inventory-sidebar">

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

        <div class="sidebar-role">
            <span>PERAN AKTIF</span>
            <span class="role-badge">Pemilik Toko</span>
        </div>

        <nav class="sidebar-navigation">
            <h2>MENU UTAMA</h2>

            <div class="sidebar-menu">

                <a href="dashboard.php" class="sidebar-link">
                    <img src="../assets/icons/layout-dashboard.svg" alt="">
                    <span>Dashboard</span>
                </a>

                <a href="data-barang.php" class="sidebar-link active">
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

        <div class="sidebar-footer">
            <a href="../auth/login.html" class="logout-link">
                <img src="../assets/icons/log-out.svg" alt="">
                <span>Keluar (Logout)</span>
            </a>
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="inventory-content">

        <!-- HEADER -->
        <header class="page-header">

            <div>
                <h1>Data Persediaan Barang</h1>
                <p>Katalog stok, batas minimum, dan rekam penjualan</p>
            </div>

            <div class="header-user">

                <div class="user-avatar">
                    <img src="../assets/icons/shield-check.svg" alt="">
                </div>

                <div>
                    <strong><?= e($_SESSION['fullname'] ?? 'Pemilik Toko') ?> (Pemilik Toko)</strong>
                    <small>@<?= e($_SESSION['username'] ?? '') ?></small>
                </div>

            </div>

        </header>


        <!-- JUDUL KATALOG -->
        <section class="catalog-intro">

            <h2>Katalog Data Persediaan Barang</h2>

            <p>
                Daftar seluruh item alat tulis beserta informasi stok fisik,
                batas minimum, dan status klasifikasi
            </p>

        </section>


        <!-- PENCARIAN DAN STATUS -->
        <section class="catalog-toolbar">

            <div class="search-box">
                <span class="search-icon"></span>
                <input type="search"
                       placeholder="Barang, kode"
                       aria-label="Cari barang atau kode">
            </div>

            <div class="status-filter">
                <span>Status:</span>
                <a href="#semua" class="filter-active">Semua</a>
            </div>

        </section>


        <!-- TABEL DATA BARANG -->
        <section class="catalog-table-card">

            <div class="table-responsive">

                <table class="inventory-table">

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

                    <tbody>

                        <tr>
                            <td>BRG-001</td>
                            <td>
                                <strong>Buku Tulis Kiky 38 Lembar</strong>
                                <small>Rp 4.500</small>
                            </td>
                            <td>Buku &amp; Kertas</td>
                            <td><strong>140 Pcs</strong></td>
                            <td>50 Pcs</td>
                            <td>80 Pcs</td>
                            <td><span class="status-badge aman">Aman</span></td>
                            <td><a href="#detail-001" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-002</td>
                            <td>
                                <strong>Buku Tulis Sinar Dunia 58 Lembar</strong>
                                <small>Rp 6.000</small>
                            </td>
                            <td>Buku &amp; Kertas</td>
                            <td><strong>110 Pcs</strong></td>
                            <td>45 Pcs</td>
                            <td>65 Pcs</td>
                            <td><span class="status-badge aman">Aman</span></td>
                            <td><a href="#detail-002" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-003</td>
                            <td>
                                <strong>Kertas HVS A4 Sinar Dunia 75gr</strong>
                                <small>Rp 48.000</small>
                            </td>
                            <td>Buku &amp; Kertas</td>
                            <td><strong>34 Rim</strong></td>
                            <td>40 Rim</td>
                            <td>60 Rim</td>
                            <td><span class="status-badge menipis">Menipis</span></td>
                            <td><a href="#detail-003" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-004</td>
                            <td>
                                <strong>Pulpen Standard AE7 0.5mm Hitam</strong>
                                <small>Rp 2.500</small>
                            </td>
                            <td>Alat Tulis</td>
                            <td><strong>12 Pcs</strong></td>
                            <td>50 Pcs</td>
                            <td>90 Pcs</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                            <td><a href="#detail-004" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-005</td>
                            <td>
                                <strong>Pensil 2B Faber-Castell</strong>
                                <small>Rp 5.000</small>
                            </td>
                            <td>Alat Tulis</td>
                            <td><strong>85 Pcs</strong></td>
                            <td>40 Pcs</td>
                            <td>50 Pcs</td>
                            <td><span class="status-badge aman">Aman</span></td>
                            <td><a href="#detail-005" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-006</td>
                            <td>
                                <strong>Penggaris Besi 30cm Butterfly</strong>
                                <small>Rp 9.000</small>
                            </td>
                            <td>Perlengkapan</td>
                            <td><strong>6 Pcs</strong></td>
                            <td>25 Pcs</td>
                            <td>30 Pcs</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                            <td><a href="#detail-006" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-007</td>
                            <td>
                                <strong>Penghapus Joyko Hitam</strong>
                                <small>Rp 2.500</small>
                            </td>
                            <td>Perlengkapan</td>
                            <td><strong>22 Pcs</strong></td>
                            <td>25 Pcs</td>
                            <td>35 Pcs</td>
                            <td><span class="status-badge menipis">Menipis</span></td>
                            <td><a href="#detail-007" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-008</td>
                            <td>
                                <strong>Spidol Whiteboard Snowman Hitam</strong>
                                <small>Rp 10.000</small>
                            </td>
                            <td>Alat Tulis</td>
                            <td><strong>7 Pcs</strong></td>
                            <td>30 Pcs</td>
                            <td>50 Pcs</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                            <td><a href="#detail-008" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-009</td>
                            <td>
                                <strong>Lakban Coklat Daimaru 2 Inch</strong>
                                <small>Rp 8.000</small>
                            </td>
                            <td>Perekat</td>
                            <td><strong>14 Roll</strong></td>
                            <td>20 Roll</td>
                            <td>25 Roll</td>
                            <td><span class="status-badge menipis">Menipis</span></td>
                            <td><a href="#detail-009" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-010</td>
                            <td>
                                <strong>Binder Clip No. 107 Joyko</strong>
                                <small>Rp 7.000</small>
                            </td>
                            <td>Perlengkapan</td>
                            <td><strong>60 Dus</strong></td>
                            <td>25 Dus</td>
                            <td>30 Dus</td>
                            <td><span class="status-badge aman">Aman</span></td>
                            <td><a href="#detail-010" class="btn-detail">Detail</a></td>
                        </tr>

                        <tr>
                            <td>BRG-011</td>
                            <td>
                                <strong>Tip-Ex Kertas Kenko Correction Tape</strong>
                                <small>Rp 2.000</small>
                            </td>
                            <td>Alat Tulis</td>
                            <td><strong>5 Pcs</strong></td>
                            <td>30 Pcs</td>
                            <td>45 Pcs</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                            <td><a href="#detail-011" class="btn-detail">Detail</a></td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Menampilkan 11 dari total 11 barang
                <span>Mode Akses: Baca Saja (Read-Only)</span>
            </div>

        </section>

    </main>

</div>


<!-- =====================================
     POPUP DETAIL BARANG
===================================== -->

<!-- BRG-001 -->
<div class="modal-overlay" id="detail-001">
    <div class="detail-modal">
        <a href="#" class="modal-close" aria-label="Tutup">&times;</a>

        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-001 • Buku &amp; Kertas</p>

        <div class="modal-divider"></div>

        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Buku Tulis Kiky 38 Lembar</strong>
        </div>

        <div class="detail-stock-grid">
            <div>
                <span>Stok Saat Ini:</span>
                <strong>140 Pcs</strong>
            </div>
            <div>
                <span>Stok Minimum:</span>
                <strong>50 Pcs</strong>
            </div>
            <div>
                <span>Rata-rata Penjualan:</span>
                <strong>80 Pcs/bln</strong>
            </div>
            <div>
                <span>Status Decision Tree:</span>
                <strong><span class="status-badge aman">Aman</span></strong>
            </div>
        </div>

        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>
                Aman: Stok (140) mencukupi di atas stok minimum (50)
                dengan rasio 2,8. Estimasi ketahanan: 53 hari.
            </p>
        </div>

        <div class="modal-footer">
            <a href="#" class="btn-close-modal">Tutup</a>
        </div>
    </div>
</div>


<!-- BRG-002 -->
<div class="modal-overlay" id="detail-002">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-002 • Buku &amp; Kertas</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Buku Tulis Sinar Dunia 58 Lembar</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>110 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>45 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>65 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge aman">Aman</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Status Aman karena stok saat ini berada di atas batas minimum.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-003 -->
<div class="modal-overlay" id="detail-003">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-003 • Buku &amp; Kertas</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Kertas HVS A4 Sinar Dunia 75gr</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>34 Rim</strong></div>
            <div><span>Stok Minimum:</span><strong>40 Rim</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>60 Rim/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge menipis">Menipis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok berada di bawah batas minimum sehingga perlu dipantau dan direncanakan pengadaan.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-004 -->
<div class="modal-overlay" id="detail-004">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-004 • Alat Tulis</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Pulpen Standard AE7 0.5mm Hitam</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>12 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>50 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>90 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge kritis">Kritis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok berada jauh di bawah batas minimum. Perlu segera dilakukan pengadaan barang.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-005 -->
<div class="modal-overlay" id="detail-005">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-005 • Alat Tulis</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Pensil 2B Faber-Castell</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>85 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>40 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>50 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge aman">Aman</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok saat ini berada di atas batas minimum sehingga persediaan masih aman.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-006 -->
<div class="modal-overlay" id="detail-006">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-006 • Perlengkapan</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Penggaris Besi 30cm Butterfly</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>6 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>25 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>30 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge kritis">Kritis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok berada di bawah batas minimum dan memerlukan pengadaan segera.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-007 -->
<div class="modal-overlay" id="detail-007">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-007 • Perlengkapan</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Penghapus Joyko Hitam</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>22 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>25 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>35 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge menipis">Menipis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok mendekati batas minimum sehingga perlu dipantau untuk mencegah kekurangan barang.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-008 -->
<div class="modal-overlay" id="detail-008">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-008 • Alat Tulis</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Spidol Whiteboard Snowman Hitam</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>7 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>30 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>50 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge kritis">Kritis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok jauh di bawah batas minimum dan perlu segera dilakukan pengadaan.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-009 -->
<div class="modal-overlay" id="detail-009">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-009 • Perekat</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Lakban Coklat Daimaru 2 Inch</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>14 Roll</strong></div>
            <div><span>Stok Minimum:</span><strong>20 Roll</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>25 Roll/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge menipis">Menipis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok berada di bawah batas minimum dan perlu dipantau untuk pengadaan.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-010 -->
<div class="modal-overlay" id="detail-010">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-010 • Perlengkapan</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Binder Clip No. 107 Joyko</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>60 Dus</strong></div>
            <div><span>Stok Minimum:</span><strong>25 Dus</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>30 Dus/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge aman">Aman</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok saat ini berada di atas batas minimum sehingga persediaan masih aman.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>


<!-- BRG-011 -->
<div class="modal-overlay" id="detail-011">
    <div class="detail-modal">
        <a href="#" class="modal-close">&times;</a>
        <h2>Detail Persediaan Barang</h2>
        <p class="modal-subtitle">BRG-011 • Alat Tulis</p>
        <div class="modal-divider"></div>
        <div class="detail-name">
            <span>Nama Barang</span>
            <strong>Tip-Ex Kertas Kenko Correction Tape</strong>
        </div>
        <div class="detail-stock-grid">
            <div><span>Stok Saat Ini:</span><strong>5 Pcs</strong></div>
            <div><span>Stok Minimum:</span><strong>30 Pcs</strong></div>
            <div><span>Rata-rata Penjualan:</span><strong>45 Pcs/bln</strong></div>
            <div><span>Status Decision Tree:</span><strong><span class="status-badge kritis">Kritis</span></strong></div>
        </div>
        <div class="algorithm-box">
            <strong>Penjelasan Algoritma:</strong>
            <p>Stok jauh di bawah batas minimum dan memerlukan pengadaan segera.</p>
        </div>
        <div class="modal-footer"><a href="#" class="btn-close-modal">Tutup</a></div>
    </div>
</div>
<script src="../Javacrispy/Pemilik-toko/data-barang.js" defer></script>
</body>
</html>
