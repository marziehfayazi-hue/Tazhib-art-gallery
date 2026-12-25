-- TAZHIB v2 migration for an existing tazhib_db database.
-- Back up the database before running. Safe to re-run.
USE tazhib_db;

SET @db_name = DATABASE();
SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='artworks' AND COLUMN_NAME='work_date')=0,
  'ALTER TABLE artworks ADD COLUMN work_date VARCHAR(100) NULL', 'SELECT 1');
PREPARE tazhib_stmt FROM @sql; EXECUTE tazhib_stmt; DEALLOCATE PREPARE tazhib_stmt;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='artworks' AND COLUMN_NAME='collection_name')=0,
  'ALTER TABLE artworks ADD COLUMN collection_name VARCHAR(180) NULL', 'SELECT 1');
PREPARE tazhib_stmt FROM @sql; EXECUTE tazhib_stmt; DEALLOCATE PREPARE tazhib_stmt;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='artworks' AND COLUMN_NAME='source_url')=0,
  'ALTER TABLE artworks ADD COLUMN source_url VARCHAR(500) NULL', 'SELECT 1');
PREPARE tazhib_stmt FROM @sql; EXECUTE tazhib_stmt; DEALLOCATE PREPARE tazhib_stmt;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='artworks' AND COLUMN_NAME='license_note')=0,
  'ALTER TABLE artworks ADD COLUMN license_note VARCHAR(255) NULL', 'SELECT 1');
PREPARE tazhib_stmt FROM @sql; EXECUTE tazhib_stmt; DEALLOCATE PREPARE tazhib_stmt;

CREATE TABLE IF NOT EXISTS login_attempts (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  ip_hash CHAR(64) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB;
