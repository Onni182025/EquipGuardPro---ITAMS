<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php'; include __DIR__ . '/../templates/header.php';
$id = $_GET['id'] ?? null;
$asset = null;
if ($id) { $stmt = pdo()->prepare('SELECT * FROM assets WHERE id=?'); $stmt->execute([$id]); $asset = $stmt->fetch(); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tag = $_POST['asset_tag']; $name = $_POST['asset_name']; $status = $_POST['status']; $office = $_POST['office_id'];
    if (empty($_POST['id'])) {
        $stmt = pdo()->prepare('INSERT INTO assets (asset_tag,asset_name,status,office_id) VALUES (?,?,?,?)');
        $stmt->execute([$tag,$name,$status,$office]);
        header('Location: assets.php'); exit;
    } else {
        $stmt = pdo()->prepare('UPDATE assets SET asset_tag=?,asset_name=?,status=?,office_id=?,updated_at=NOW() WHERE id=?');
        $stmt->execute([$tag,$name,$status,$office,$_POST['id']]);
        header('Location: assets.php'); exit;
    }
}
$offices = pdo()->query('SELECT * FROM offices')->fetchAll();
?>
<h2><?php echo $asset ? 'Edit' : 'Add'; ?> Asset</h2>
<form method="post">
<input type="hidden" name="id" value="<?php echo $asset['id'] ?? ''; ?>">
<label>Asset Tag: <input name="asset_tag" required value="<?php echo $asset['asset_tag'] ?? ''; ?>"></label><br>
<label>Asset Name: <input name="asset_name" required value="<?php echo $asset['asset_name'] ?? ''; ?>"></label><br>
<label>Status: <select name="status"><option value="available">Available</option><option value="issued">Issued</option><option value="maintenance">Maintenance</option><option value="retired">Retired</option></select></label><br>
<label>Office: <select name="office_id"><?php foreach($offices as $o) echo '<option value="'.$o['id'].'" '.(($asset && $asset['office_id']==$o['id'])?'selected':'').'>'.$o['name'].'</option>'; ?></select></label><br>
<button type="submit">Save</button>
</form>
<?php include __DIR__ . '/../templates/footer.php'; ?>
