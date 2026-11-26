<?php
/*
 * PENCEGAHAN SQL INJECTION:
 * Nilai yang berasal dari pengguna dikirim sebagai parameter PDO melalui
 * prepare() dan execute(). Jangan menggabungkan input pengguna langsung
 * ke dalam string query SQL.
 */

/*
 * ALUR CRUD DATA BARANG:
 * READ   : GET untuk mengambil barang, kategori, dan satuan.
 * CREATE : POST action=create untuk menambahkan barang baru.
 * UPDATE : POST action=update untuk mengubah detail barang.
 * UPDATE : POST action=stock untuk menyesuaikan jumlah stok.
 * DELETE : POST action=delete untuk menghapus barang dari daftar aktif.
 * Setiap aksi tulis divalidasi dan dijalankan di backend PHP.
 */


// =============================================
// CAHAYA ILMU - API DATA BARANG STAFF GUDANG
// TAHAP 5.6.1 - PHP + MYSQL
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$userId = (int) ($_SESSION['user_id'] ?? 0);
$userRole = (string) ($_SESSION['role'] ?? '');

if ($userId < 1 || $userRole !== 'staff-gudang') {
    jsonResponse([
        'success' => false,
        'message' => 'Anda tidak memiliki akses ke API Staff Gudang.'
    ], 403);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {

    // =========================================
    // GET: DAFTAR BARANG, KATEGORI, DAN SATUAN
    // =========================================
    if ($method === 'GET') {

        $stmt = $pdo->query(
            "SELECT
                p.product_id,
                p.product_code,
                p.product_name,
                p.category_id,
                c.category_name,
                p.unit_id,
                u.unit_name,
                p.stock_qty,
                p.minimum_stock,
                p.monthly_sales,
                p.cost_price,
                p.selling_price,
                p.classification_status,
                p.created_at,
                p.updated_at
             FROM products p
             INNER JOIN categories c ON c.category_id = p.category_id
             INNER JOIN units u ON u.unit_id = p.unit_id
             WHERE p.deleted_at IS NULL
             ORDER BY p.product_code ASC, p.product_id ASC"
        );

        $products = $stmt->fetchAll();

        foreach ($products as &$product) {
            $product['product_id'] = (int) $product['product_id'];
            $product['category_id'] = (int) $product['category_id'];
            $product['unit_id'] = (int) $product['unit_id'];
            $product['stock_qty'] = (int) $product['stock_qty'];
            $product['minimum_stock'] = (int) $product['minimum_stock'];
            $product['monthly_sales'] = (int) $product['monthly_sales'];
            $product['cost_price'] = $product['cost_price'] !== null
                ? (float) $product['cost_price']
                : null;
            $product['selling_price'] = (float) $product['selling_price'];
        }
        unset($product);

        $categories = $pdo->query(
            "SELECT category_id, category_name
             FROM categories
             WHERE is_active = 1
             ORDER BY category_name ASC"
        )->fetchAll();

        $units = $pdo->query(
            "SELECT unit_id, unit_name
             FROM units
             ORDER BY unit_name ASC"
        )->fetchAll();

        jsonResponse([
            'success' => true,
            'message' => 'Data persediaan berhasil dimuat.',
            'data' => [
                'products' => $products,
                'categories' => $categories,
                'units' => $units,
                'csrf_token' => $_SESSION['csrf_token']
            ]
        ]);
    }

    // =========================================
    // HANYA GET DAN POST YANG DIDUKUNG
    // =========================================
    if ($method !== 'POST') {
        header('Allow: GET, POST');

        jsonResponse([
            'success' => false,
            'message' => 'Metode request tidak diizinkan.'
        ], 405);
    }

    // =========================================
    // VALIDASI CSRF
    // =========================================
    $data = getJsonInput();

    $providedToken = (string) (
        $_SERVER['HTTP_X_CSRF_TOKEN'] ??
        $data['csrf_token'] ??
        ''
    );

    if (
        $providedToken === '' ||
        !hash_equals((string) $_SESSION['csrf_token'], $providedToken)
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Token keamanan tidak valid. Muat ulang halaman.'
        ], 419);
    }

    $action = strtolower(trim((string) ($data['action'] ?? '')));

    // =========================================
    // HELPER: VALIDASI DAN RESOLUSI MASTER DATA
    // =========================================
    $resolveCategoryId = function (string $categoryName) use ($pdo): int {
        $stmt = $pdo->prepare(
            'SELECT category_id FROM categories
             WHERE category_name = :name AND is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['name' => $categoryName]);
        return (int) ($stmt->fetchColumn() ?: 0);
    };

    $resolveUnitId = function (string $unitName) use ($pdo): int {
        $stmt = $pdo->prepare(
            'SELECT unit_id FROM units
             WHERE unit_name = :name
             LIMIT 1'
        );
        $stmt->execute(['name' => $unitName]);
        return (int) ($stmt->fetchColumn() ?: 0);
    };

    $validateProduct = function (array $input) use (
        $resolveCategoryId,
        $resolveUnitId
    ): array {

        $code = strtoupper(trim((string) ($input['kode'] ?? '')));
        $name = trim((string) ($input['nama'] ?? ''));
        $categoryName = trim((string) ($input['kategori'] ?? ''));
        $unitName = trim((string) ($input['satuan'] ?? ''));

        $stock = filter_var($input['stok'] ?? null, FILTER_VALIDATE_INT);
        $minimum = filter_var($input['minimum'] ?? null, FILTER_VALIDATE_INT);
        $monthlySales = filter_var($input['penjualan'] ?? null, FILTER_VALIDATE_INT);

        $costRaw = $input['harga_modal'] ?? null;
        $sellingRaw = $input['harga_jual'] ?? null;

        if ($code === '' || strlen($code) > 30 || !preg_match('/^[A-Z0-9-]+$/', $code)) {
            jsonResponse([
                'success' => false,
                'message' => 'Kode barang wajib diisi (maksimal 30 karakter, hanya huruf, angka, dan tanda hubung).'
            ], 422);
        }

        $nameLength = function_exists('mb_strlen')
            ? mb_strlen($name, 'UTF-8')
            : strlen($name);

        if ($name === '' || $nameLength < 3 || $nameLength > 150) {
            jsonResponse([
                'success' => false,
                'message' => 'Nama barang harus terdiri dari 3 sampai 150 karakter.'
            ], 422);
        }

        if ($stock === false || $stock < 0) {
            jsonResponse([
                'success' => false,
                'message' => 'Stok harus berupa bilangan bulat minimal 0.'
            ], 422);
        }

        if ($minimum === false || $minimum < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Stok minimum harus berupa bilangan bulat minimal 1.'
            ], 422);
        }

        if ($monthlySales === false || $monthlySales < 0) {
            jsonResponse([
                'success' => false,
                'message' => 'Penjualan bulanan harus berupa bilangan bulat minimal 0.'
            ], 422);
        }

        $categoryId = $resolveCategoryId($categoryName);
        $unitId = $resolveUnitId($unitName);

        if ($categoryId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Kategori barang tidak valid.'
            ], 422);
        }

        if ($unitId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Satuan barang tidak valid.'
            ], 422);
        }

        $costPrice = null;
        if ($costRaw !== null && trim((string) $costRaw) !== '') {
            if (!is_numeric($costRaw) || (float) $costRaw < 0) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Harga modal harus berupa angka minimal 0 atau boleh dikosongkan.'
                ], 422);
            }
            $costPrice = (float) $costRaw;
        }

        if ($sellingRaw === null || $sellingRaw === '' || !is_numeric($sellingRaw) || (float) $sellingRaw < 0) {
            jsonResponse([
                'success' => false,
                'message' => 'Harga jual wajib berupa angka minimal 0.'
            ], 422);
        }

        return [
            'code' => $code,
            'name' => $name,
            'category_id' => $categoryId,
            'unit_id' => $unitId,
            'stock' => $stock,
            'minimum' => $minimum,
            'monthly_sales' => $monthlySales,
            'cost_price' => $costPrice,
            'selling_price' => (float) $sellingRaw
        ];
    };

    // =========================================
    // CREATE: TAMBAH BARANG
    // =========================================
    if ($action === 'create') {

        $product = $validateProduct($data);

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO products (
                product_code,
                product_name,
                category_id,
                unit_id,
                stock_qty,
                minimum_stock,
                monthly_sales,
                cost_price,
                selling_price,
                classification_status,
                created_by,
                updated_by
             ) VALUES (
                :code,
                :name,
                :category_id,
                :unit_id,
                :stock,
                :minimum,
                :monthly_sales,
                :cost_price,
                :selling_price,
                'perlu_klasifikasi',
                :created_by,
                :updated_by
             )"
        );

        $stmt->execute([
            'code' => $product['code'],
            'name' => $product['name'],
            'category_id' => $product['category_id'],
            'unit_id' => $product['unit_id'],
            'stock' => $product['stock'],
            'minimum' => $product['minimum'],
            'monthly_sales' => $product['monthly_sales'],
            'cost_price' => $product['cost_price'],
            'selling_price' => $product['selling_price'],
            'created_by' => $userId,
            'updated_by' => $userId
        ]);

        $productId = (int) $pdo->lastInsertId();

        if ($product['stock'] > 0) {
            $movement = $pdo->prepare(
                "INSERT INTO stock_movements (
                    product_id,
                    movement_type,
                    quantity_change,
                    stock_before,
                    stock_after,
                    note,
                    performed_by
                 ) VALUES (
                    :product_id,
                    'opening',
                    :quantity_change,
                    0,
                    :stock_after,
                    :note,
                    :performed_by
                 )"
            );

            $movement->execute([
                'product_id' => $productId,
                'quantity_change' => $product['stock'],
                'stock_after' => $product['stock'],
                'note' => 'Pencatatan stok awal saat barang dibuat.',
                'performed_by' => $userId
            ]);
        }

        $pdo->commit();

        jsonResponse([
            'success' => true,
            'message' => 'Barang berhasil ditambahkan ke database.',
            'data' => ['product_id' => $productId]
        ], 201);
    }

    // =========================================
    // UPDATE: EDIT DATA BARANG
    // Perubahan stok dicatat sebagai adjustment.
    // =========================================
    if ($action === 'update') {

        $productId = (int) ($data['product_id'] ?? 0);

        if ($productId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'ID barang tidak valid.'
            ], 422);
        }

        $product = $validateProduct($data);

        $pdo->beginTransaction();

        $find = $pdo->prepare(
            'SELECT stock_qty, minimum_stock, monthly_sales, classification_status
             FROM products
             WHERE product_id = :id AND deleted_at IS NULL
             FOR UPDATE'
        );
        $find->execute(['id' => $productId]);
        $existing = $find->fetch();

        if (!$existing) {
            $pdo->rollBack();
            jsonResponse([
                'success' => false,
                'message' => 'Barang tidak ditemukan atau sudah dihapus.'
            ], 404);
        }

        $oldStock = (int) $existing['stock_qty'];
        $newStock = (int) $product['stock'];
        $delta = $newStock - $oldStock;

        $classificationChanged = (
            $oldStock !== $newStock ||
            (int) $existing['minimum_stock'] !== (int) $product['minimum'] ||
            (int) $existing['monthly_sales'] !== (int) $product['monthly_sales']
        );

        $update = $pdo->prepare(
            "UPDATE products
             SET product_code = :code,
                 product_name = :name,
                 category_id = :category_id,
                 unit_id = :unit_id,
                 stock_qty = :stock,
                 minimum_stock = :minimum,
                 monthly_sales = :monthly_sales,
                 cost_price = :cost_price,
                 selling_price = :selling_price,
                 classification_status = :classification_status,
                 updated_by = :updated_by
             WHERE product_id = :product_id
               AND deleted_at IS NULL"
        );

        $update->execute([
            'code' => $product['code'],
            'name' => $product['name'],
            'category_id' => $product['category_id'],
            'unit_id' => $product['unit_id'],
            'stock' => $newStock,
            'minimum' => $product['minimum'],
            'monthly_sales' => $product['monthly_sales'],
            'cost_price' => $product['cost_price'],
            'selling_price' => $product['selling_price'],
            'classification_status' => $classificationChanged
                ? 'perlu_klasifikasi'
                : (string) $existing['classification_status'],
            'updated_by' => $userId,
            'product_id' => $productId
        ]);

        if ($delta !== 0) {
            $movement = $pdo->prepare(
                "INSERT INTO stock_movements (
                    product_id,
                    movement_type,
                    quantity_change,
                    stock_before,
                    stock_after,
                    note,
                    performed_by
                 ) VALUES (
                    :product_id,
                    'adjustment',
                    :quantity_change,
                    :stock_before,
                    :stock_after,
                    :note,
                    :performed_by
                 )"
            );

            $movement->execute([
                'product_id' => $productId,
                'quantity_change' => $delta,
                'stock_before' => $oldStock,
                'stock_after' => $newStock,
                'note' => 'Penyesuaian stok melalui formulir edit barang.',
                'performed_by' => $userId
            ]);
        }

        $pdo->commit();

        jsonResponse([
            'success' => true,
            'message' => 'Data barang berhasil diperbarui.'
        ]);
    }

    // =========================================
    // STOCK: UPDATE STOK FISIK
    // =========================================
    if ($action === 'stock') {

        $productId = (int) ($data['product_id'] ?? 0);
        $newStock = filter_var($data['stok'] ?? null, FILTER_VALIDATE_INT);
        $note = trim((string) ($data['note'] ?? 'Penyesuaian stok fisik oleh Staff Gudang.'));

        if ($productId < 1 || $newStock === false || $newStock < 0) {
            jsonResponse([
                'success' => false,
                'message' => 'ID barang atau jumlah stok tidak valid.'
            ], 422);
        }

        $pdo->beginTransaction();

        $find = $pdo->prepare(
            'SELECT stock_qty
             FROM products
             WHERE product_id = :id AND deleted_at IS NULL
             FOR UPDATE'
        );
        $find->execute(['id' => $productId]);
        $existing = $find->fetch();

        if (!$existing) {
            $pdo->rollBack();
            jsonResponse([
                'success' => false,
                'message' => 'Barang tidak ditemukan.'
            ], 404);
        }

        $oldStock = (int) $existing['stock_qty'];
        $delta = (int) $newStock - $oldStock;

        if ($delta === 0) {
            $pdo->commit();
            jsonResponse([
                'success' => true,
                'message' => 'Jumlah stok tidak berubah.',
                'data' => ['stock_qty' => (int) $newStock]
            ]);
        }

        $update = $pdo->prepare(
            "UPDATE products
             SET stock_qty = :stock,
                 classification_status = 'perlu_klasifikasi',
                 updated_by = :updated_by
             WHERE product_id = :product_id
               AND deleted_at IS NULL"
        );
        $update->execute([
            'stock' => (int) $newStock,
            'updated_by' => $userId,
            'product_id' => $productId
        ]);

        $movement = $pdo->prepare(
            "INSERT INTO stock_movements (
                product_id,
                movement_type,
                quantity_change,
                stock_before,
                stock_after,
                note,
                performed_by
             ) VALUES (
                :product_id,
                'adjustment',
                :quantity_change,
                :stock_before,
                :stock_after,
                :note,
                :performed_by
             )"
        );
        $movement->execute([
            'product_id' => $productId,
            'quantity_change' => $delta,
            'stock_before' => $oldStock,
            'stock_after' => (int) $newStock,
            'note' => $note !== '' ? $note : 'Penyesuaian stok fisik oleh Staff Gudang.',
            'performed_by' => $userId
        ]);

        $pdo->commit();

        jsonResponse([
            'success' => true,
            'message' => 'Stok berhasil diperbarui dan riwayat perubahan telah dicatat.',
            'data' => ['stock_qty' => (int) $newStock]
        ]);
    }

    // =========================================
    // DELETE: SOFT DELETE BARANG
    // =========================================
    if ($action === 'delete') {

        $productId = (int) ($data['product_id'] ?? 0);

        if ($productId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'ID barang tidak valid.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            'UPDATE products
             SET deleted_at = CURRENT_TIMESTAMP,
                 updated_by = :updated_by
             WHERE product_id = :product_id
               AND deleted_at IS NULL'
        );

        $stmt->execute([
            'updated_by' => $userId,
            'product_id' => $productId
        ]);

        if ($stmt->rowCount() !== 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Barang tidak ditemukan atau sudah dihapus.'
            ], 404);
        }

        jsonResponse([
            'success' => true,
            'message' => 'Barang berhasil dihapus dari daftar aktif.'
        ]);
    }

    jsonResponse([
        'success' => false,
        'message' => 'Aksi API tidak dikenali.'
    ], 422);

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('[CAHAYA ILMU PRODUCTS API] ' . $e->getMessage());

    if ($e->getCode() === '23000') {
        jsonResponse([
            'success' => false,
            'message' => 'Kode barang sudah digunakan atau data terkait tidak valid.'
        ], 409);
    }

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan database saat memproses data barang.'
    ], 500);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('[CAHAYA ILMU PRODUCTS API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan internal pada server.'
    ], 500);
}
