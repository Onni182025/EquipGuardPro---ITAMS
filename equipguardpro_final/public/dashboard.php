<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php'; ?>
<?php include __DIR__ . '/../templates/header.php'; ?>
<h1>EquipGuardPro Dashboard</h1>
<div>
  <div>
    <h3>Summary</h3>
    <?php
    $tot = pdo()->query('SELECT COUNT(*) AS c FROM assets WHERE is_deleted=0')->fetch()['c'];
    $issued = pdo()->query("SELECT COUNT(*) AS c FROM assets WHERE status='issued' AND is_deleted=0")->fetch()['c'];
    $available = pdo()->query("SELECT COUNT(*) AS c FROM assets WHERE status='available' AND is_deleted=0")->fetch()['c'];
    $maintenance = pdo()->query("SELECT COUNT(*) AS c FROM assets WHERE status='maintenance' AND is_deleted=0")->fetch()['c'];
    $retired = pdo()->query("SELECT COUNT(*) AS c FROM assets WHERE status='retired' AND is_deleted=0")->fetch()['c'];
    ?>
    <ul>
      <li>Total Assets: <?php echo $tot; ?></li>
      <li>Issued: <?php echo $issued; ?></li>
      <li>Available: <?php echo $available; ?></li>
      <li>Maintenance: <?php echo $maintenance; ?></li>
      <li>Retired: <?php echo $retired; ?></li>
    </ul>
  </div>
  <div style="width:600px">
    <canvas id="statusChart"></canvas>
  </div>
</div>

<h3>Recent Transactions</h3>
<table border="1" cellpadding="4">
<tr><th>ID</th><th>Asset</th><th>Type</th><th>User</th><th>Date</th></tr>
<?php
$stmt = pdo()->query('SELECT at.id, a.asset_name, at.type, u.name AS user_name, at.performed_at FROM asset_transactions at LEFT JOIN assets a ON a.id=at.asset_id LEFT JOIN users u ON u.id=at.user_id ORDER BY at.performed_at DESC LIMIT 10');
foreach($stmt->fetchAll() as $r){
    echo '<tr><td>'.$r['id'].'</td><td>'.$r['asset_name'].'</td><td>'.$r['type'].'</td><td>'.$r['user_name'].'</td><td>'.$r['performed_at'].'</td></tr>';
}
?>
</table>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('statusChart').getContext('2d');
const data = {
    labels: ['Issued','Available','Maintenance','Retired'],
    datasets: [{ label: 'Assets', data: [<?php echo $issued; ?>,<?php echo $available; ?>,<?php echo $maintenance; ?>,<?php echo $retired; ?>] }]
};
new Chart(ctx, { type: 'pie', data: data });
</script>

<?php include __DIR__ . '/../templates/footer.php'; ?>
