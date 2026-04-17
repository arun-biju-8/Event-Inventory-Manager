CREATE DATABASE stagekit;

USE stagekit;

CREATE TABLE IF NOT EXISTS equipment (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(100) NOT NULL,
  subcategory VARCHAR(100) DEFAULT NULL,
  details TEXT DEFAULT NULL,
  quantity INT NOT NULL DEFAULT 0,
  unit VARCHAR(30) DEFAULT 'pcs',
  item_condition ENUM('New','Good','Fair','Need Service') DEFAULT 'Good',
  remarks TEXT DEFAULT NULL
);
