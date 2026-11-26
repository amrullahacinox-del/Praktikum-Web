<?php
// =============================================
// CAHAYA ILMU - API KLASIFIKASI STOK STAFF GUDANG
// TAHAP 5.6.2 - PHP + MYSQL
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$userId = (int) ($_SESSION['user_id'] ?? 0);
if ($userId < 1 || (string) ($_SESSION['role'] ?? '') !== 'staff-gudang') {
    jsonResponse(['success' => false, 'message' => 'Akses API hanya untuk Staff Gudang.'], 403);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    if ($method === 'GET') {
        $latestRun = $pdo->query(
            "SELECT run_id, executed_at, total_products
             FROM classification_runs
             WHERE run_status = 'success'
             ORDER BY executed_at DESC, run_id DESC
             LIMIT 1"
        )->fetch();

        $latestRunId = $latestRun ? (int) $latestRun['run_id'] : 0;

        $stmt = $pdo->prepare(
            "SELECT
                p.product_id,
                p.product_code,
                p.product_name,
                c.category_name,
                u.unit_name,
                p.stock_qty,
                p.minimum_stock,
                p.monthly_sales,
                p.classification_status,
                cr.stock_ratio,
                cr.stock_resilience_days,
                cr.decision_path
             FROM products p
             INNER JOIN categories c ON c.category_id = p.category_id
             INNER JOIN units u ON u.unit_id = p.unit_id
             LEFT JOIN classification_results cr
                ON cr.product_id = p.product_id AND cr.run_id = :run_id
             WHERE p.deleted_at IS NULL
             ORDER BY p.product_code ASC, p.product_id ASC"
        );
        $stmt->execute(['run_id' => $latestRunId]);
        $products = $stmt->fetchAll();

        foreach ($products as &$item) {
            $stock = (int) $item['stock_qty'];
            $minimum = (int) $item['minimum_stock'];
            $sales = (int) $item['monthly_sales'];
            $item['product_id'] = (int) $item['product_id'];
            $item['stock_qty'] = $stock;
            $item['minimum_stock'] = $minimum;
            $item['monthly_sales'] = $sales;
            $item['stock_ratio'] = $minimum > 0 ? round($stock / $minimum, 4) : null;
            $item['stock_resilience_days'] = $sales > 0 ? round(($stock * 30) / $sales, 2) : null;
            if ($item['classification_status'] === 'perlu_klasifikasi') {
                $item['decision_path'] = null;
            }
        }
        unset($item);

        jsonResponse([
            'success' => true,
            'message' => 'Data klasifikasi berhasil dimuat.',
            'data' => [
                'products' => $products,
                'latest_run' => $latestRun ?: null,
                'csrf_token' => $_SESSION['csrf_token']
            ]
        ]);
    }

    if ($method !== 'POST') {
        header('Allow: GET, POST');
        jsonResponse(['success' => false, 'message' => 'Metode request tidak diizinkan.'], 405);
    }

    $data = getJsonInput();
    $token = (string) ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? $data['csrf_token'] ?? '');
    if ($token === '' || !hash_equals((string) $_SESSION['csrf_token'], $token)) {
        jsonResponse(['success' => false, 'message' => 'Token keamanan tidak valid. Muat ulang halaman.'], 419);
    }

    if (($data['action'] ?? '') !== 'run') {
        jsonResponse(['success' => false, 'message' => 'Aksi klasifikasi tidak dikenali.'], 422);
    }

    $pdo->beginTransaction();

    $products = $pdo->query(
        "SELECT product_id, stock_qty, minimum_stock, monthly_sales
         FROM products
         WHERE deleted_at IS NULL
         ORDER BY product_id ASC
         FOR UPDATE"
    )->fetchAll();

    if (!$products) {
        $pdo->rollBack();
        jsonResponse(['success' => false, 'message' => 'Belum ada barang yang dapat diklasifikasikan.'], 422);
    }

    // Model ini menyimpan aturan Decision Tree B yang telah dipakai pada Tahap 4.
    // Tidak ada metrik training/evaluasi yang dibuat-buat.
    $datasetName = 'Cahaya Ilmu - Aturan Decision Tree B';
    $datasetVersion = 'rule-b-1.0';
    $findDataset = $pdo->prepare(
        'SELECT dataset_id FROM dt_datasets WHERE dataset_name = :name AND version = :version LIMIT 1'
    );
    $findDataset->execute(['name' => $datasetName, 'version' => $datasetVersion]);
    $datasetId = (int) ($findDataset->fetchColumn() ?: 0);

    if ($datasetId < 1) {
        $insertDataset = $pdo->prepare(
            'INSERT INTO dt_datasets
                (dataset_name, version, description, total_samples, training_percentage, testing_percentage, split_seed, created_by)
             VALUES
                (:name, :version, :description, 0, 80.00, 20.00, 2026, :created_by)'
        );
        $insertDataset->execute([
            'name' => $datasetName,
            'version' => $datasetVersion,
            'description' => 'Metadata konfigurasi aturan operasional Decision Tree B. Ini bukan dataset training dan tidak memiliki metrik evaluasi empiris.',
            'created_by' => $userId
        ]);
        $datasetId = (int) $pdo->lastInsertId();
    }

    $tree = [
        'type' => 'rule_based_decision_tree',
        'version' => 'B',
        'features' => ['stock_qty', 'minimum_stock', 'monthly_sales'],
        'derived_features' => ['stock_ratio = stock_qty / minimum_stock', 'stock_resilience_days = stock_qty * 30 / monthly_sales'],
        'rules' => [
            ['if' => 'stock_ratio <= 0.60', 'then' => 'kritis'],
            ['if' => 'stock_ratio > 0.60 AND stock_ratio <= 1.15', 'then' => 'menipis'],
            ['if' => 'stock_ratio > 1.15 AND stock_resilience_days <= 14', 'then' => 'menipis'],
            ['if' => 'stock_ratio > 1.15 AND stock_resilience_days > 14', 'then' => 'aman']
        ]
    ];

    $findModel = $pdo->prepare(
        'SELECT model_id FROM dt_models WHERE dataset_id = :dataset_id AND model_version = :version LIMIT 1'
    );
    $findModel->execute(['dataset_id' => $datasetId, 'version' => 'rule-b-1.0']);
    $modelId = (int) ($findModel->fetchColumn() ?: 0);

    if ($modelId < 1) {
        $insertModel = $pdo->prepare(
            "INSERT INTO dt_models
                (dataset_id, algorithm_name, model_version, tree_structure,
                 training_sample_count, testing_sample_count, model_status, trained_by)
             VALUES
                (:dataset_id, 'Decision Tree - Aturan B', 'rule-b-1.0', :tree,
                 0, 0, 'active', :trained_by)"
        );
        $insertModel->execute([
            'dataset_id' => $datasetId,
            'tree' => json_encode($tree, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'trained_by' => $userId
        ]);
        $modelId = (int) $pdo->lastInsertId();
    }

    $insertRun = $pdo->prepare(
        "INSERT INTO classification_runs (model_id, executed_by, total_products, run_status, note)
         VALUES (:model_id, :executed_by, :total_products, 'success', :note)"
    );
    $insertRun->execute([
        'model_id' => $modelId,
        'executed_by' => $userId,
        'total_products' => count($products),
        'note' => 'Eksekusi aturan Decision Tree B pada data persediaan MySQL.'
    ]);
    $runId = (int) $pdo->lastInsertId();

    $insertResult = $pdo->prepare(
        'INSERT INTO classification_results
            (run_id, product_id, stock_qty_snapshot, minimum_stock_snapshot,
             monthly_sales_snapshot, stock_ratio, stock_resilience_days,
             predicted_class, decision_path)
         VALUES
            (:run_id, :product_id, :stock, :minimum, :sales, :ratio, :days, :class, :path)'
    );
    $updateProduct = $pdo->prepare(
        'UPDATE products SET classification_status = :status, updated_by = :updated_by WHERE product_id = :product_id'
    );

    $results = [];
    $counts = ['aman' => 0, 'menipis' => 0, 'kritis' => 0];

    foreach ($products as $product) {
        $productId = (int) $product['product_id'];
        $stock = (int) $product['stock_qty'];
        $minimum = (int) $product['minimum_stock'];
        $sales = (int) $product['monthly_sales'];
        $ratio = $minimum > 0 ? $stock / $minimum : 0.0;
        $days = $sales > 0 ? ($stock * 30) / $sales : null;

        if ($ratio <= 0.60) {
            $class = 'kritis';
            $path = 'Root: rasio stok <= 0,60 → YA → KRITIS.';
        } elseif ($ratio <= 1.15) {
            $class = 'menipis';
            $path = 'Root: rasio stok > 0,60 → Node 2: rasio stok <= 1,15 → YA → MENIPIS.';
        } elseif ($days !== null && $days <= 14) {
            $class = 'menipis';
            $path = 'Root: rasio stok > 0,60 → Node 2: rasio stok > 1,15 → ketahanan stok <= 14 hari → YA → MENIPIS.';
        } else {
            $class = 'aman';
            $path = 'Root: rasio stok > 0,60 → Node 2: rasio stok > 1,15 dan ketahanan stok > 14 hari/tidak ada laju penjualan → AMAN.';
        }

        $insertResult->execute([
            'run_id' => $runId,
            'product_id' => $productId,
            'stock' => $stock,
            'minimum' => $minimum,
            'sales' => $sales,
            'ratio' => round($ratio, 4),
            'days' => $days !== null ? round($days, 2) : null,
            'class' => $class,
            'path' => $path
        ]);
        $updateProduct->execute([
            'status' => $class,
            'updated_by' => $userId,
            'product_id' => $productId
        ]);

        $counts[$class]++;
        $results[] = [
            'product_id' => $productId,
            'stock_ratio' => round($ratio, 4),
            'stock_resilience_days' => $days !== null ? round($days, 2) : null,
            'classification_status' => $class,
            'decision_path' => $path
        ];
    }

    $pdo->commit();

    jsonResponse([
        'success' => true,
        'message' => 'Klasifikasi berhasil dijalankan dan hasilnya disimpan ke MySQL.',
        'data' => [
            'run_id' => $runId,
            'total_products' => count($products),
            'counts' => $counts,
            'results' => $results
        ]
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[CAHAYA ILMU CLASSIFICATION API] ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Terjadi kesalahan database saat menjalankan klasifikasi.'], 500);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[CAHAYA ILMU CLASSIFICATION API] ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Terjadi kesalahan internal saat menjalankan klasifikasi.'], 500);
}
