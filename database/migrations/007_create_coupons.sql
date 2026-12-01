-- BUOI 7: Khuyen mai va tinh tien o may chu
-- Chay mot lan tren database shop_db da su dung tu cac buoi truoc.
CREATE TABLE IF NOT EXISTS coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    type ENUM('percent','fixed') NOT NULL,
    value DECIMAL(12,2) NOT NULL,
    min_order DECIMAL(12,2) NOT NULL DEFAULT 0,
    max_discount DECIMAL(12,2) NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    usage_limit INT NOT NULL DEFAULT 0,
    used_count INT NOT NULL DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_coupons_status_dates (status, start_date, end_date),
    INDEX idx_coupons_usage (usage_limit, used_count)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- INSERT IGNORE de co the chay lai migration ma khong trung ma.
INSERT IGNORE INTO coupons
(code, type, value, min_order, max_discount, start_date, end_date, usage_limit, used_count, status)
VALUES
('SALE10', 'percent', 10, 200000, 50000, '2026-01-01', '2026-12-31', 0, 0, 'active'),
('GIAM50K', 'fixed', 50000, 300000, NULL, '2026-01-01', '2026-12-31', 100, 0, 'active'),
('HETHAN2025', 'percent', 20, 0, NULL, '2025-01-01', '2025-12-31', 0, 0, 'active'),
('HETLUOT', 'fixed', 20000, 0, NULL, '2026-01-01', '2026-12-31', 5, 5, 'active');
