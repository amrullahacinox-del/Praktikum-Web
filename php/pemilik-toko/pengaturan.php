<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('pemilik-toko');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Akun & Toko | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/pemilik-toko/pengaturan.css">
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

                <a href="pengaturan.php" class="sidebar-link active">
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
    <main class="settings-content">


        <!-- HEADER -->
        <header class="settings-header">

            <div>
                <h1>Pengaturan Akun & Toko</h1>
                <p>Informasi profil pengguna dan konfigurasi toko</p>
            </div>


            <div class="settings-header-actions">

                <div class="settings-admin">

                    <img src="../assets/icons/shield-check.svg" alt="">

                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Pemilik Toko') ?></strong>
                        <small>@<?= e($_SESSION['username'] ?? '') ?></small>
                    </div>

                </div>

            </div>

        </header>


        <!-- JUDUL HALAMAN -->
        <section class="settings-intro">

            <h2>Pengaturan Akun & Sistem</h2>

            <p>
                Kelola informasi profil, kata sandi, dan data operasional
                Toko Alat Tulis Cahaya Ilmu
            </p>

        </section>


        <!-- INFORMASI PROFIL DAN TOKO -->
        <section class="settings-information">


            <!-- PROFIL PENGGUNA -->
            <article class="settings-card profile-card">

                <div class="settings-card-heading">

                    <img src="../assets/icons/shield-check.svg" alt="">

                    <h3>Profil Pengguna Aktif</h3>

                </div>


                <div class="settings-card-body">

                    <div class="profile-item">
                        <span>Nama Lengkap:</span>
                        <strong><?= e($_SESSION['fullname'] ?? 'Pemilik Toko') ?></strong>
                    </div>


                    <div class="profile-item">
                        <span>Username:</span>
                        <strong>@<?= e($_SESSION['username'] ?? '') ?></strong>
                    </div>


                    <div class="profile-item">
                        <span>Hak Akses (Role):</span>

                        <strong class="profile-tag">
                            Pemilik Toko
                        </strong>
                    </div>


                    <div class="profile-item">
                        <span>Status Akun:</span>

                        <strong class="profile-tag">
                            Aktif &amp; Terverifikasi
                        </strong>
                    </div>


                    <div class="profile-registered">
                        Terdaftar sejak: 1 Januari 2026
                    </div>

                </div>

            </article>


            <!-- INFORMASI TOKO -->
            <article class="settings-card store-card">

                <div class="settings-card-heading">

                    <img src="../assets/icons/storee.svg" alt="">

                    <h3>Informasi Toko</h3>

                </div>


                <div class="settings-card-body">

                    <div class="store-item">
                        <span>Nama Usaha:</span>

                        <strong>
                            Toko Alat Tulis Cahaya Ilmu
                        </strong>
                    </div>


                    <div class="store-item">
                        <span>Alamat Operasional:</span>

                        <strong>
                            Jl. Pendidikan Raya No. 45, Kompleks Ruko Sentra
                        </strong>
                    </div>


                    <div class="store-item">
                        <span>Kontak &amp; Telepon:</span>

                        <strong>
                            (021) 8876-5432 / WhatsApp: 082299001263
                        </strong>
                    </div>


                    <div class="store-item">
                        <span>Jam Operasional:</span>

                        <strong>
                            Senin - Sabtu, 08.00 - 21.00 WIB
                        </strong>
                    </div>


                    <div class="store-module">
                        Modul: <strong>Decision Tree</strong>
                    </div>

                </div>

            </article>

        </section>


        <!-- UBAH PASSWORD -->
        <section class="password-section">

            <article class="settings-card password-card">

                <div class="settings-card-heading">

                    <img src="../assets/icons/key-round.svg" alt="">

                    <h3>Ubah Kata Sandi (Password)</h3>

                </div>


                <div class="settings-card-body">

                    <form class="password-form" id="passwordForm">

                        <div class="password-field">

                            <label for="current-password">Password Saat Ini</label>

                            <input type="password" id="current-password" name="current-password" placeholder="Masukkan password saat ini" required autocomplete="current-password">

                        </div>

                        <div class="password-field">

                            <label for="new-password">
                                Password Baru
                            </label>

                            <input
                                type="password"
                                id="new-password"
                                name="new-password"
                                placeholder="Minimal 6 karakter"
                                minlength="6"
                                required
                            >

                        </div>


                        <div class="password-field">

                            <label for="confirm-password">
                                Konfirmasi Password Baru
                            </label>

                            <input
                                type="password"
                                id="confirm-password"
                                name="confirm-password"
                                placeholder="Ulangi password baru"
                                minlength="6"
                                required
                            >

                        </div>


                        <button type="submit" class="btn-save-password">
                            Simpan Password Baru
                        </button>

                        <p id="password-message" class="password-message"></p>

                    </form>

                </div>

            </article>

        </section>


    </main>

</div>


<!-- VALIDASI PASSWORD -->
<script src="../Javacrispy/Pemilik-toko/pengaturan.js" defer></script>
</body>
</html>
