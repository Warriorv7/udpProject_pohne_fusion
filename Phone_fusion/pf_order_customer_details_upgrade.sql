USE pf_db;

-- Run this once in phpMyAdmin > SQL for an existing Phone Fusion database.
ALTER TABLE `order`
    ADD COLUMN customer_name VARCHAR(120) NOT NULL DEFAULT '' AFTER status,
    ADD COLUMN customer_mobile VARCHAR(10) NOT NULL DEFAULT '' AFTER customer_name,
    ADD COLUMN customer_address VARCHAR(500) NOT NULL DEFAULT '' AFTER customer_mobile;
