#!/usr/bin/env bash
set -e
echo 'EquipGuardPro installer (AlmaLinux) - best effort'
sudo dnf install -y httpd mariadb-server php php-mysqlnd php-pdo php-gd php-mbstring php-xml php-zip unzip
sudo systemctl enable --now httpd mariadb
echo 'Run: sudo mysql_secure_installation' 
read -p 'MariaDB root user (default root): ' dbroot
mysql -u${dbroot} -p -e "CREATE DATABASE IF NOT EXISTS equipguardpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE USER IF NOT EXISTS 'equipuser'@'localhost' IDENTIFIED BY 'StrongPasswordHere'; GRANT ALL ON equipguardpro.* TO 'equipuser'@'localhost'; FLUSH PRIVILEGES;"
if [ -f sql/equipguard_schema.sql ]; then
  mysql -u${dbroot} -p equipguardpro < sql/equipguard_schema.sql
fi
sudo chown -R apache:apache .
sudo chmod -R 755 .
echo 'Run: php create_admin.php to create default admin (or it may already exist).'
echo 'Done.'
