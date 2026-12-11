-- Run once in your TiDB Cloud ecommerce_db database after the base ecommerce_db.sql import.
UPDATE categories SET name='Mouse' WHERE name='Mice';
ALTER TABLE orders ADD COLUMN shipping_address TEXT NULL;
ALTER TABLE orders ADD COLUMN contact_number VARCHAR(30) NULL;
CREATE TABLE IF NOT EXISTS store_settings (
  setting_key VARCHAR(80) PRIMARY KEY,
  setting_value TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO store_settings(setting_key,setting_value) VALUES
('store_name','Overclock'),('support_email','support@overclock.test'),('shipping_fee','150'),('free_shipping_threshold','5000');
