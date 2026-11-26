<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('staff-gudang');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Persediaan | Cahaya Ilmu</title>
    
    <link rel="stylesheet" href="../css/staff-gudang/laporan.css">
    <link rel="stylesheet" href="../css/global.css">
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
                <a href="data-barang.php" class="menu-item">
                    <img src="../assets/icons/package.svg" alt="">
                    <span>Data Barang</span>
                </a>
                <a href="klasifikasi.php" class="menu-item">
                    <img src="../assets/icons/git-branch.svg" alt="">
                    <span>Klasifikasi Stok</span>
                </a>
                <a href="laporan.php" class="menu-item active">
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
                <h1>Laporan Persediaan</h1>
                <p>Rekapitulasi stok barang dan cetak laporan resmi</p>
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

        <!-- LAPORAN RESMI BADGE -->
        <div class="laporan-badge">Laporan Resmi</div>

        <!-- LAPORAN HEADER -->
        <section class="laporan-header">
            <div>
                <h2>Laporan Status Persediaan Barang</h2>
                <p>Rekapitulasi lengkap stok fisik, status klasifikasi Decision Tree, dan estimasi nilai aset toko</p>
            </div>
            <button class="btn-cetak" id="btnCetak">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                Cetak Laporan Persediaan
            </button>
        </section>

        <!-- SUMMARY CARDS -->
        <section class="summary-cards">
            <div class="summary-card">
                <div class="card-label">Total Barang</div>
                <div class="card-number" id="reportTotal">0</div>
                <div class="card-desc">seluruh persediaan</div>
            </div>
            <div class="summary-card safe-card">
                <div class="card-label">Stok Aman</div>
                <div class="card-number" id="reportSafe">0</div>
                <div class="card-desc">mencukupi</div>
            </div>
            <div class="summary-card warning-card">
                <div class="card-label">Stok Menipis</div>
                <div class="card-number" id="reportWarning">0</div>
                <div class="card-desc">perlu di pantau</div>
            </div>
            <div class="summary-card critical-card">
                <div class="card-label">Stok Kritis</div>
                <div class="card-number" id="reportCritical">0</div>
                <div class="card-desc">perlu tindakan segera</div>
            </div>
        </section>

        <!-- REPORT BOX -->
        <section class="report-box">
            
            <!-- REPORT HEADER -->
            <div class="report-header">
                <div class="header-left">
                    <div class="store-icon">
                        <img src="../assets/icons/store.svg" alt="">
                    </div>
                    <div class="header-info">
                        <h3 id="reportStoreName">TOKO ALAT TULIS CAHAYA ILMU</h3>
                        <p class="address" id="reportStoreAddress">Alamat dan kontak toko belum diatur.</p>
                        <p class="subtitle">Laporan Persediaan Barang & Hasil Klasifikasi Algoritma Decision Tree</p>
                    </div>
                </div>
                <div class="header-right">
                    <div class="date-label">Tanggal Dokumen:</div>
                    <div class="date-value" id="reportDate">Memuat tanggal...</div>
                    <div class="version">Dibuat dari sistem v2.0</div>
                </div>
            </div>

            <!-- REPORT TABLE -->
            <div class="table-wrapper">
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
                    <tbody id="reportTableBody">
                        <!-- Diisi oleh JavaScript -->
                    </tbody>
                    <tfoot id="reportTableFoot">
                        <!-- Muncul setelah klik Cetak -->
                    </tfoot>
                </table>
            </div>

            <!-- SIGNATURE SECTION (Muncul setelah klik Cetak) -->
            <div class="signature-section" id="signatureSection" style="display: none;">
                <div class="signature-box">
                    <div class="signature-title">Dibuat & Diverifikasi Oleh,</div>
                    <div class="signature-role">Staff Gudang & Logistik</div>
                    <div class="signature-name"><?= e($_SESSION['fullname'] ?? 'Staff Gudang') ?></div>
                    <div class="signature-position">Kepala Staff Gudang Toko Cahaya Ilmu</div>
                </div>
                <div class="signature-box">
                    <div class="signature-title">Mengetahui & Menyetujui,</div>
                    <div class="signature-role">Pemilik Toko</div>
                    <div class="signature-name">________________</div>
                    <div class="signature-position">Pemilik Toko Alat Tulis Cahaya Ilmu</div>
                </div>
            </div>

        </section>

    </main>
</div>
<script src="../Javacrispy/Staf-gudang/laporan.js" defer></script>
</body>
</html>