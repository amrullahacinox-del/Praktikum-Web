<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('staff-gudang');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasifikasi Stok - Staff Gudang | Cahaya Ilmu</title>
    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/staff-gudang/component.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/klasifikasi.css">
    <link rel="stylesheet" href="../css/staff-gudang/klasifikasi.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="staff-gudang"></script>
</head>
<body>
<div class="classification-layout">

    <!-- SIDEBAR (Staff Gudang) -->
    <aside class="inventory-sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <img src="../assets/images/logo-toko.png" alt="Logo Cahaya Ilmu">
            </div>
            <div>
                <h1>Cahaya Ilmu</h1>
                <p>Toko Alat Tulis</p>
            </div>
        </div>

        <div class="sidebar-role">
            <span>PERAN AKTIF</span>
            <span class="role-badge">Staff Gudang</span>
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
                <a href="klasifikasi.php" class="sidebar-link active" aria-current="page">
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
                    <img src="../assets/icons/user-round-check.svg" alt="">
                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Staff Gudang') ?> (Staff Gudang)</strong>
                        <small>@<?= e($_SESSION['username'] ?? '') ?></small>
                    </div>
                </div>
            </div>
        </header>

        <!-- JUDUL KLASIFIKASI -->
        <section class="classification-heading">
            <div class="heading-content">
                <span class="algorithm-label">ALGORITMA DECISION TREE</span>
                <h2>Klasifikasi Tingkat Stok Barang</h2>
                <p>
                    Sistem menganalisis Stok Saat Ini, Stok Minimum,
                    dan Laju Penjualan untuk menentukan kategori
                    Aman, Menipis, atau Kritis
                </p>
            </div>
            <input type="checkbox" id="run-classification" class="state-toggle">
            <label for="run-classification" class="run-button">
                <img src="../assets/icons/play.svg" alt="">
                Jalankan Klasifikasi
            </label>
        </section>

        <!-- NOTIFIKASI BERHASIL -->
        <div class="success-notification" hidden>
            <img src="../assets/icons/circle-check.svg" alt="Berhasil">
            <span>Belum ada klasifikasi yang dijalankan.</span>
        </div>

        <!-- RINGKASAN KLASIFIKASI -->
        <section class="summary-cards">
            <article class="summary-card safe-card">
                <div class="summary-information">
                    <span>Kategori Aman</span>
                    <h3>0 Barang</h3>
                    <small>Rasio stok di atas batas aman operasional</small>
                </div>
                <div class="summary-icon">
                    <img src="../assets/icons/shield-check.svg" alt="">
                </div>
            </article>

            <article class="summary-card warning-card">
                <div class="summary-information">
                    <span>Kategori Menipis</span>
                    <h3>0 Barang</h3>
                    <small>Stok mendekati batas aman atau hari persediaan ≤ 14 hari</small>
                </div>
                <div class="summary-icon">
                    <img src="../assets/icons/circle-exclamation-point.svg" alt="">
                </div>
            </article>

            <article class="summary-card critical-card">
                <div class="summary-information">
                    <span>Kategori Kritis</span>
                    <h3>0 Barang</h3>
                    <small>Rasio stok ≤ 0,60 atau stok ≤ 50% minimum</small>
                </div>
                <div class="summary-icon">
                    <img src="../assets/icons/triangle-exclamation-point.svg" alt="">
                </div>
            </article>
        </section>

        <!-- TAB NAVIGASI -->
        <section class="classification-tabs">
            <input type="radio" name="classification-tab" id="tab-table" checked>
            <input type="radio" name="classification-tab" id="tab-architecture">

            <div class="tab-navigation">
                <label for="tab-table" class="tab-label table-label">
                    <img src="../assets/icons/table.svg" alt="">
                    Tabel Hasil Klasifikasi (0)
                </label>
                <label for="tab-architecture" class="tab-label architecture-label">
                    <img src="../assets/icons/cpu.svg" alt="">
                    Arsitektur & Evaluasi Model Decision Tree
                </label>
            </div>

            <!-- TAB 1: TABEL KLASIFIKASI -->
            <div class="tab-panel table-panel">
                <div class="panel-heading">
                    <h3>Daftar Hasil Keputusan Pohon Klasifikasi</h3>
                    <p>Klik baris tabel untuk melihat jalur pohon keputusan (decision path rule) untuk setiap barang</p>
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
                            <!-- Data klasifikasi diisi dari MySQL melalui API. -->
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
                            <p>Struktur pohon keputusan terprogram untuk mengklasifikasi stok alat tulis pada Toko Cahaya Ilmu.</p>
                        </div>
                    </div>

                    <!-- DIAGRAM DECISION TREE -->
                    <div class="tree-container">
                        <div class="tree-box">
                            <div class="tree-root">
                                <strong>[Root Node]</strong>
                                Evaluasi: Apakah Rasio Stok ≤ 0.60 ATAU Stok ≤ 50% Stok Minimum?
                            </div>
                            <div class="tree-branch critical-branch">
                                <div class="branch-condition">
                                    <span>YA</span>
                                    <strong>[LEAF] KRITIS</strong>
                                </div>
                                <p>(Stok sangat minim, bahaya kehilangan potensi penjualan toko, prioritas tertinggi restock)</p>
                            </div>
                            <div class="tree-branch warning-branch">
                                <div class="branch-condition">
                                    <span>TIDAK → [Internal Node 2]</span>
                                    Evaluasi: Apakah Rasio ≤ 1.15 ATAU Hari Ketahanan ≤ 14 Hari ATAU Stok ≤ Stok Minimum?
                                </div>
                                <div class="branch-child">
                                    <div class="branch-condition">
                                        <span>YA</span>
                                        <strong>[LEAF] MENIPIS</strong>
                                    </div>
                                    <p>(Stok mendekati safety buffer, perlu memasukkan item ke rencana daftar pemesanan)</p>
                                </div>
                                <div class="branch-child safe-branch">
                                    <div class="branch-condition">
                                        <span>TIDAK</span>
                                        <strong>[LEAF] AMAN</strong>
                                    </div>
                                    <p>(Stok cukup aman untuk operasional, tidak perlu pengadaan segera)</p>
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
                                    <h3>Confusion Matrix (Data Uji Riil)</h3>
                                    <p>Perbandingan kelas aktual dengan hasil prediksi model Decision Tree</p>
                                </div>
                                <span class="sample-badge">N = —</span>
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
                                            <td>0</td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <th>Aktual Menipis</th>
                                            <td>0</td>
                                            <td class="matrix-warning">—</td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <th>Aktual Kritis</th>
                                            <td>0</td>
                                            <td>0</td>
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
                                <strong>—</strong>
                            </div>
                            <div class="performance-item">
                                <strong>Kategori Aman</strong>
                                <span>Precision — | Recall —</span>
                                <small>F1-Score: —</small>
                            </div>
                            <div class="performance-item">
                                <strong>Kategori Menipis</strong>
                                <span>Precision — | Recall —</span>
                                <small>F1-Score: —</small>
                            </div>
                            <div class="performance-item">
                                <strong>Kategori Kritis</strong>
                                <span>Precision — | Recall —</span>
                                <small>F1-Score: —</small>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </main>
</div>

<!-- Script Staff Gudang Klasifikasi -->
<script src="../Javacrispy/Staf-gudang/klasifikasi.js"  defer></script>

</body>
</html>