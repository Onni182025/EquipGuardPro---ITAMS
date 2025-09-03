<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php'; include __DIR__ . '/../templates/header.php'; ?>
<h2>Assets</h2>
<p><a href="asset_form.php">Add Asset</a> | <a href="export_assets.php">Export CSV</a></p>
<table border="1" cellpadding="4">
<tr><th>ID</th><th>Tag</th><th>Name</th><th>Status</th><th>Office</th><th>Actions</th></tr>
<?php
$stmt = pdo()->query('SELECT a.*, o.name as office_name FROM assets a LEFT JOIN offices o ON o.id=a.office_id WHERE a.is_deleted=0 ORDER BY a.created_at DESC');
foreach($stmt->fetchAll() as $a){
    echo '<tr><td>'.$a['id'].'</td><td>'.$a['asset_tag'].'</td><td>'.$a['asset_name'].'</td><td>'.$a['status'].'</td><td>'.$a['office_name'].'</td><td><a href="asset_view.php?id='.$a['id'].'">View</a> | <a href="asset_form.php?id='.$a['id'].'">Edit</a></td></tr>';
}
?>
</table>
<?php include __DIR__ . '/../templates/footer.php'; ?>
