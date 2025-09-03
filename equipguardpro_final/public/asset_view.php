<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php'; include __DIR__ . '/../templates/header.php';
$id = $_GET['id'] ?? null;
if (!$id) { echo 'No ID'; exit; }
$stmt = pdo()->prepare('SELECT a.*, o.name as office_name FROM assets a LEFT JOIN offices o ON o.id=a.office_id WHERE a.id=?');
$stmt->execute([$id]); $a = $stmt->fetch();
if (!$a) { echo 'Asset not found'; exit; }
?>
<h2>Asset: <?php echo htmlspecialchars($a['asset_name']); ?></h2>
<ul>
  <li>Tag: <?php echo htmlspecialchars($a['asset_tag']); ?></li>
  <li>Serial: <?php echo htmlspecialchars($a['serial_number']); ?></li>
  <li>Status: <?php echo $a['status']; ?></li>
  <li>Office: <?php echo $a['office_name']; ?></li>
</ul>
<p><a href="/public/qrcodes/<?php echo $a['asset_tag']; ?>.png" target="_blank">Open QR Code</a> (if generated)</p>
<?php include __DIR__ . '/../templates/footer.php'; ?>
