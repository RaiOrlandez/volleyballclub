-- Add settings table for system configuration
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default maintenance mode setting
INSERT INTO settings (setting_key, setting_value) 
VALUES ('maintenance_mode', '0')
ON DUPLICATE KEY UPDATE setting_key = setting_key;
