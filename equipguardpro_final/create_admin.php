<?php
require __DIR__ . '/src/db.php';
$email = 'admin@equipguard.local';
$password = 'password123';
$name = 'System Admin';
$role = 'admin';
$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = pdo()->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "Admin already exists\n";
    exit;
}
pdo()->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)')->execute([$name,$email,$hash,$role]);
echo "Admin user created: {$email} / {$password}\n";
