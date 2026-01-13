-- MySQL-kompatibles Update-Skript (idempotent)
-- Fügt fehlende Spalten/Tabellen hinzu, ohne IF NOT EXISTS bei ADD COLUMN.
-- Voraussetzung: richtige DB ist per USE <db>; ausgewählt.

SET @db := DATABASE();

CREATE TABLE IF NOT EXISTS order_parts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  artikel VARCHAR(255) NOT NULL,
  bestellt_am DATE NULL,
  bei VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS vehicle_works (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT UNSIGNED NOT NULL,
  arbeit VARCHAR(255) NOT NULL,
  fahrzeugteil VARCHAR(255) NULL,
  bemerkung TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- orders.hu_dauer
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='hu_dauer';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN hu_dauer VARCHAR(15) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.uebergabe_real
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='uebergabe_real';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN uebergabe_real DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.kaufvertrag_storniert
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='kaufvertrag_storniert';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN kaufvertrag_storniert TINYINT(1) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.kaufvertrag_datei
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='kaufvertrag_datei';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN kaufvertrag_datei VARCHAR(255) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.kv_nummer
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='kv_nummer';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN kv_nummer VARCHAR(60) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.audaris_nummer
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='audaris_nummer';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN audaris_nummer VARCHAR(60) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.formel_kunde
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='formel_kunde';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN formel_kunde VARCHAR(60) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.formel_auftrag
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='formel_auftrag';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN formel_auftrag VARCHAR(60) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.sonstige_arbeiten
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='sonstige_arbeiten';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN sonstige_arbeiten TEXT NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.inzahlungnahme_wahl
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='inzahlungnahme_wahl';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN inzahlungnahme_wahl VARCHAR(60) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.nachtrag_text
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='nachtrag_text';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN nachtrag_text TEXT NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.nachtrag_gesendet_am
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='nachtrag_gesendet_am';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN nachtrag_gesendet_am DATETIME NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.uebergabe_bereit_vu_datum
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='uebergabe_bereit_vu_datum';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN uebergabe_bereit_vu_datum DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.uebergabe_bereit_fa_datum
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='uebergabe_bereit_fa_datum';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN uebergabe_bereit_fa_datum DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.uebergabe_bereit_ta_datum
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='uebergabe_bereit_ta_datum';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN uebergabe_bereit_ta_datum DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.ablage_erledigt_datum
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='ablage_erledigt_datum';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN ablage_erledigt_datum DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- orders.prozess_status
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='orders' AND COLUMN_NAME='prozess_status';
SET @sql := IF(@col_exists=0, 'ALTER TABLE orders ADD COLUMN prozess_status JSON NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.herkunft
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='herkunft';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN herkunft VARCHAR(50) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.gutachten
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='gutachten';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN gutachten VARCHAR(60) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.b2b_fahrzeug
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='b2b_fahrzeug';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN b2b_fahrzeug TINYINT(1) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.fahrzeug_bezahlt
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='fahrzeug_bezahlt';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN fahrzeug_bezahlt TINYINT(1) NOT NULL DEFAULT 0', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.fahrzeug_bezahlt_datum
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='fahrzeug_bezahlt_datum';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN fahrzeug_bezahlt_datum DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.verkaufsbereit_datum
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='verkaufsbereit_datum';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN verkaufsbereit_datum DATE NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.fahrzeug_datei
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='fahrzeug_datei';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN fahrzeug_datei VARCHAR(255) NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- vehicles.prozess_status
SELECT COUNT(*) INTO @col_exists FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='vehicles' AND COLUMN_NAME='prozess_status';
SET @sql := IF(@col_exists=0, 'ALTER TABLE vehicles ADD COLUMN prozess_status JSON NULL', 'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
