<?php
// =============================================
// CAHAYA ILMU - API LAPORAN ADMIN
// Mengirim data persediaan dan identitas toko tetap.
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

// Hanya Administrator yang dapat membuka API laporan ini.
if (
    empty($_SESSION['user_id']) ||
    (string) ($_SESSION['role'] ?? '') !== 'admin'
) {
    jsonResponse([
        'success' => false,
        'message' => 'Akses API hanya untuk Administrator.'
    ], 403);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');

    jsonResponse([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ], 405);
}

try {
    // READ: ambil data barang aktif beserta kategori dan satuannya.
    $productQuery = $pdo->query(
        "SELECT
            p.product_id,
            p.product_code,
            p.product_name,
            c.category_name,
            u.unit_name,
            p.stock_qty,
            p.minimum_stock,
            p.monthly_sales,
            p.cost_price,
            p.classification_status,
            CASE
                WHEN p.cost_price IS NULL THEN NULL
                ELSE p.stock_qty * p.cost_price
            END AS asset_value
         FROM products p
         INNER JOIN categories c ON c.category_id = p.category_id
         INNER JOIN units u ON u.unit_id = p.unit_id
         WHERE p.deleted_at IS NULL
         ORDER BY p.product_code ASC, p.product_id ASC"
    );

    $products = $productQuery->fetchAll(PDO::FETCH_ASSOC);

    // Siapkan ringkasan jumlah barang berdasarkan status klasifikasi.
    $summary = [
        'total' => count($products),
        'aman' => 0,
        'menipis' => 0,
        'kritis' => 0,
        'perlu_klasifikasi' => 0,
        'unpriced_products' => 0,
        'known_asset_value' => 0.0
    ];

    foreach ($products as &$product) {
        $product['product_id'] = (int) $product['product_id'];
        $product['stock_qty'] = (int) $product['stock_qty'];
        $product['minimum_stock'] = (int) $product['minimum_stock'];
        $product['monthly_sales'] = (int) $product['monthly_sales'];
        $product['cost_price'] = $product['cost_price'] !== null
            ? (float) $product['cost_price']
            : null;
        $product['asset_value'] = $product['asset_value'] !== null
            ? (float) $product['asset_value']
            : null;

        $status = (string) $product['classification_status'];

        if (isset($summary[$status])) {
            $summary[$status]++;
        }

        if ($product['asset_value'] === null) {
            $summary['unpriced_products']++;
        } else {
            $summary['known_asset_value'] += $product['asset_value'];
        }
    }
    unset($product);

    // Informasi toko bersifat tetap dan sama untuk seluruh role.
    // Data ini tidak lagi diambil dari tabel store_settings.
    $store = [
        'store_name' => 'Toko Alat Tulis Cahaya Ilmu',
        'operational_address' => 'Jl. Pendidikan Raya No. 45, Kompleks Ruko Sentra',
        'phone' => '085233664019',
        'whatsapp' => '085233664019',
        'operating_hours' => 'Senin - Sabtu, 08.00 - 21.00 WIB'
    ];

    // Ambil waktu klasifikasi terakhir yang berhasil disimpan.
    $latestRun = $pdo->query(
        "SELECT executed_at
         FROM classification_runs
         WHERE run_status = 'success'
         ORDER BY executed_at DESC, run_id DESC
         LIMIT 1"
    )->fetchColumn();

    jsonResponse([
        'success' => true,
        'message' => 'Laporan persediaan berhasil dimuat dari MySQL.',
        'data' => [
            'products' => $products,
            'summary' => $summary,
            'store' => $store,
            'report_date' => date('Y-m-d H:i:s'),
            'latest_classification_at' => $latestRun ?: null
        ]
    ]);

} catch (PDOException $e) {
    error_log('[CAHAYA ILMU ADMIN REPORT API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan database saat memuat laporan.'
    ], 500);
}
