<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('pemilik-toko');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Klasifikasi Stok | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/pemilik-toko/klasifikasi.css">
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

                <a href="klasifikasi.php" class="sidebar-link active">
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
    <main class="classification-content">

        <!-- HEADER -->
        <header class="classification-header">

            <div>
                <h1>Klasifikasi Decision Tree</h1>
                <p>Penentuan status Aman, Menipis, dan Kritis berbasis pohon keputusan</p>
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


        <!-- INTRO KLASIFIKASI -->
        <section class="classification-intro">

            <div class="intro-top">

                <div>
                    <span class="algorithm-label">
                        ALGORITMA DECISION TREE
                    </span>

                    <h2>Klasifikasi Tingkat Stok Barang</h2>

                    <p>
                        Sistem menganalisis Stok Saat Ini, Stok Minimum,
                        dan Laju Penjualan untuk menentukan kategori
                        Aman, Menipis, atau Kritis.
                    </p>
                </div>

                <span class="access-label">
                    Hak Akses: Pemilik Toko (Tinjau Hasil)
                </span>

            </div>

        </section>


        <!-- RINGKASAN KATEGORI -->
        <section class="classification-summary">

            <article class="summary-card safe-card">

                <div>
                    <span>Kategori Aman</span>
                    <h3>4 Barang</h3>
                    <small>Stok siap dan berada dalam kondisi operasional</small>
                </div>

                <img src="../assets/icons/shield-check.svg" alt="">

            </article>


            <article class="summary-card warning-card">

                <div>
                    <span>Kategori Menipis</span>
                    <h3>3 Barang</h3>
                    <small>Stok mendekati batas aman dan perlu diperhatikan</small>
                </div>

                <img src="../assets/icons/circle-exclamation-point.svg" alt="">

            </article>


            <article class="summary-card critical-card">

                <div>
                    <span>Kategori Kritis</span>
                    <h3>4 Barang</h3>
                    <small>Rasio stok ≤ 0,60 atau stok ≤ 50% minimum</small>
                </div>

                <img src="../assets/icons/triangle-exclamation-point.svg" alt="">

            </article>

        </section>


        <!-- TAB NAVIGATION -->
        <section class="classification-tabs">

            <input type="radio"
                   name="classification-tab"
                   id="tab-results"
                   checked>

            <input type="radio"
                   name="classification-tab"
                   id="tab-architecture">


            <div class="tab-navigation">

                <label for="tab-results" class="tab-label results-label">
                    <img src="../assets/icons/table.svg" alt="">
                    Tabel Hasil Klasifikasi (11)
                </label>

                <label for="tab-architecture" class="tab-label architecture-label">
                    <img src="../assets/icons/cpu.svg" alt="">
                    Arsitektur &amp; Evaluasi Model Decision Tree
                </label>

            </div>


            <!-- ==================================
                 TAB 1: HASIL KLASIFIKASI
            =================================== -->

            <div class="tab-panel results-panel">

                <div class="result-heading">
                    <h3>Daftar Hasil Keputusan Pohon Klasifikasi</h3>

                    <p>
                        Klik baris tabel untuk melihat hasil pengelompokan
                        stok setiap barang berdasarkan keputusan model.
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
                                <td>
                                    <strong>Buku Tulis Kiky 38 Lembar</strong>
                                    <small>BRG-001 • Buku &amp; Kertas</small>
                                </td>
                                <td>140 Pcs</td>
                                <td>50 Pcs</td>
                                <td>80 Pcs/bln</td>
                                <td><strong>2.80</strong></td>
                                <td><span class="classification-badge aman">Aman</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Buku Tulis Sinar Dunia 58 Lembar</strong>
                                    <small>BRG-002 • Buku &amp; Kertas</small>
                                </td>
                                <td>110 Pcs</td>
                                <td>45 Pcs</td>
                                <td>65 Pcs/bln</td>
                                <td><strong>2.44</strong></td>
                                <td><span class="classification-badge aman">Aman</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Kertas HVS A4 Sinar Dunia 75gr</strong>
                                    <small>BRG-003 • Buku &amp; Kertas</small>
                                </td>
                                <td>34 Rim</td>
                                <td>40 Rim</td>
                                <td>60 Rim/bln</td>
                                <td><strong>0.85</strong></td>
                                <td><span class="classification-badge menipis">Menipis</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Pulpen Standard AE7 0.5mm Hitam</strong>
                                    <small>BRG-004 • Alat Tulis</small>
                                </td>
                                <td>12 Pcs</td>
                                <td>50 Pcs</td>
                                <td>90 Pcs/bln</td>
                                <td><strong>0.24</strong></td>
                                <td><span class="classification-badge kritis">Kritis</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Pensil 2B Faber-Castell</strong>
                                    <small>BRG-005 • Alat Tulis</small>
                                </td>
                                <td>85 Pcs</td>
                                <td>40 Pcs</td>
                                <td>50 Pcs/bln</td>
                                <td><strong>2.13</strong></td>
                                <td><span class="classification-badge aman">Aman</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Penggaris Besi 30cm Butterfly</strong>
                                    <small>BRG-006 • Perlengkapan</small>
                                </td>
                                <td>6 Pcs</td>
                                <td>25 Pcs</td>
                                <td>30 Pcs/bln</td>
                                <td><strong>0.24</strong></td>
                                <td><span class="classification-badge kritis">Kritis</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Penghapus Joyko Hitam</strong>
                                    <small>BRG-007 • Perlengkapan</small>
                                </td>
                                <td>22 Pcs</td>
                                <td>25 Pcs</td>
                                <td>35 Pcs/bln</td>
                                <td><strong>0.88</strong></td>
                                <td><span class="classification-badge menipis">Menipis</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Spidol Whiteboard Snowman Hitam</strong>
                                    <small>BRG-008 • Alat Tulis</small>
                                </td>
                                <td>7 Pcs</td>
                                <td>30 Pcs</td>
                                <td>50 Pcs/bln</td>
                                <td><strong>0.23</strong></td>
                                <td><span class="classification-badge kritis">Kritis</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Lakban Coklat Daimaru 2 Inch</strong>
                                    <small>BRG-009 • Perekat</small>
                                </td>
                                <td>14 Roll</td>
                                <td>20 Roll</td>
                                <td>25 Roll/bln</td>
                                <td><strong>0.70</strong></td>
                                <td><span class="classification-badge menipis">Menipis</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Binder Clip No. 107 Joyko</strong>
                                    <small>BRG-010 • Perlengkapan</small>
                                </td>
                                <td>60 Dus</td>
                                <td>25 Dus</td>
                                <td>30 Dus/bln</td>
                                <td><strong>2.40</strong></td>
                                <td><span class="classification-badge aman">Aman</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Tip-Ex Kertas Kenko Correction Tape</strong>
                                    <small>BRG-011 • Alat Tulis</small>
                                </td>
                                <td>5 Pcs</td>
                                <td>30 Pcs</td>
                                <td>45 Pcs/bln</td>
                                <td><strong>0.17</strong></td>
                                <td><span class="classification-badge kritis">Kritis</span></td>
                            </tr>

                        </tbody>

                    </table>

                </div>


                <div class="result-footer">
                    <span>Menampilkan 11 hasil klasifikasi barang</span>
                    <span class="readonly-badge">Mode Baca Saja (Read-Only)</span>
                </div>

            </div>


            <!-- ==================================
                 TAB 2: ARSITEKTUR DAN EVALUASI
            =================================== -->

            <div class="tab-panel architecture-panel">

                <div class="architecture-heading">
                    <img src="../assets/icons/git-branch.svg" alt="">

                    <div>
                        <h3>Diagram Pohon Keputusan (Decision Tree Architecture)</h3>
                        <p>
                            Struktur pohon keputusan terprogram untuk
                            mengklasifikasikan stok alat tulis pada Toko Cahaya Ilmu.
                        </p>
                    </div>
                </div>


                <!-- DIAGRAM DECISION TREE -->
                <div class="tree-container">

                    <div class="tree-root">

                        <span class="tree-node-title">
                            [Root Node] Evaluasi:
                            Apakah Rasio Stok ≤ 0.60 ATAU
                            Stok ≤ 50% Stok Minimum?
                        </span>

                        <div class="tree-branch critical-branch">
                            <span class="branch-label">YA</span>
                            <span class="branch-arrow">→</span>
                            <span class="tree-result critical-result">[LEAF] KRITIS</span>

                            <small>
                                Stok sangat minim, bahaya kehilangan potensi penjualan,
                                prioritas tertinggi pengadaan.
                            </small>
                        </div>


                        <div class="tree-branch">

                            <span class="branch-label">TIDAK</span>

                            <span class="branch-arrow">→</span>

                            <div class="tree-inner">

                                <span class="tree-node-title">
                                    [Internal Node 2] Evaluasi:
                                    Apakah Rasio ≤ 1.15 ATAU Hari Ketahanan
                                    ≤ 14 Hari ATAU Stok ≤ Stok Minimum?
                                </span>

                                <div class="tree-branch warning-branch">
                                    <span class="branch-label">YA</span>
                                    <span class="branch-arrow">→</span>
                                    <span class="tree-result warning-result">[LEAF] MENIPIS</span>

                                    <small>
                                        Stok mendekati safety buffer,
                                        perlu memasukkan item ke rencana daftar pemesanan.
                                    </small>
                                </div>

                                <div class="tree-branch safe-branch">
                                    <span class="branch-label">TIDAK</span>
                                    <span class="branch-arrow">→</span>
                                    <span class="tree-result safe-result">[LEAF] AMAN</span>

                                    <small>
                                        Stok cukup untuk memenuhi kebutuhan operasional,
                                        tidak perlu pengadaan segera.
                                    </small>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- EVALUASI MODEL -->
                <div class="evaluation-grid">

                    <!-- CONFUSION MATRIX -->
                    <article class="evaluation-card matrix-card">

                        <div class="evaluation-heading">
                            <div>
                                <h3>Confusion Matrix (Data Uji Riil)</h3>
                                <p>Perbandingan kelas aktual dengan hasil prediksi model Decision Tree</p>
                            </div>

                            <span class="sample-badge">N = 22 Data Sampel</span>
                        </div>


                        <div class="matrix-responsive">

                            <table class="confusion-matrix">

                                <thead>
                                    <tr>
                                        <th>Aktual / Prediksi</th>
                                        <th>Pred. Aman</th>
                                        <th>Pred. Menipis</th>
                                        <th>Pred. Kritis</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <th>Aktual Aman</th>
                                        <td class="matrix-safe">8</td>
                                        <td>0</td>
                                        <td>0</td>
                                    </tr>

                                    <tr>
                                        <th>Aktual Menipis</th>
                                        <td>0</td>
                                        <td class="matrix-warning">7</td>
                                        <td>0</td>
                                    </tr>

                                    <tr>
                                        <th>Aktual Kritis</th>
                                        <td>0</td>
                                        <td>0</td>
                                        <td class="matrix-critical">7</td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </article>


                    <!-- METRIK PERFORMA -->
                    <article class="evaluation-card performance-card">

                        <div class="evaluation-heading">
                            <div>
                                <h3>Metrik Performa Model</h3>
                                <p>Hasil evaluasi model</p>
                            </div>
                        </div>


                        <div class="accuracy-box">
                            <div>
                                <span>Akurasi Keseluruhan</span>
                                <strong>100%</strong>
                            </div>

                            <span class="verified-label">Evaluasi Verifikasi</span>
                        </div>


                        <div class="metric-item">
                            <strong>Kategori Aman</strong>
                            <span>Precision 100% | Recall 100%</span>
                            <small>F1-Score: 100%</small>
                        </div>


                        <div class="metric-item">
                            <strong>Kategori Menipis</strong>
                            <span>Precision 100% | Recall 100%</span>
                            <small>F1-Score: 100%</small>
                        </div>


                        <div class="metric-item">
                            <strong>Kategori Kritis</strong>
                            <span>Precision 100% | Recall 100%</span>
                            <small>F1-Score: 100%</small>
                        </div>

                    </article>

                </div>


                <div class="architecture-footer">
                    <span>Informasi model klasifikasi persediaan Toko Cahaya Ilmu</span>
                    <span class="readonly-badge">Mode Baca Saja (Read-Only)</span>
                </div>

            </div>

        </section>

    </main>

</div>
<script src="../Javacrispy/Pemilik-toko/klasifikasi.js" defer></script>
</body>
</html>
