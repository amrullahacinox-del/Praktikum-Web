<?php
require __DIR__ . '/_common.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    jsonResponse(['success'=>false,'message'=>'Pemilik Toko hanya dapat melihat hasil klasifikasi.'],405);
}
try {
    $latestRun = $pdo->query("SELECT run_id, model_id, total_products, executed_at
        FROM classification_runs WHERE run_status='success'
        ORDER BY executed_at DESC, run_id DESC LIMIT 1")->fetch();
    $runId = $latestRun ? (int)$latestRun['run_id'] : 0;

    $stmt = $pdo->prepare("SELECT p.product_id,p.product_code,p.product_name,c.category_name,u.unit_name,
        p.stock_qty,p.minimum_stock,p.monthly_sales,p.classification_status,
        cr.stock_ratio,cr.stock_resilience_days,cr.decision_path
        FROM products p
        INNER JOIN categories c ON c.category_id=p.category_id
        INNER JOIN units u ON u.unit_id=p.unit_id
        LEFT JOIN classification_results cr ON cr.product_id=p.product_id AND cr.run_id=:run_id
        WHERE p.deleted_at IS NULL ORDER BY p.product_code ASC,p.product_id ASC");
    $stmt->execute(['run_id'=>$runId]);
    $products=$stmt->fetchAll();
    $counts=['aman'=>0,'menipis'=>0,'kritis'=>0,'perlu_klasifikasi'=>0];
    foreach ($products as &$p) {
        foreach (['product_id','stock_qty','minimum_stock','monthly_sales'] as $k) $p[$k]=(int)$p[$k];
        $p['stock_ratio']=$p['stock_ratio']!==null?(float)$p['stock_ratio']:($p['minimum_stock']>0?$p['stock_qty']/$p['minimum_stock']:null);
        $p['stock_resilience_days']=$p['stock_resilience_days']!==null?(float)$p['stock_resilience_days']:($p['monthly_sales']>0?($p['stock_qty']*30/$p['monthly_sales']):null);
        $status=(string)$p['classification_status']; if(isset($counts[$status])) $counts[$status]++;
        if (!$runId) $p['decision_path']=null;
    }
    unset($p);

    $evaluation=null;
    if ($latestRun) {
        $modelStmt=$pdo->prepare("SELECT m.algorithm_name,m.model_version,m.accuracy,m.precision_score,m.recall_score,m.f1_score,m.confusion_matrix,m.training_sample_count,m.testing_sample_count
            FROM dt_models m WHERE m.model_id=:model_id LIMIT 1");
        $modelStmt->execute(['model_id'=>(int)$latestRun['model_id']]);
        $model=$modelStmt->fetch();
        if ($model) {
            $matrix=null;
            if (!empty($model['confusion_matrix'])) { $decoded=json_decode($model['confusion_matrix'],true); if (is_array($decoded)) $matrix=$decoded; }
            $evaluation=[
                'algorithm_name'=>$model['algorithm_name'],'model_version'=>$model['model_version'],
                'accuracy'=>$model['accuracy']!==null?(float)$model['accuracy']:null,
                'precision'=>$model['precision_score']!==null?(float)$model['precision_score']:null,
                'recall'=>$model['recall_score']!==null?(float)$model['recall_score']:null,
                'f1'=>$model['f1_score']!==null?(float)$model['f1_score']:null,
                'confusion_matrix'=>$matrix,'training_sample_count'=>(int)$model['training_sample_count'],
                'testing_sample_count'=>(int)$model['testing_sample_count']
            ];
        }
    }
    jsonResponse(['success'=>true,'message'=>'Hasil klasifikasi berhasil dimuat.','data'=>[
        'products'=>$products,'counts'=>$counts,'latest_run'=>$latestRun?:null,'evaluation'=>$evaluation
    ]]);
} catch (PDOException $e) {
    error_log('[OWNER CLASSIFICATION API] '.$e->getMessage());
    jsonResponse(['success'=>false,'message'=>'Gagal memuat hasil klasifikasi.'],500);
}
