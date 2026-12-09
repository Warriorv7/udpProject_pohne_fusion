USE pf_db;
SET @has_cost_price = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'cost_price');
SET @sql_cost_price = IF(@has_cost_price = 0, 'ALTER TABLE products ADD COLUMN cost_price DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER price', 'SELECT 1');
PREPARE stmt_cost_price FROM @sql_cost_price;
EXECUTE stmt_cost_price;
DEALLOCATE PREPARE stmt_cost_price;
