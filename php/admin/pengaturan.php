<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun & Toko | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/pengaturan.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="admin"></script>
</head>

<body>

<div class="inventory-page">

    <!-- SIDEBAR: PERTAHANKAN DESAIN BERSAMA -->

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

                <a href="pengaturan.php" class="sidebar-link active">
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

    <main class="settings-content">

        <!-- HEADER -->

        <header class="settings-header">

            <div class="settings-header-title">
                <h1>Pengaturan Akun & Toko</h1>
                <p>Informasi profil pengguna dan konfigurasi toko</p>
            </div>

            <div class="settings-header-actions">

                <a href="manajemen-pengguna.php" class="settings-notification">
                    <img src="../assets/icons/bell.svg" alt="Notifikasi">
                    <span class="notification-dot"></span>
                </a>

                <div class="settings-admin">

                    <img src="../assets/icons/shield-check.svg" alt="">

                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Administrator Toko') ?></strong>
                        <small>@<?= e($_SESSION['username'] ?? 'admin') ?></small>
                    </div>

                </div>

            </div>

        </header>


        <!-- INTRODUCTION -->

        <section class="settings-intro">

            <h2>Pengaturan Akun & Sistem</h2>

            <p>
                Kelola informasi profil, kata sandi, dan data operasional
                Toko Alat Tulis Cahaya Ilmu
            </p>

        </section>


        <!-- INFORMATION CARDS -->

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
                        <strong id="profile-fullname"><?= e($_SESSION['fullname'] ?? 'Administrator Toko') ?></strong>
                    </div>

                    <div class="profile-item">
                        <span>Username:</span>
                        <strong id="profile-username">@<?= e($_SESSION['username'] ?? 'admin') ?></strong>
                    </div>

                    <div class="profile-item">
                        <span>Hak Akses (Role):</span>
                        <strong class="profile-tag" id="profile-role">
                            Administrator Sistem
                        </strong>
                    </div>

                    <div class="profile-item">
                        <span>Status Akun:</span>
                        <strong class="profile-tag" id="profile-status">
                            Aktif &amp; Terverifikasi
                        </strong>
                    </div>

                    <div class="profile-registered" id="profile-registered">
                        Terdaftar sejak: -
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
                        <strong id="store-name">Toko Alat Tulis Cahaya Ilmu</strong>
                    </div>

                    <div class="store-item">
                        <span>Alamat Operasional:</span>
                        <strong id="store-address">-</strong>
                    </div>

                    <div class="store-item">
                        <span>Kontak &amp; Telepon:</span>
                        <strong id="store-contact">-</strong>
                    </div>

                    <div class="store-item">
                        <span>Jam Operasional:</span>
                        <strong id="store-hours">-</strong>
                    </div>

                    <div class="store-module">
                        Modul: <strong>Decision Tree</strong>
                    </div>

                    <form id="storeSettingsForm" class="store-settings-form">
                        <div class="store-settings-heading">
                            <strong>Kelola Informasi Toko</strong>
                            <span>Informasi ini akan ditampilkan pada akun Staff Gudang dan Pemilik Toko.</span>
                        </div>

                        <div class="store-settings-grid">
                            <div class="store-settings-field store-settings-field-full">
                                <label for="store-edit-name">Nama Usaha</label>
                                <input type="text" id="store-edit-name" name="store_name" maxlength="150" required>
                            </div>

                            <div class="store-settings-field store-settings-field-full">
                                <label for="store-edit-address">Alamat Operasional</label>
                                <textarea id="store-edit-address" name="operational_address" maxlength="255" rows="2" placeholder="Masukkan alamat toko"></textarea>
                            </div>

                            <div class="store-settings-field">
                                <label for="store-edit-phone">Nomor Telepon</label>
                                <input type="text" id="store-edit-phone" name="phone" maxlength="30" placeholder="Contoh: 081234567890">
                            </div>

                            <div class="store-settings-field">
                                <label for="store-edit-whatsapp">Nomor WhatsApp</label>
                                <input type="text" id="store-edit-whatsapp" name="whatsapp" maxlength="30" placeholder="Contoh: 081234567890">
                            </div>

                            <div class="store-settings-field store-settings-field-full">
                                <label for="store-edit-hours">Jam Operasional</label>
                                <input type="text" id="store-edit-hours" name="operating_hours" maxlength="150" placeholder="Contoh: Senin–Sabtu, 08.00–17.00 WIB">
                            </div>
                        </div>

                        <button type="submit" class="btn-save-store">Simpan Informasi Toko</button>
                    </form>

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

                    <form class="password-form" action="#" method="post">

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

                    </form>

                </div>

            </article>

        </section>

    </main>

</div>

<script src="../Javacrispy/AdminJS/pengaturan-db.js" defer></script>
<script src="../Javacrispy/AdminJS/admin-common.js" defer></script>
</body>
</html>
