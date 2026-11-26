<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('pemilik-toko');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Persediaan | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/pemilik-toko/laporan.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="pemilik-toko"></script>
</head>

<body>

<div class="inventory-page">

    <!-- SIDEBAR PEMILIK TOKO -->
    <aside class="inventory-sidebar">

        <div class="sidebar-brand">

            <div class="brand-logo">
                <img src="../assets/images/logo-toko.png" alt="Logo Cahaya Ilmu">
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

                <a href="data-barang.php" class="sidebar-link">
                    <img src="../assets/icons/package.svg" alt="">
                    <span>Data Barang</span>
                </a>

                <a href="klasifikasi.php" class="sidebar-link">
                    <img src="../assets/icons/git-branch.svg" alt="">
                    <span>Klasifikasi Stok</span>
                </a>

                <a href="laporan.php" class="sidebar-link active">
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
    <main class="report-content">


        <!-- HEADER -->
        <header class="report-header">

            <div>
                <h1>Laporan Persediaan</h1>
                <p>Rekapitulasi stok barang dan cetak laporan resmi</p>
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


        <!-- JUDUL LAPORAN -->
        <section class="report-intro">

            <div class="report-intro-top">

                <div>

                    <span class="report-label">Laporan Resmi</span>

                    <h2>Laporan Status Persediaan Barang</h2>

                    <p>
                        Rekapitulasi lengkap stok fisik, status klasifikasi
                        Decision Tree, dan estimasi nilai aset toko.
                    </p>

                </div>


                <button type="button"
                        class="btn-print-report"
                        >

                    <img src="../assets/icons/printer.svg" alt="">

                    Cetak Laporan Persediaan

                </button>

            </div>

        </section>


        <!-- DOKUMEN LAPORAN -->
        <section class="official-report" id="official-report">


            <!-- IDENTITAS TOKO -->
            <div class="document-header">

                <div class="document-brand">

                    <div class="document-logo">
                        <img src="../assets/images/logo-toko.png" alt="Logo Toko">
                    </div>

                    <div>

                        <h3>TOKO ALAT TULIS CAHAYA ILMU</h3>

                        <p>
                            Jl. Pendidikan Raya No. 45, Kompleks Ruko Sentra
                        </p>

                        <p>
                            Edukasi • Telepon: 082299001263
                        </p>

                        <p>
                            Laporan Persediaan Barang &amp; Hasil Klasifikasi
                            Algoritma Decision Tree
                        </p>

                    </div>

                </div>


                <div class="document-date">

                    <strong>Tanggal Dokumen:</strong>

                    <span id="report-date">7 November 2026</span>

                    <small>Dicetak dari Sistem</small>

                </div>

            </div>


            <div class="document-divider"></div>


            <!-- TABEL LAPORAN -->
            <div class="report-table-wrapper">

                <table class="report-table">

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
                            <td>140 Pcs</td>
                            <td>50</td>
                            <td>80</td>
                            <td>Rp 448.000</td>
                            <td><span class="status-badge aman">Aman</span></td>
                        </tr>


                        <tr>
                            <td>2</td>
                            <td>BRG-002</td>
                            <td>Buku Tulis Sinar Dunia 58 Lembar</td>
                            <td>Buku &amp; Kertas</td>
                            <td>110 Pcs</td>
                            <td>45</td>
                            <td>65</td>
                            <td>Rp 495.000</td>
                            <td><span class="status-badge aman">Aman</span></td>
                        </tr>


                        <tr>
                            <td>3</td>
                            <td>BRG-003</td>
                            <td>Kertas HVS A4 Sinar Dunia 75gr</td>
                            <td>Buku &amp; Kertas</td>
                            <td>34 Rim</td>
                            <td>40</td>
                            <td>60</td>
                            <td>Rp 1.428.000</td>
                            <td><span class="status-badge menipis">Menipis</span></td>
                        </tr>


                        <tr>
                            <td>4</td>
                            <td>BRG-004</td>
                            <td>Pulpen Standard AE7 0.5mm Hitam</td>
                            <td>Alat Tulis</td>
                            <td>12 Pcs</td>
                            <td>50</td>
                            <td>90</td>
                            <td>Rp 21.600</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                        </tr>


                        <tr>
                            <td>5</td>
                            <td>BRG-005</td>
                            <td>Pensil 2B Faber-Castell</td>
                            <td>Alat Tulis</td>
                            <td>85 Pcs</td>
                            <td>40</td>
                            <td>50</td>
                            <td>Rp 297.500</td>
                            <td><span class="status-badge aman">Aman</span></td>
                        </tr>


                        <tr>
                            <td>6</td>
                            <td>BRG-006</td>
                            <td>Penggaris Besi 30cm Butterfly</td>
                            <td>Perlengkapan</td>
                            <td>6 Pcs</td>
                            <td>25</td>
                            <td>30</td>
                            <td>Rp 36.000</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                        </tr>


                        <tr>
                            <td>7</td>
                            <td>BRG-007</td>
                            <td>Penghapus Joyko Hitam</td>
                            <td>Perlengkapan</td>
                            <td>22 Pcs</td>
                            <td>25</td>
                            <td>35</td>
                            <td>Rp 33.000</td>
                            <td><span class="status-badge menipis">Menipis</span></td>
                        </tr>


                        <tr>
                            <td>8</td>
                            <td>BRG-008</td>
                            <td>Spidol Whiteboard Snowman Hitam</td>
                            <td>Alat Tulis</td>
                            <td>7 Pcs</td>
                            <td>30</td>
                            <td>50</td>
                            <td>Rp 52.500</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                        </tr>


                        <tr>
                            <td>9</td>
                            <td>BRG-009</td>
                            <td>Lakban Coklat Daimaru 2 Inch</td>
                            <td>Perekat</td>
                            <td>14 Roll</td>
                            <td>20</td>
                            <td>25</td>
                            <td>Rp 133.000</td>
                            <td><span class="status-badge menipis">Menipis</span></td>
                        </tr>


                        <tr>
                            <td>10</td>
                            <td>BRG-010</td>
                            <td>Binder Clip No. 107 Joyko</td>
                            <td>Perlengkapan</td>
                            <td>60 Dus</td>
                            <td>25</td>
                            <td>30</td>
                            <td>Rp 240.000</td>
                            <td><span class="status-badge aman">Aman</span></td>
                        </tr>


                        <tr>
                            <td>11</td>
                            <td>BRG-011</td>
                            <td>Tip-Ex Kertas Kenko Correction Tape</td>
                            <td>Alat Tulis</td>
                            <td>5 Pcs</td>
                            <td>30</td>
                            <td>45</td>
                            <td>Rp 32.500</td>
                            <td><span class="status-badge kritis">Kritis</span></td>
                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- TOTAL ASET -->
            <div class="report-total">

                <strong>Total Nilai Aset Stok:</strong>

                <strong class="total-value">Rp 3.217.100</strong>

            </div>


            <!-- TANDA TANGAN -->
            <div class="signature-section">


                <div class="signature-column">

                    <div class="signature-title">
                        <strong>Dibuat &amp; Diverifikasi Oleh,</strong>
                        <span>Staff Gudang &amp; Logistik</span>
                    </div>

                    <div class="signature-space"></div>

                    <strong class="signature-name">Budi Santoso</strong>

                    <span class="signature-position">
                        Kepala Staff Gudang Toko Cahaya Ilmu
                    </span>

                </div>



                <div class="signature-column">

                    <div class="signature-title">
                        <strong>Mengetahui &amp; Menyetujui,</strong>
                        <span>Pemilik Toko</span>
                    </div>

                    <div class="signature-space"></div>

                    <strong class="signature-name"><?= e($_SESSION['fullname'] ?? 'Pemilik Toko') ?></strong>

                    <span class="signature-position">
                        Pemilik Toko Alat Tulis Cahaya Ilmu
                    </span>

                </div>


            </div>


            <!-- FOOTER DOKUMEN -->
            <div class="document-footer">
                Dokumen laporan persediaan resmi Toko Alat Tulis Cahaya Ilmu.
            </div>


        </section>


        <!-- INFORMASI AKSES -->
        <div class="report-access-info">

            <img src="../assets/icons/shield-check.svg" alt="">

            <span>
                Hak Akses Pemilik Toko: Melihat dan mencetak laporan
                tanpa mengubah data persediaan.
            </span>

        </div>


    </main>

</div>


<!-- JAVASCRIPT CETAK -->
<script src="../Javacrispy/Pemilik-toko/laporan.js" defer></script>
</body>
</html>
