-- BUOI 5: Chi muc ho tro tim kiem / loc / sap xep.
-- Chay tren database shop_db da co du lieu. Script co the chay lai an toan.
USE shop_db;

SET @idx_exists = (SELECT COUNT(1) FROM information_schema.statistics
                   WHERE table_schema = DATABASE() AND table_name = 'products' AND index_name = 'idx_products_name');
SET @sql = IF(@idx_exists = 0, 'CREATE INDEX idx_products_name ON products (name)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @idx_exists = (SELECT COUNT(1) FROM information_schema.statistics
                   WHERE table_schema = DATABASE() AND table_name = 'products' AND index_name = 'idx_products_brand');
SET @sql = IF(@idx_exists = 0, 'CREATE INDEX idx_products_brand ON products (brand)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @idx_exists = (SELECT COUNT(1) FROM information_schema.statistics
                   WHERE table_schema = DATABASE() AND table_name = 'products' AND index_name = 'idx_products_price');
SET @sql = IF(@idx_exists = 0, 'CREATE INDEX idx_products_price ON products (price)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @idx_exists = (SELECT COUNT(1) FROM information_schema.statistics
                   WHERE table_schema = DATABASE() AND table_name = 'products' AND index_name = 'idx_products_sold_count');
SET @sql = IF(@idx_exists = 0, 'CREATE INDEX idx_products_sold_count ON products (sold_count)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
