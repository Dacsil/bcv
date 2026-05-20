-- ============================================================
--  Bike Concept Vault — MySQL Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS bike_concept_vault
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE bike_concept_vault;

-- ── Motorcycles ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS motorcycles (
  id            INT          UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  brand         VARCHAR(80)  NOT NULL,
  edition       VARCHAR(120) DEFAULT '',
  category      ENUM('Pinoy','Indo','Malay','Thai','Vans') NOT NULL DEFAULT 'Pinoy',
  price         DECIMAL(10,2) NOT NULL DEFAULT 0,
  description   TEXT,
  emoji         VARCHAR(10)  DEFAULT '🏍️',
  title_red     VARCHAR(60)  DEFAULT '',
  title_white   VARCHAR(60)  DEFAULT '',
  image_path    VARCHAR(255) DEFAULT NULL,
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Color Variants ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS color_variants (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  motorcycle_id   INT UNSIGNED NOT NULL,
  color_name      VARCHAR(60)  NOT NULL,
  emoji           VARCHAR(10)  DEFAULT '🏍️',
  sort_order      TINYINT      DEFAULT 0,
  FOREIGN KEY (motorcycle_id) REFERENCES motorcycles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Sample Data ──────────────────────────────────────────────
INSERT INTO motorcycles (name, brand, edition, category, price, description, emoji, title_red, title_white) VALUES
('SUZUKI RAIDER 150 FI', 'Suzuki', 'Underbone Edition', 'Pinoy', 1348.00,
 'Inspired by iconic design built for performance. The all-new 2024 Raider delivers style, power, and everyday comfort.',
 '🏍️', 'Suzuk', 'i'),
('CLICK 2024 V2.0 PF', 'Honda', 'Scooter Edition', 'Thai', 1348.00,
 'Inspired by iconic design built for performance. The all-new Click 2024 PF delivers style, power, and everyday comfort.',
 '🛵', 'Cli', 'ck'),
('VARIO 160 CC', 'Honda', 'Maxi Scooter Edition', 'Indo', 1890.00,
 'Bold aerodynamic lines and a powerful 160cc engine make the Vario the king of Indonesian streets.',
 '🛵', 'Var', 'io');

INSERT INTO color_variants (motorcycle_id, color_name, emoji, sort_order) VALUES
(1,'White','🏍️',0),(1,'Black','🏍️',1),(1,'Red','🏍️',2),(1,'Blue','🏍️',3),(1,'Green','🏍️',4),
(2,'Pearl White','🛵',0),(2,'Matte Black','🛵',1),(2,'Racing Red','🛵',2),(2,'Sporty Blue','🛵',3),(2,'Cement Gray','🛵',4),
(3,'White','🛵',0),(3,'Black','🛵',1),(3,'Red','🛵',2),(3,'Blue','🛵',3);
