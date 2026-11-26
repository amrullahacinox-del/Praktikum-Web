<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Persediaan | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/laporan.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="admin"></script>
</head>
<body>

<div class="inventory-page">

    <!-- SIDEBAR -->
    <aside class="inventory-sidebar">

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

                <a href="dashboard.php" class="sidebar-link">
                    <img
                        src="../assets/icons/layout-dashboard.svg"
                        alt=""
                    >
                    <span>Dashboard</span>
                </a>

                <a href="data-barang.php" class="sidebar-link">
                    <img
                        src="../assets/icons/package.svg"
                        alt=""
                    >
                    <span>Data Barang</span>
                </a>

                <a href="klasifikasi.php" class="sidebar-link">
                    <img
                        src="../assets/icons/git-branch.svg"
                        alt=""
                    >
                    <span>Klasifikasi Stok</span>
                </a>

                <a href="laporan.php" class="sidebar-link active">
                    <img
                        src="../assets/icons/file-spreadsheet.svg"
                        alt=""
                    >
                    <span>Laporan Persediaan</span>
                </a>

                <a href="manajemen-pengguna.php" class="sidebar-link">
                    <img
                        src="../assets/icons/users-round.svg"
                        alt=""
                    >
                    <span>Manajemen Pengguna</span>
                    <span class="menu-notification" hidden></span>
                </a>

                <a href="pengaturan.php" class="sidebar-link">
                    <img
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
                    src="../assets/icons/log-out.svg"
                    alt=""
                >
                <span>Keluar (Logout)</span>
            </a>
        </div>

    </aside>


    <!-- KONTEN UTAMA (TIDAK BERUBAH) -->
    <main class="inventory-content">

        <header class="inventory-header">
            <div>
                <h2>Laporan Persediaan</h2>
                <p>Rekapitulasi stok barang dan cetak laporan resmi</p>
            </div>
            <div class="header-actions">
                <button class="notification-button" type="button">
                    <img src="../assets/icons/bell.svg" alt="">
                    <span class="notification-dot"></span>
                </button>
                <div class="admin-profile">
                    <img src="../assets/icons/shield-check.svg" alt="">
                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Administrator Toko') ?></strong>
                        <small>@<?= e($_SESSION['username'] ?? 'admin') ?></small>
                    </div>
                </div>
            </div>
        </header>


        <section class="report-section">
            <div class="report-heading">
                <div>
                    <span class="report-label">Laporan Resmi</span>
                    <h2>Laporan Status Persediaan Barang</h2>
                    <p>Rekapitulasi lengkap stok fisik, status klasifikasi Decision Tree, dan estimasi nilai aset toko</p>
                </div>
                <button class="print-button" type="button">
                    <img src="../assets/icons/printer.svg" alt="">
                    Cetak Laporan Persediaan
                </button>
            </div>

            <div class="report-statistics">
                <div class="report-stat-card">
                    <span>Total Barang</span>
                    <strong>11</strong>
                    <small>Seluruh persediaan</small>
                </div>
                <div class="report-stat-card safe">
                    <span>Stok Aman</span>
                    <strong>4</strong>
                    <small>Mencukupi</small>
                </div>
                <div class="report-stat-card warning">
                    <span>Stok Menipis</span>
                    <strong>3</strong>
                    <small>Perlu dipantau</small>
                </div>
                <div class="report-stat-card critical">
                    <span>Stok Kritis</span>
                    <strong>4</strong>
                    <small>Perlu tindakan segera</small>
                </div>
            </div>

            <div class="report-document">
                <div class="document-header">
                    <div class="document-identity">
                        <div class="document-logo">
                            <img src="../assets/images/logo-toko.png" alt="Logo Cahaya Ilmu">
                        </div>
                        <div>
                            <h3>TOKO ALAT TULIS CAHAYA ILMU</h3>
                            <p>Jl. Pendidikan Raya No. 45, Kompleks Ruko Sentra Edukasi</p>
                            <p>Telp: 082299001263</p>
                            <small>Laporan Persediaan Barang & Hasil Klasifikasi Algoritma Decision Tree</small>
                        </div>
                    </div>
                    <div class="document-date">
                        <strong>Tanggal Dokumen:</strong>
                        <span>27 Oktober 2026</span>
                        <small>Dicetak dari Sistem v2.0</small>
                    </div>
                </div>

                <div class="document-table-wrapper">
                    <table class="document-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok Fisik</th>
                                <th>Stok Min</th>
                                <th>Penjualan/Bln</th>
                                <th>Nilai Aset Stok</th>
                                <th>Status Decision Tree</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>BRG-001</td>
                                <td>Buku Tulis Kiky 38 Lembar</td>
                                <td>Buku &amp; Kertas</td>
                                <td><strong>140 Pcs</strong></td>
                                <td>50</td>
                                <td>80</td>
                                <td>Rp 448.000</td>
                                <td><span class="status-badge safe-badge">● Aman</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>BRG-002</td>
                                <td>Buku Tulis Sinar Dunia 58 Lembar</td>
                                <td>Buku &amp; Kertas</td>
                                <td><strong>110 Pcs</strong></td>
                                <td>45</td>
                                <td>65</td>
                                <td>Rp 495.000</td>
                                <td><span class="status-badge safe-badge">● Aman</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>BRG-003</td>
                                <td>Kertas HVS A4 Sinar Dunia 75gr</td>
                                <td>Buku &amp; Kertas</td>
                                <td><strong>34 Rim</strong></td>
                                <td>40</td>
                                <td>60</td>
                                <td>Rp 1.428.000</td>
                                <td><span class="status-badge warning-badge">● Menipis</span></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>BRG-004</td>
                                <td>Pulpen Standard AE7 0.5mm Hitam</td>
                                <td>Alat Tulis</td>
                                <td><strong>12 Pcs</strong></td>
                                <td>50</td>
                                <td>90</td>
                                <td>Rp 21.600</td>
                                <td><span class="status-badge critical-badge">● Kritis</span></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>BRG-005</td>
                                <td>Pensil 2B Faber-Castell</td>
                                <td>Alat Tulis</td>
                                <td><strong>85 Pcs</strong></td>
                                <td>40</td>
                                <td>50</td>
                                <td>Rp 297.500</td>
                                <td><span class="status-badge safe-badge">● Aman</span></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>BRG-006</td>
                                <td>Penggaris Besi 30cm Butterfly</td>
                                <td>Perlengkapan</td>
                                <td><strong>6 Pcs</strong></td>
                                <td>25</td>
                                <td>30</td>
                                <td>Rp 36.000</td>
                                <td><span class="status-badge critical-badge">● Kritis</span></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>BRG-007</td>
                                <td>Penghapus Joyko Hitam</td>
                                <td>Perlengkapan</td>
                                <td><strong>22 Pcs</strong></td>
                                <td>25</td>
                                <td>35</td>
                                <td>Rp 33.000</td>
                                <td><span class="status-badge warning-badge">● Menipis</span></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>BRG-008</td>
                                <td>Spidol Whiteboard Snowman Hitam</td>
                                <td>Alat Tulis</td>
                                <td><strong>7 Pcs</strong></td>
                                <td>30</td>
                                <td>50</td>
                                <td>Rp 52.500</td>
                                <td><span class="status-badge critical-badge">● Kritis</span></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td>BRG-009</td>
                                <td>Lakban Coklat Daimaru 2 Inch</td>
                                <td>Perekat</td>
                                <td><strong>14 Roll</strong></td>
                                <td>20</td>
                                <td>25</td>
                                <td>Rp 133.000</td>
                                <td><span class="status-badge warning-badge">● Menipis</span></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td>BRG-010</td>
                                <td>Binder Clip No. 107 Joyko</td>
                                <td>Perlengkapan</td>
                                <td><strong>60 Dus</strong></td>
                                <td>25</td>
                                <td>30</td>
                                <td>Rp 240.000</td>
                                <td><span class="status-badge safe-badge">● Aman</span></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td>BRG-011</td>
                                <td>Tip-Ex Kertas Kenko Correction Tape</td>
                                <td>Alat Tulis</td>
                                <td><strong>5 Pcs</strong></td>
                                <td>30</td>
                                <td>45</td>
                                <td>Rp 32.500</td>
                                <td><span class="status-badge critical-badge">● Kritis</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" class="total-label">Total Nilai Aset Stok</td>
                                <td colspan="2" class="total-value">Rp 3.217.100</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="document-signatures">
                    <div class="signature-box">
                        <p>Dibuat &amp; Diverifikasi Oleh,</p>
                        <span>Staff Gudang &amp; Logistik</span>
                        <div class="signature-space"></div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Administrator') ?></strong>
                        <small>Administrator Sistem Toko Cahaya Ilmu</small>
                    </div>
                    <div class="signature-box">
                        <p>Mengetahui &amp; Menyetujui,</p>
                        <span>Pemilik Toko</span>
                        <div class="signature-space"></div>
                        <strong>Pemilik Toko</strong>
                        <small>Pemilik Toko Alat Tulis Cahaya Ilmu</small>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

<script src="../Javacrispy/AdminJS/laporan-db.js" defer></script>
<script src="../Javacrispy/AdminJS/admin-common.js" defer></script>
</body>
</html>