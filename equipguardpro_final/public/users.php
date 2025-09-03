<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php'; include __DIR__ . '/../templates/header.php';
$users = pdo()->query('SELECT u.*, o.name as office_name FROM users u LEFT JOIN offices o ON o.id=u.office_id ORDER BY u.created_at DESC')->fetchAll();
?>
<h2>Users</h2>
<p><a href="user_form.php">Add User</a></p>
<table border="1"><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Office</th></tr>
<?php foreach($users as $u) echo '<tr><td>'.$u['id'].'</td><td>'.$u['name'].'</td><td>'.$u['email'].'</td><td>'.$u['role'].'</td><td>'.$u['office_name'].'</td></tr>'; ?>
</table>
<?php include __DIR__ . '/../templates/footer.php'; ?>