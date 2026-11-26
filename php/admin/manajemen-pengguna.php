<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/manajemen-pengguna.css">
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

                <a href="laporan.php" class="sidebar-link">
                    <img
                        src="../assets/icons/file-spreadsheet.svg"
                        alt=""
                    >
                    <span>Laporan Persediaan</span>
                </a>

                <a href="manajemen-pengguna.php" class="sidebar-link active">
                    <img
                        src="../assets/icons/users-round.svg"
                        alt=""
                    >
                    <span>Manajemen Pengguna</span>
                    <span class="menu-notification" id="menu-notification-count" aria-label="Jumlah pendaftaran menunggu" hidden></span>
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
    <main class="management-content">

        <!-- HEADER -->
        <header class="management-header">

            <div class="page-heading">
                <h1>Manajemen Pengguna</h1>
                <p>Persetujuan pendaftaran akun dan penetapan hak akses</p>
            </div>

            <div class="header-actions">

                <a href="#pending-users" class="notification-icon">
                    <img src="../assets/icons/bell.svg" alt="">
                    <span id="header-notification-count"></span>
                </a>

                <div class="admin-profile">
                    <img src="../assets/icons/shield-check.svg" alt="">

                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Administrator Toko') ?></strong>
                        <small>@<?= e($_SESSION['username'] ?? 'admin') ?></small>
                    </div>
                </div>

            </div>

        </header>


        <!-- SECTION PENGGUNA -->
        <section class="management-section">

            <div class="section-heading">

                <div>
                    <h2>Manajemen Pengguna Sistem</h2>
                    <p>
                        Kelola persetujuan akun registrasi baru dan hak akses
                        staf operasional
                    </p>
                </div>

                    <a href="#add-user" class="btn-add-user">
                        <img src="../assets/icons/user-round-plus.svg"
                            alt=""
                            class="add-user-icon">

                        Tambah Pengguna Langsung
                    </a>

            </div>


            <!-- PERMINTAAN PENDAFTARAN -->
            <div class="management-card pending-card" id="pending-users">

                <div class="card-heading">

                    <img src="../assets/icons/shield-exclamation-point.svg"
                         alt="">

                    <div>
                        <h3 id="pending-count">
                            Permintaan Pendaftaran Pending (2)
                        </h3>

                        <p>
                            Pengguna berikut telah mendaftar dan membutuhkan
                            verifikasi serta penetapan hak akses sebelum dapat masuk.
                        </p>
                    </div>

                </div>

                <div class="table-wrapper">

                    <table class="management-table pending-table">

                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Role Diajukan</th>
                                <th>Waktu Daftar</th>
                                <th>Aksi Verifikasi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr data-user-key="isa">
                                <td><strong>Isa</strong></td>
                                <td>@issabeyl</td>

                                <td>
                                    <span class="role-label">Staff Gudang</span>
                                </td>

                                <td>21 Okt 2026</td>

                                <td>
                                    <div class="verification-actions">

                                        <a href="#review-isa"
                                           class="btn-approve">
                                            ✓ Periksa &amp; Setujui
                                        </a>

                                        <button type="button"
                                                class="btn-reject"
                                                data-reject-user="isa">
                                            <img src="../assets/icons/x.svg" alt="">
                                            Tolak
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <tr data-user-key="dina">
                                <td><strong>Dina Lestari</strong></td>
                                <td>@dina_pending</td>

                                <td>
                                    <span class="role-label">Staff Gudang</span>
                                </td>

                                <td>20 Okt 2026</td>

                                <td>
                                    <div class="verification-actions">

                                        <a href="#review-dina"
                                           class="btn-approve">
                                            ✓ Periksa &amp; Setujui
                                        </a>

                                        <button type="button"
                                                class="btn-reject"
                                                data-reject-user="dina">
                                            <img src="../assets/icons/x.svg" alt="">
                                            Tolak
                                        </button>

                                    </div>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>


        <div class="management-divider"></div>


        <!-- DAFTAR PENGGUNA -->
        <section class="management-section">

            <div class="active-heading">
                <img src="../assets/icons/users-round.svg" alt="">
                <h2>Daftar Pengguna Aktif &amp; Terdaftar</h2>
            </div>

            <div class="management-card users-card">

                <div class="table-wrapper">

                    <table class="management-table users-table">

                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th>Role Ditetapkan</th>
                                <th>Status</th>
                                <th>Aksi Manajemen</th>
                            </tr>
                        </thead>

                        <tbody>

                            <!-- ADMINISTRATOR -->
                            <tr>
                                <td>
                                    <strong>administrator</strong>
                                    <span class="owner-tag">(anda)</span>
                                </td>

                                <td>@admin</td>
                                <td>Administrator</td>

                                <td>
                                    <span class="status-badge status-active">
                                        <span></span> Aktif
                                    </span>
                                </td>

                                <td>
                                    <span class="protected-label">-</span>
                                </td>
                            </tr>


                            <!-- STAFF GUDANG -->
                            <tr data-active-user="budi">
                                <td>
                                    <strong>budi santoso</strong>
                                    <small>(staff gudang)</small>
                                </td>

                                <td>@budi_gudang</td>
                                <td>Staff Gudang</td>

                                <td>
                                    <span class="status-badge status-active">
                                        <span></span> Aktif
                                    </span>
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn-deactivate"
                                            data-toggle-user="budi">
                                        Nonaktifkan
                                    </button>
                                </td>
                            </tr>


                            <!-- PEMILIK TOKO -->
                            <tr data-active-user="owner">
                                <td>
                                    <strong>H. cahaya pratama</strong>
                                    <small>(pemilik toko)</small>
                                </td>

                                <td>@pak_cahaya</td>
                                <td>Pemilik Toko</td>

                                <td>
                                    <span class="status-badge status-active">
                                        <span></span> Aktif
                                    </span>
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn-deactivate"
                                            data-toggle-user="owner">
                                        Nonaktifkan
                                    </button>
                                </td>
                            </tr>


                            <!-- ISA -->
                            <tr data-user-key="isa">
                                <td><strong>Isa</strong></td>
                                <td>@issabeyl</td>
                                <td>Staff Gudang</td>

                                <td>
                                    <span class="status-badge status-pending">
                                        <span></span> Pending
                                    </span>
                                </td>

                                <td>
                                    <a href="#review-isa" class="btn-review">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>


                            <!-- DINA -->
                            <tr data-user-key="dina">
                                <td><strong>Dina Lestari</strong></td>
                                <td>@dina_pending</td>
                                <td>Staff Gudang</td>

                                <td>
                                    <span class="status-badge status-pending">
                                        <span></span> Pending
                                    </span>
                                </td>

                                <td>
                                    <a href="#review-dina" class="btn-review">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>


<!-- ==========================================
     POPUP TAMBAH PENGGUNA
=========================================== -->

<div class="modal-overlay" id="add-user">

    <div class="modal-card add-user-modal">

        <a href="#" class="modal-close">&times;</a>

        <h2>Tambah Pengguna Baru</h2>

        <p class="modal-description">
            Hanya Administrator yang berhak membuat akun aktif secara langsung
            tanpa melalui pendaftaran publik.
        </p>

        <form id="add-user-form">

            <div class="form-group">
                <label for="new-name">Nama Lengkap</label>
                <input type="text" id="new-name"
                       placeholder="Contoh: Ahmad Fadilah" required>
            </div>

            <div class="form-group">
                <label for="new-username">Username</label>
                <input type="text" id="new-username"
                       placeholder="Contoh: ahmad_gudang" required>
            </div>

            <div class="form-group">
                <label for="new-password">Password</label>
                <input type="password" id="new-password"
                       placeholder="Minimal 6 karakter"
                       minlength="6" required>
            </div>

            <div class="form-group">
                <label for="new-role">Role Pengguna</label>
                <select id="new-role">
                    <option value="Staff Gudang">Staff Gudang</option>
                    <option value="Pemilik Toko">Pemilik Toko</option>
                </select>
            </div>

            <div class="modal-actions">
                <a href="#" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">
                    Simpan Pengguna
                </button>
            </div>

        </form>

    </div>

</div>


<!-- ==========================================
     POPUP PERSETUJUAN ISA
=========================================== -->

<div class="modal-overlay" id="review-isa">

    <div class="modal-card review-modal">

        <a href="#" class="modal-close">&times;</a>

        <h2>Persetujuan Akun Pengguna</h2>

        <p class="modal-description">
            Tentukan role akhir untuk pengguna Isa (@issabeyl).
        </p>

        <div class="user-information">
            <p>Nama: <strong>Isa</strong></p>
            <p>Username: @issabeyl</p>
            <p>Role yang Diajukan: <strong>Staff Gudang</strong></p>
        </div>

        <strong class="role-selection-title">Tetapkan Role Akhir:</strong>

        <form class="approval-form" data-approve-user="isa">

            <div class="role-options">

                <label class="role-option">
                    <input type="radio" name="role-isa"
                           value="Staff Gudang" checked>
                    <span>
                        <strong>Staff Gudang</strong>
                        <small>Operasional stok &amp; klasifikasi</small>
                    </span>
                </label>

                <label class="role-option">
                    <input type="radio" name="role-isa"
                           value="Pemilik Toko">
                    <span>
                        <strong>Pemilik Toko</strong>
                        <small>Hak akses baca &amp; cetak laporan</small>
                    </span>
                </label>

            </div>

            <div class="modal-actions">
                <a href="#" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">
                    Setujui Akun Ini
                </button>
            </div>

        </form>

    </div>

</div>


<!-- ==========================================
     POPUP PERSETUJUAN DINA
=========================================== -->

<div class="modal-overlay" id="review-dina">

    <div class="modal-card review-modal">

        <a href="#" class="modal-close">&times;</a>

        <h2>Persetujuan Akun Pengguna</h2>

        <p class="modal-description">
            Tentukan role akhir untuk pengguna Dina Lestari (@dina_pending).
        </p>

        <div class="user-information">
            <p>Nama: <strong>Dina Lestari</strong></p>
            <p>Username: @dina_pending</p>
            <p>Role yang Diajukan: <strong>Staff Gudang</strong></p>
        </div>

        <strong class="role-selection-title">Tetapkan Role Akhir:</strong>

        <form class="approval-form" data-approve-user="dina">

            <div class="role-options">

                <label class="role-option">
                    <input type="radio" name="role-dina"
                           value="Staff Gudang" checked>
                    <span>
                        <strong>Staff Gudang</strong>
                        <small>Operasional stok &amp; klasifikasi</small>
                    </span>
                </label>

                <label class="role-option">
                    <input type="radio" name="role-dina"
                           value="Pemilik Toko">
                    <span>
                        <strong>Pemilik Toko</strong>
                        <small>Hak akses baca &amp; cetak laporan</small>
                    </span>
                </label>

            </div>

            <div class="modal-actions">
                <a href="#" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-save">
                    Setujui Akun Ini
                </button>
            </div>

        </form>

    </div>

</div>

<script src="../Javacrispy/AdminJS/manajemen-pengguna.js" defer></script>

<script src="../Javacrispy/AdminJS/admin-common.js" defer></script>
</body>
</html>
