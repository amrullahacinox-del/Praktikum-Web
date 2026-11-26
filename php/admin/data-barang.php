<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Persediaan Barang | Cahaya Ilmu</title>

    <link rel="stylesheet" href="../css/global.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/data-barang.css">
    <script src="../Javacrispy/authJS/auth-core.js" data-ci-role="admin"></script>
</head>
<body>

<div class="inventory-page">

    <!-- KONTROL FILTER CSS -->
    <input type="radio" name="status" id="filter-all" checked>

    <!-- KONTROL POPUP CSS -->
    <input type="radio" name="popup" id="popup-none" checked>
    <input type="radio" name="popup" id="popup-tambah">
    <input type="radio" name="popup" id="popup-update">
    <input type="radio" name="popup" id="popup-edit">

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

                <a href="data-barang.php" class="sidebar-link active">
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

    <!-- KONTEN UTAMA -->
    <main class="inventory-content">

        <header class="inventory-header">

            <div>
                <h2>Data Persediaan Barang</h2>
                <p>
                    Katalog stok, batas minimum,
                    dan rekam penjualan
                </p>
            </div>

            <div class="header-actions">

                <button
                    class="notification-button"
                    type="button"
                >
                    <img
                        src="../assets/icons/bell.svg"
                        alt=""
                    >
                    <span class="notification-dot"></span>
                </button>

                <div class="admin-profile">
                    <img
                        src="../assets/icons/shield-check.svg"
                        alt=""
                    >

                    <div>
                        <strong><?= e($_SESSION['fullname'] ?? 'Administrator Toko') ?></strong>
                        <small>@<?= e($_SESSION['username'] ?? 'admin') ?></small>
                    </div>
                </div>

            </div>

        </header>

        <section class="inventory-section">

            <div class="inventory-section-heading">

                <div>
                    <h2>Katalog Data Persediaan Barang</h2>
                    <p>
                        Daftar seluruh item alat tulis beserta informasi
                        stok fisik, batas minimum, dan status klasifikasi
                    </p>
                </div>

                <label for="popup-tambah" class="add-item-button">
                    + Tambah Barang Baru
                </label>

            </div>

            <!-- PENCARIAN DAN FILTER -->
            <div class="inventory-toolbar">

                <div class="search-form">
                    <img
                        src="../assets/icons/search.svg"
                        alt=""
                    >

                    <input
                        type="search"
                        placeholder=""
                        aria-label="Cari barang atau kode"
                    >
                </div>

                <div class="status-filter">
                    <span>Status:</span>

                    <label
                        for="filter-all"
                        class="filter-option filter-all"
                    >
                        Semua
                    </label>
                </div>

            </div>

            <!-- TABEL DATA BARANG -->
            <div class="inventory-table-wrapper">

                <table class="inventory-table">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Min</th>
                            <th>Penjualan / Bln</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <!-- BARANG 1 -->
                        <tr class="safe-row">
                            <td>BRG-001</td>

                            <td class="item-name">
                                <strong>Buku Tulis Kiky 38 Lembar</strong>
                                <small>Rp 4.500</small>
                            </td>

                            <td>Buku &amp; Kertas</td>
                            <td><strong>140</strong> Pcs</td>
                            <td>50 Pcs</td>
                            <td>80 Pcs</td>

                            <td>
                                <span class="stock-badge badge-safe">
                                    ● Aman
                                </span>
                            </td>

                            <!-- PERBAIKAN IKON BARIS PERTAMA -->
                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                    aria-label="Hapus barang"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 2 -->
                        <tr class="safe-row">
                            <td>BRG-002</td>

                            <td class="item-name">
                                <strong>
                                    Buku Tulis Sinar Dunia 58 Lembar
                                </strong>
                                <small>Rp 6.000</small>
                            </td>

                            <td>Buku &amp; Kertas</td>
                            <td><strong>110</strong> Pcs</td>
                            <td>45 Pcs</td>
                            <td>65 Pcs</td>

                            <td>
                                <span class="stock-badge badge-safe">
                                    ● Aman
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 3 -->
                        <tr class="warning-row">
                            <td>BRG-003</td>

                            <td class="item-name">
                                <strong>
                                    Kertas HVS A4 Sinar Dunia 75gr
                                </strong>
                                <small>Rp 48.000</small>
                            </td>

                            <td>Buku &amp; Kertas</td>
                            <td><strong>34</strong> Rim</td>
                            <td>40 Rim</td>
                            <td>60 Rim</td>

                            <td>
                                <span class="stock-badge badge-warning">
                                    ● Menipis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 4 -->
                        <tr class="critical-row">
                            <td>BRG-004</td>

                            <td class="item-name">
                                <strong>
                                    Pulpen Standard AE7 0.5mm Hitam
                                </strong>
                                <small>Rp 2.500</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td><strong>12</strong> Pcs</td>
                            <td>50 Pcs</td>
                            <td>90 Pcs</td>

                            <td>
                                <span class="stock-badge badge-critical">
                                    ● Kritis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 5 -->
                        <tr class="safe-row">
                            <td>BRG-005</td>

                            <td class="item-name">
                                <strong>Pensil 2B Faber-Castell</strong>
                                <small>Rp 5.000</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td><strong>85</strong> Pcs</td>
                            <td>40 Pcs</td>
                            <td>50 Pcs</td>

                            <td>
                                <span class="stock-badge badge-safe">
                                    ● Aman
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 6 -->
                        <tr class="critical-row">
                            <td>BRG-006</td>

                            <td class="item-name">
                                <strong>
                                    Penggaris Besi 30cm Butterfly
                                </strong>
                                <small>Rp 9.000</small>
                            </td>

                            <td>Perlengkapan</td>
                            <td><strong>6</strong> Pcs</td>
                            <td>25 Pcs</td>
                            <td>30 Pcs</td>

                            <td>
                                <span class="stock-badge badge-critical">
                                    ● Kritis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 7 -->
                        <tr class="warning-row">
                            <td>BRG-007</td>

                            <td class="item-name">
                                <strong>Penghapus Joyko Hitam</strong>
                                <small>Rp 2.500</small>
                            </td>

                            <td>Perlengkapan</td>
                            <td><strong>22</strong> Pcs</td>
                            <td>25 Pcs</td>
                            <td>35 Pcs</td>

                            <td>
                                <span class="stock-badge badge-warning">
                                    ● Menipis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 8 -->
                        <tr class="critical-row">
                            <td>BRG-008</td>

                            <td class="item-name">
                                <strong>
                                    Spidol Whiteboard Snowman Hitam
                                </strong>
                                <small>Rp 10.000</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td><strong>7</strong> Pcs</td>
                            <td>30 Pcs</td>
                            <td>50 Pcs</td>

                            <td>
                                <span class="stock-badge badge-critical">
                                    ● Kritis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 9 -->
                        <tr class="warning-row">
                            <td>BRG-009</td>

                            <td class="item-name">
                                <strong>
                                    Lakban Coklat Daimaru 2 Inch
                                </strong>
                                <small>Rp 8.000</small>
                            </td>

                            <td>Perekat</td>
                            <td><strong>14</strong> Roll</td>
                            <td>20 Roll</td>
                            <td>25 Roll</td>

                            <td>
                                <span class="stock-badge badge-warning">
                                    ● Menipis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 10 -->
                        <tr class="safe-row">
                            <td>BRG-010</td>

                            <td class="item-name">
                                <strong>Binder Clip No. 107 Joyko</strong>
                                <small>Rp 7.000</small>
                            </td>

                            <td>Perlengkapan</td>
                            <td><strong>60</strong> Dus</td>
                            <td>25 Dus</td>
                            <td>30 Dus</td>

                            <td>
                                <span class="stock-badge badge-safe">
                                    ● Aman
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                        <!-- BARANG 11 -->
                        <tr class="critical-row">
                            <td>BRG-011</td>

                            <td class="item-name">
                                <strong>
                                    Tip-Ex Kertas Kenko Correction Tape
                                </strong>
                                <small>Rp 2.000</small>
                            </td>

                            <td>Alat Tulis</td>
                            <td><strong>5</strong> Pcs</td>
                            <td>30 Pcs</td>
                            <td>45 Pcs</td>

                            <td>
                                <span class="stock-badge badge-critical">
                                    ● Kritis
                                </span>
                            </td>

                            <td class="table-actions">

                                <label
                                    for="popup-update"
                                    class="action-button"
                                >
                                    Update Stok
                                </label>

                                <label
                                    for="popup-edit"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/pen.svg"
                                        alt="Edit"
                                    >
                                </label>

                                <button
                                    type="button"
                                    class="icon-action"
                                >
                                    <img
                                        src="../assets/icons/trash.svg"
                                        alt="Hapus"
                                    >
                                </button>

                            </td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </section>

    </main>


    <!-- ========================================
         POPUP TAMBAH BARANG
         ======================================== -->

    <div class="popup-overlay popup-tambah-overlay">
        <div class="popup-card">

            <div class="popup-header">

                <div>
                    <h2>Tambah Barang Baru</h2>
                    <p>
                        Isi data stok dan spesifikasi barang
                        untuk Toko Cahaya Ilmu
                    </p>
                </div>

                <label
                    for="popup-none"
                    class="popup-close"
                >
                    &times;
                </label>

            </div>

            <form class="popup-form">

                <div class="form-row">

                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input
                            type="text"
                            placeholder="BRG-012"
                        >
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>

                        <select>
                            <option>Alat Tulis</option>
                            <option>Buku &amp; Kertas</option>
                            <option>Perlengkapan</option>
                            <option>Perekat</option>
                        </select>
                    </div>

                </div>

                <div class="form-group">
                    <label>Nama Barang</label>

                    <input
                        type="text"
                        placeholder="Masukkan nama barang"
                    >
                </div>

                <div class="form-row three-columns">

                    <div class="form-group">
                        <label>Stok Saat Ini</label>
                        <input
                            type="number"
                            placeholder="0"
                        >
                    </div>

                    <div class="form-group">
                        <label>Stok Minimum</label>
                        <input
                            type="number"
                            placeholder="0"
                        >
                    </div>

                    <div class="form-group">
                        <label>Satuan</label>

                        <select>
                            <option>Pcs</option>
                            <option>Rim</option>
                            <option>Roll</option>
                            <option>Dus</option>
                        </select>
                    </div>

                </div>

                <div class="form-row three-columns">

                    <div class="form-group">
                        <label>Penjualan / Bulan</label>
                        <input
                            type="number"
                            placeholder="0"
                        >
                    </div>

                    <div class="form-group">
                        <label>Harga Modal (Rp)</label>
                        <input
                            type="number"
                            placeholder="0"
                        >
                    </div>

                    <div class="form-group">
                        <label>Harga Jual (Rp)</label>
                        <input
                            type="number"
                            placeholder="0"
                        >
                    </div>

                </div>

                <div class="popup-actions">

                    <label
                        for="popup-none"
                        class="btn-cancel"
                    >
                        Batal
                    </label>

                    <button
                        type="button"
                        class="btn-save"
                    >
                        Simpan Barang
                    </button>

                </div>

            </form>
        </div>
    </div>


    <!-- ========================================
         POPUP UPDATE STOK
         ======================================== -->

    <div class="popup-overlay popup-update-overlay">

        <div class="popup-card popup-card-small">

            <div class="popup-header">

                <div>
                    <h2>Perbarui Jumlah Stok</h2>
                    <p>
                        Buku Tulis Kiky 38 Lembar (BRG-001)
                    </p>
                </div>

                <label
                    for="popup-none"
                    class="popup-close"
                >
                    &times;
                </label>

            </div>

            <div class="stock-information">

                <div>
                    <span>Stok Saat Ini:</span>
                    <strong>140 Pcs</strong>
                </div>

                <div>
                    <span>Stok Minimum:</span>
                    <strong>50 Pcs</strong>
                </div>

            </div>

            <form class="popup-form">

                <div class="form-group">

                    <label>Stok Baru (Pcs)</label>

                    <input
                        type="number"
                        value="145"
                    >

                </div>

                <div class="popup-actions">

                    <label
                        for="popup-none"
                        class="btn-cancel"
                    >
                        Batal
                    </label>

                    <button
                        type="button"
                        class="btn-save"
                    >
                        Simpan Stok
                    </button>

                </div>

            </form>

        </div>
    </div>


    <!-- ========================================
         POPUP EDIT DATA BARANG
         ======================================== -->

    <div class="popup-overlay popup-edit-overlay">

        <div class="popup-card">

            <div class="popup-header">

                <div>
                    <h2>Edit Data Barang</h2>
                    <p>
                        Isi data stok dan spesifikasi barang
                        untuk Toko Cahaya Ilmu
                    </p>
                </div>

                <label
                    for="popup-none"
                    class="popup-close"
                >
                    &times;
                </label>

            </div>

            <form class="popup-form">

                <div class="form-row">

                    <div class="form-group">

                        <label>Kode Barang</label>

                        <input
                            type="text"
                            value="BRG-001"
                            readonly
                        >

                    </div>

                    <div class="form-group">

                        <label>Kategori</label>

                        <select>
                            <option>Buku &amp; Kertas</option>
                            <option>Alat Tulis</option>
                            <option>Perlengkapan</option>
                            <option>Perekat</option>
                        </select>

                    </div>

                </div>

                <div class="form-group">

                    <label>Nama Barang</label>

                    <input
                        type="text"
                        value="Buku Tulis Kiky 38 Lembar"
                    >

                </div>

                <div class="form-row three-columns">

                    <div class="form-group">

                        <label>Stok Saat Ini</label>

                        <input
                            type="number"
                            value="140"
                        >

                    </div>

                    <div class="form-group">

                        <label>Stok Minimum</label>

                        <input
                            type="number"
                            value="50"
                        >

                    </div>

                    <div class="form-group">

                        <label>Satuan</label>

                        <input
                            type="text"
                            value="Pcs"
                        >

                    </div>

                </div>

                <div class="form-row three-columns">

                    <div class="form-group">

                        <label>Penjualan / Bulan</label>

                        <input
                            type="number"
                            value="80"
                        >

                    </div>

                    <div class="form-group">

                        <label>Harga Modal (Rp)</label>

                        <input
                            type="number"
                            value="3200"
                        >

                    </div>

                    <div class="form-group">

                        <label>Harga Jual (Rp)</label>

                        <input
                            type="number"
                            value="4500"
                        >

                    </div>

                </div>

                <div class="popup-actions">

                    <label
                        for="popup-none"
                        class="btn-cancel"
                    >
                        Batal
                    </label>

                    <button
                        type="button"
                        class="btn-save"
                    >
                        Update Data Barang
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<!-- JAVASCRIPT DATA BARANG -->
<script src="../Javacrispy/AdminJS/data-barang-db.js" defer></script>

<script src="../Javacrispy/AdminJS/admin-common.js" defer></script>
</body>
</html>