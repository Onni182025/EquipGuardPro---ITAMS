<?php require_once __DIR__ . '/../src/auth.php'; require_login(); require_once __DIR__ . '/../src/db.php'; include __DIR__ . '/../templates/header.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name = $_POST['name']; $email = $_POST['email']; $pass = password_hash($_POST['password'], PASSWORD_BCRYPT); $role = $_POST['role']; $office = $_POST['office_id'];
    pdo()->prepare('INSERT INTO users (name,email,password,role,office_id) VALUES (?,?,?,?,?)')->execute([$name,$email,$pass,$role,$office]);
    header('Location: users.php'); exit;
}
$offices = pdo()->query('SELECT * FROM offices')->fetchAll();
?>
<h2>Add User</h2>
<form method="post">
<label>Name: <input name="name" required></label><br>
<label>Email: <input type="email" name="email" required></label><br>
<label>Password: <input name="password" required></label><br>
<label>Role: <select name="role"><option value="user">User</option><option value="admin">Admin</option></select></label><br>
<label>Office: <select name="office_id"><?php foreach($offices as $o) echo '<option value="'.$o['id'].'">'.$o['name'].'</option>'; ?></select></label><br>
<button type="submit">Create</button>
</form>
<?php include __DIR__ . '/../templates/footer.php'; ?>