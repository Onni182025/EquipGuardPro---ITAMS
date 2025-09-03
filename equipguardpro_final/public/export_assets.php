<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php';
$rows = pdo()->query('SELECT asset_tag,asset_name,category,brand,model,serial_number,status,created_at FROM assets WHERE is_deleted=0')->fetchAll();
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="assets_export.csv"');
$out = fopen('php://output','w');
fputcsv($out, array_keys($rows[0] ?? ['asset_tag','asset_name']));
foreach($rows as $r) fputcsv($out, $r);
fclose($out);
exit;
