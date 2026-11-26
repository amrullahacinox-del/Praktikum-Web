<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasifikasi Stok - Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/klasifikasi.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="admin"></script>
</head>

<body>

<div class="classification-layout">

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

                <a href="klasifikasi.php" class="sidebar-link active">
                    <img
                        src="../assets/icons/git-branch.svg"
                        alt=""
                    >
                    <span>Klasifikasi Stok</span>
                </a>

                <a href="laporan.php" class="sidebar-link">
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


    <!-- MAIN CONTENT -->
    <main class="classification-main">

        <!-- HEADER -->
        <header class="top-header">

            <div class="header-title">
                <h1>Klasifikasi Decision Tree</h1>
                <p>Penentuan status Aman, Menipis, dan Kritis berbasis pohon keputusan</p>
            </div>

            <div class="header-actions">

                <button class="notification-button" type="button">
                    <img src="../assets/icons/bell.svg" alt="Notifikasi">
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


        <!-- JUDUL KLASIFIKASI -->
        <section class="classification-heading">

            <div class="heading-content">

                <span class="algorithm-label">
                    ALGORITMA DECISION TREE
                </span>

                <h2>Klasifikasi Tingkat Stok Barang</h2>

                <p>
                    Sistem menganalisis Stok Saat Ini, Stok Minimum,
                    dan Laju Penjualan untuk menentukan kategori
                    Aman, Menipis, atau Kritis
                </p>

            </div>

            <input type="checkbox"
                   id="run-classification"
                   class="state-toggle">

            <label for="run-classification" class="run-button">
                <img src="../assets/icons/play.svg" alt="">
                Jalankan Klasifikasi
            </label>

        </section>


        <!-- NOTIFIKASI BERHASIL -->
        <div class="success-notification">

            <img src="../assets/icons/circle-check.svg" alt="Berhasil">

            <span>
                Klasifikasi Decision Tree selesai.
                Aman: 4, Menipis: 3, Kritis: 4.
            </span>

        </div>


        <!-- RINGKASAN KLASIFIKASI -->
        <section class="summary-cards">

            <article class="summary-card safe-card">

                <div class="summary-information">
                    <span>Kategori Aman</span>
                    <h3>4 Barang</h3>
                    <small>Rasio stok di atas batas aman operasional</small>
                </div>

                <div class="summary-icon">
                    <img src="../assets/icons/shield-check.svg" alt="">
                </div>

            </article>


            <article class="summary-card warning-card">

                <div class="summary-information">
                    <span>Kategori Menipis</span>
                    <h3>3 Barang</h3>
                    <small>Stok mendekati batas aman atau hari persediaan ≤ 14 hari</small>
                </div>

                <div class="summary-icon">
                    <img src="../assets/icons/circle-exclamation-point.svg" alt="">
                </div>

            </article>


            <article class="summary-card critical-card">

                <div class="summary-information">
                    <span>Kategori Kritis</span>
                    <h3>4 Barang</h3>
                    <small>Rasio stok ≤ 0,60 atau stok ≤ 50% minimum</small>
                </div>

                <div class="summary-icon">
                    <img src="../assets/icons/triangle-exclamation-point.svg" alt="">
                </div>

            </article>

        </section>


        <!-- TAB NAVIGASI -->
        <section class="classification-tabs">

            <input
                type="radio"
                name="classification-tab"
                id="tab-table"
                checked
            >

            <input
                type="radio"
                name="classification-tab"
                id="tab-architecture"
            >

            <div class="tab-navigation">

                <label for="tab-table" class="tab-label table-label">
                    <img src="../assets/icons/table.svg" alt="">
                    Tabel Hasil Klasifikasi (11)
                </label>

                <label for="tab-architecture" class="tab-label architecture-label">
                    <img src="../assets/icons/cpu.svg" alt="">
                    Arsitektur &amp; Evaluasi Model Decision Tree
                </label>

            </div>


            <!-- TAB 1: TABEL KLASIFIKASI -->
            <div class="tab-panel table-panel">

                <div class="panel-heading">
                    <h3>Daftar Hasil Keputusan Pohon Klasifikasi</h3>
                    <p>
                        Klik baris tabel untuk melihat jalur pohon keputusan
                        (decision path rule) untuk setiap barang
                    </p>
                </div>


                <div class="classification-table-wrapper">

                    <table class="classification-table">

                        <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Stok Saat Ini</th>
                                <th>Stok Minimum</th>
                                <th>Penjualan Bulanan</th>
                                <th>Rasio Stok</th>
                                <th>Hasil Klasifikasi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Buku Tulis Kiky 38 Lembar</strong>
                                        <small>BRG-001 • Buku &amp; Kertas</small>
                                    </div>
                                </td>
                                <td><strong>140 Pcs</strong></td>
                                <td>50 Pcs</td>
                                <td>80 Pcs / bln</td>
                                <td><strong>2.8</strong></td>
                                <td><span class="result-badge result-safe">● Aman</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Buku Tulis Sinar Dunia 58 Lembar</strong>
                                        <small>BRG-002 • Buku &amp; Kertas</small>
                                    </div>
                                </td>
                                <td><strong>110 Pcs</strong></td>
                                <td>45 Pcs</td>
                                <td>65 Pcs / bln</td>
                                <td><strong>2.44</strong></td>
                                <td><span class="result-badge result-safe">● Aman</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Kertas HVS A4 Sinar Dunia 75gr</strong>
                                        <small>BRG-003 • Buku &amp; Kertas</small>
                                    </div>
                                </td>
                                <td><strong>34 Rim</strong></td>
                                <td>40 Rim</td>
                                <td>60 Rim / bln</td>
                                <td><strong>0.85</strong></td>
                                <td><span class="result-badge result-warning">● Menipis</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Pulpen Standard AE7 0.5mm Hitam</strong>
                                        <small>BRG-004 • Alat Tulis</small>
                                    </div>
                                </td>
                                <td><strong>12 Pcs</strong></td>
                                <td>50 Pcs</td>
                                <td>90 Pcs / bln</td>
                                <td><strong>0.24</strong></td>
                                <td><span class="result-badge result-safe">● Aman</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Pensil 2B Faber-Castell</strong>
                                        <small>BRG-005 • Alat Tulis</small>
                                    </div>
                                </td>
                                <td><strong>85 Pcs</strong></td>
                                <td>40 Pcs</td>
                                <td>50 Pcs / bln</td>
                                <td><strong>2.13</strong></td>
                                <td><span class="result-badge result-critical">● Kritis</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Penggaris Besi 30cm Butterfly</strong>
                                        <small>BRG-006 • Perlengkapan</small>
                                    </div>
                                </td>
                                <td><strong>6 Pcs</strong></td>
                                <td>25 Pcs</td>
                                <td>30 Pcs / bln</td>
                                <td><strong>0.24</strong></td>
                                <td><span class="result-badge result-safe">● Aman</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Penghapus Joyko Hitam</strong>
                                        <small>BRG-007 • Perlengkapan</small>
                                    </div>
                                </td>
                                <td><strong>22 Pcs</strong></td>
                                <td>25 Pcs</td>
                                <td>35 Pcs / bln</td>
                                <td><strong>0.88</strong></td>
                                <td><span class="result-badge result-warning">● Menipis</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Spidol Whiteboard Snowman Hitam</strong>
                                        <small>BRG-008 • Alat Tulis</small>
                                    </div>
                                </td>
                                <td><strong>7 Pcs</strong></td>
                                <td>30 Pcs</td>
                                <td>50 Pcs / bln</td>
                                <td><strong>0.23</strong></td>
                                <td><span class="result-badge result-critical">● Kritis</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Lakban Coklat Daimaru 2 Inch</strong>
                                        <small>BRG-009 • Perekat</small>
                                    </div>
                                </td>
                                <td><strong>14 Roll</strong></td>
                                <td>20 Roll</td>
                                <td>25 Roll / bln</td>
                                <td><strong>0.7</strong></td>
                                <td><span class="result-badge result-warning">● Menipis</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Binder Clip No. 107 Joyko</strong>
                                        <small>BRG-010 • Perlengkapan</small>
                                    </div>
                                </td>
                                <td><strong>60 Dus</strong></td>
                                <td>25 Dus</td>
                                <td>30 Dus / bln</td>
                                <td><strong>2.4</strong></td>
                                <td><span class="result-badge result-safe">● Aman</span></td>
                            </tr>


                            <tr>
                                <td class="classification-item">
                                    <img src="../assets/icons/chevron-right.svg" alt="">
                                    <div>
                                        <strong>Tip-Ex Kertas Kenko Correction Tape</strong>
                                        <small>BRG-011 • Alat Tulis</small>
                                    </div>
                                </td>
                                <td><strong>5 Pcs</strong></td>
                                <td>30 Pcs</td>
                                <td>45 Pcs / bln</td>
                                <td><strong>0.17</strong></td>
                                <td><span class="result-badge result-critical">● Kritis</span></td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- TAB 2: ARSITEKTUR DECISION TREE -->
            <div class="tab-panel architecture-panel">

                <section class="architecture-card">

                    <div class="architecture-heading">

                        <img src="../assets/icons/git-branch.svg" alt="">

                        <div>
                            <h3>Diagram Pohon Keputusan (Decision Tree Architecture)</h3>
                            <p>
                                Struktur pohon keputusan terprogram untuk
                                mengklasifikasi stok alat tulis pada Toko Cahaya Ilmu.
                            </p>
                        </div>

                    </div>


                    <!-- DIAGRAM DECISION TREE -->
                    <div class="tree-container">

                        <div class="tree-box">

                            <div class="tree-root">
                                <strong>[Root Node]</strong>
                                Evaluasi: Apakah Rasio Stok ≤ 0.60?
                            </div>

                            <div class="tree-branch critical-branch">

                                <div class="branch-condition">
                                    <span>YA</span>
                                    <strong>[LEAF] KRITIS</strong>
                                </div>

                                <p>
                                    (Stok sangat minim, bahaya kehilangan
                                    potensi penjualan toko, prioritas tertinggi restock)
                                </p>

                            </div>


                            <div class="tree-branch warning-branch">

                                <div class="branch-condition">
                                    <span>TIDAK → [Internal Node 2]</span>
                                    Evaluasi: Apakah Rasio Stok ≤ 1.15? Jika tidak, periksa ketahanan stok ≤ 14 hari.
                                </div>

                                <div class="branch-child">

                                    <div class="branch-condition">
                                        <span>YA</span>
                                        <strong>[LEAF] MENIPIS</strong>
                                    </div>

                                    <p>
                                        (Stok mendekati safety buffer,
                                        perlu memasukkan item ke rencana daftar pemesanan)
                                    </p>

                                </div>

                                <div class="branch-child safe-branch">

                                    <div class="branch-condition">
                                        <span>TIDAK</span>
                                        <strong>[LEAF] AMAN</strong>
                                    </div>

                                    <p>
                                        (Stok cukup aman untuk operasional,
                                        tidak perlu pengadaan segera)
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- EVALUASI MODEL -->
                    <div class="evaluation-grid">


                        <!-- CONFUSION MATRIX -->
                        <div class="confusion-card">

                            <div class="evaluation-heading">

                                <div>
                                    <h3>Confusion Matrix (Evaluasi Aktual)</h3>
                                    <p>
                                        Perbandingan kelas aktual dengan hasil
                                        prediksi model Decision Tree
                                    </p>
                                </div>

                                <span class="sample-badge">
                                    Evaluasi aktual belum tersedia
                                </span>

                            </div>


                            <div class="matrix-wrapper">

                                <table class="confusion-matrix">

                                    <thead>
                                        <tr>
                                            <th>Aktual \ Prediksi</th>
                                            <th>Pred. Aman</th>
                                            <th>Pred. Menipis</th>
                                            <th>Pred. Kritis</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <tr>
                                            <th>Aktual Aman</th>
                                            <td class="matrix-safe">—</td>
                                            <td>—</td>
                                            <td>—</td>
                                        </tr>

                                        <tr>
                                            <th>Aktual Menipis</th>
                                            <td>—</td>
                                            <td class="matrix-warning">—</td>
                                            <td>—</td>
                                        </tr>

                                        <tr>
                                            <th>Aktual Kritis</th>
                                            <td>—</td>
                                            <td>—</td>
                                            <td class="matrix-critical">—</td>
                                        </tr>

                                    </tbody>

                                </table>

                            </div>

                        </div>


                        <!-- METRIK PERFORMA -->
                        <div class="performance-card">

                            <div class="performance-heading">
                                <img src="../assets/icons/chart-column-increasing.svg" alt="">
                                <h3>Metrik Performa Model</h3>
                            </div>


                            <div class="performance-item accuracy-item">

                                <div>
                                    <strong>Akurasi Keseluruhan</strong>
                                    <small>Evaluasi Verifikasi</small>
                                </div>

                                <strong>Belum tersedia</strong>

                            </div>


                            <div class="performance-item">

                                <strong>Kategori Aman</strong>

                                <span>
                                    Precision — | Recall —
                                </span>

                                <small>F1-Score: —</small>

                            </div>


                            <div class="performance-item">

                                <strong>Kategori Menipis</strong>

                                <span>
                                    Precision — | Recall —
                                </span>

                                <small>F1-Score: —</small>

                            </div>


                            <div class="performance-item">

                                <strong>Kategori Kritis</strong>

                                <span>
                                    Precision — | Recall —
                                </span>

                                <small>F1-Score: —</small>

                            </div>

                        </div>

                    </div>

                </section>

            </div>

        </section>

    </main>

</div>
<script src="../Javacrispy/AdminJS/klasifikasi-db.js" defer></script>
<script src="../Javacrispy/AdminJS/admin-common.js" defer></script>
</body>
</html>