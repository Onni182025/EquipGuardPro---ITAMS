CREATE DATABASE IF NOT EXISTS equipguardpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE equipguardpro;

CREATE TABLE offices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  office_id INT NULL,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE SET NULL
);

CREATE TABLE assets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  asset_tag VARCHAR(100) NOT NULL UNIQUE,
  asset_name VARCHAR(255) NOT NULL,
  category VARCHAR(100),
  brand VARCHAR(100),
  model VARCHAR(100),
  serial_number VARCHAR(150),
  purchase_date DATE,
  purchase_cost DECIMAL(12,2),
  status ENUM('available','issued','maintenance','retired') DEFAULT 'available',
  office_id INT NULL,
  notes TEXT,
  is_deleted TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE SET NULL
);

CREATE TABLE asset_transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  asset_id INT NOT NULL,
  user_id INT NULL,
  office_id INT NULL,
  type ENUM('issue','return') NOT NULL,
  notes TEXT,
  performed_by INT NOT NULL,
  performed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (asset_id) REFERENCES assets(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (office_id) REFERENCES offices(id) ON DELETE SET NULL,
  FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE audits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_name VARCHAR(100),
  record_id INT,
  action VARCHAR(50),
  old_data TEXT,
  new_data TEXT,
  changed_by INT,
  changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO offices (name) VALUES ('IT'),('HR'),('CS Dept.'),('Sales Dept.'),('QTP'),('Admin Dept.');

INSERT INTO assets (asset_tag,asset_name,category,brand,model,serial_number,purchase_date,purchase_cost,status,office_id,notes) VALUES
('TAG-001','Dell Latitude 7420','Laptop','Dell','Latitude 7420','SN12345','2023-01-15',120000.00,'available',1,'Company laptop'),
('TAG-002','HP ProDesk 600','Desktop','HP','ProDesk 600','SN54321','2022-06-10',45000.00,'issued',2,'Assigned to HR'),
('TAG-003','Epson Printer LQ','Printer','Epson','LQ-310','SN98765','2021-11-05',15000.00,'maintenance',3,'Requires service');

INSERT INTO asset_transactions (asset_id,user_id,office_id,type,notes,performed_by) VALUES
(2,NULL,2,'issue','Issued to HR staff',NULL),
(3,NULL,3,'return','Returned for servicing',NULL);
