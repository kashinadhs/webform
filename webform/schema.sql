-- Run with: mysql -u root -p < schema.sql
CREATE DATABASE IF NOT EXISTS webform_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webform_db;

CREATE TABLE IF NOT EXISTS submissions (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name   VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  phone       VARCHAR(20)  NOT NULL,
  course      VARCHAR(50)  NOT NULL,
  message     TEXT         NOT NULL,
  ip_address  VARCHAR(45)  NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email)
) ENGINE=InnoDB;

-- Use a dedicated least-privilege user instead of root:
-- CREATE USER 'webform_user'@'localhost' IDENTIFIED BY 'ChangeThisPassword!';
-- GRANT INSERT, SELECT ON webform_db.submissions TO 'webform_user'@'localhost';
-- FLUSH PRIVILEGES;
