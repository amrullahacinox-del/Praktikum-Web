<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('staff-gudang');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | Cahaya Ilmu</title>
    <link rel="stylesheet" href="../css/staff-gudang/pengaturan.css">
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
                <a href="laporan.php" class="menu-item">
                    <img src="../assets/icons/file-spreadsheet.svg" alt="">
                    <span>Laporan Persediaan</span>
                </a>
                <a href="pengaturan.php" class="menu-item active">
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
                <h1>Pengaturan Akun & Toko</h1>
                <p>Informasi profil pengguna dan konfigurasi toko</p>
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

        <!-- SECTION HEADER -->
        <section class="section-header">
            <h2>Pengaturan Akun & Sistem</h2>
            <p>Kelola informasi profil, kata sandi, dan data operasional Toko Alat Tulis Cahaya Ilmu</p>
        </section>

        <!-- CARDS GRID -->
        <section class="cards-grid">

            <!-- CARD 1: PROFIL PENGGUNA -->
            <div class="info-card">
                <div class="card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <span>Profil Pengguna Aktif</span>
                </div>

                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Nama Lengkap:</span>
                        <span class="info-value"><strong id="settingFullname"><?= e($_SESSION['fullname'] ?? 'Staff Gudang') ?></strong></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Username:</span>
                        <span class="info-value" id="settingUsername">@<?= e($_SESSION['username'] ?? '') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Hak Akses (Role):</span>
                        <span class="badge badge-role" id="settingRole">Staff Gudang</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status Akun:</span>
                        <span class="badge badge-status" id="settingStatus">Memuat...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Terdaftar sejak:</span>
                        <span class="info-value" id="settingRegisteredAt">Memuat...</span>
                    </div>
                </div>
            </div>

            <!-- CARD 2: INFORMASI TOKO -->
            <div class="info-card">
                <div class="card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <span>Informasi Toko</span>
                </div>

                <div class="info-list">
                    <div class="info-item">
                        <span class="info-label">Nama Usaha:</span>
                        <span class="info-value"><strong id="settingStoreName">Memuat...</strong></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Alamat Operasional:</span>
                        <span class="info-value" id="settingStoreAddress">Memuat...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kontak & Telepon:</span>
                        <span class="info-value" id="settingStoreContact">Memuat...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jam Operasional:</span>
                        <span class="info-value" id="settingStoreHours">Memuat...</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Modul Decision Tree</span>
                    </div>
                </div>
            </div>

        </section>

        <!-- CARD 3: UBAH KATA SANDI -->
        <section class="password-section">
            <div class="info-card password-card">
                <div class="card-title">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <span>Ubah Kata Sandi (Password)</span>
                </div>

                <form id="passwordForm" class="password-form">
                    <div class="form-group">
                        <label for="passwordSaatIni">Password Saat Ini</label>
                        <input type="password" id="passwordSaatIni" placeholder="Masukkan password saat ini" autocomplete="current-password" required>
                    </div>
                    <div class="form-group">
                        <label for="passwordBaru">Password Baru</label>
                        <input type="password" id="passwordBaru" placeholder="Minimal 6 karakter" autocomplete="new-password" required>
                    </div>

                    <div class="form-group">
                        <label for="konfirmasiPassword">Konfirmasi Password Baru</label>
                        <input type="password" id="konfirmasiPassword" placeholder="Ulangi password baru" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn-save">Simpan Password Baru</button>
                </form>
            </div>
        </section>

    </main>
</div>

<script src="../Javacrispy/Staf-gudang/pengaturan.js" defer></script>
</body>
</html>
