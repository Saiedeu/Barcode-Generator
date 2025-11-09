-- Barcode Generator Database Schema
-- Database: if0_38846720_BARCG
-- Version: 1.0.0
-- Character Set: utf8mb4_unicode_ci

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Database charset and collation
ALTER DATABASE `if0_38846720_BARCG` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `idx_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Professional Barcode Generator'),
('site_description', 'Create stunning and customizable high-quality barcodes in seconds! Professional barcode generator with logos, colors, and frames.'),
('site_logo', ''),
('header_color', '#5D5CDE'),
('footer_color', '#2c3e50'),
('footer_copyright', '© 2025 Professional Barcode Generator. All Rights Reserved.'),
('contact_email', 'msa.masum.bd@gmail.com'),
('contact_phone', '+974-66489944'),
('enable_analytics', '1'),
('maintenance_mode', '0');

-- --------------------------------------------------------

--
-- Table structure for table `seo_settings`
--

DROP TABLE IF EXISTS `seo_settings`;
CREATE TABLE `seo_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_analytics` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_verification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bing_verification` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_pixel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_app_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_site` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots_content` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seo_settings`
--

INSERT INTO `seo_settings` (`meta_title`, `meta_description`, `meta_keywords`, `robots_content`) VALUES
('Barcode Generator | Create Your Free Barcodes',
'Professional Barcode Generator for creating high-quality barcodes in multiple formats including CODE128, EAN13, UPC, ISBN and more. Download in high print quality.',
'barcode generator, free barcode generator, create barcode online, barcode tool, generate barcode, professional barcodes, custom barcode, barcode with logo',
'User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /includes/\nDisallow: /logs/\nSitemap: https://create-qrcode.rf.gd/sitemap.xml');

-- --------------------------------------------------------

--
-- Table structure for table `barcode_statistics`
--

DROP TABLE IF EXISTS `barcode_statistics`;
CREATE TABLE `barcode_statistics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode_type` enum('CODE128','EAN13','UPC','ISBN','CODE39','ITF14') COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_barcode_type` (`barcode_type`),
  KEY `idx_ip_address` (`ip_address`),
  KEY `idx_country` (`country`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `login_attempts` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_email` (`email`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`username`, `email`, `password`, `is_active`) VALUES
('QRCG', 'msa.masum.bd@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);

-- Note: Default password is 'MasumAhmed@10' - CHANGE THIS AFTER FIRST LOGIN!

-- --------------------------------------------------------

--
-- Table structure for table `site_analytics`
--

DROP TABLE IF EXISTS `site_analytics`;
CREATE TABLE `site_analytics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `referer` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `visit_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_visit_date` (`visit_date`),
  KEY `idx_page_url` (`page_url`(255)),
  KEY `idx_ip_address` (`ip_address`),
  KEY `idx_country` (`country`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `error_logs`
--

DROP TABLE IF EXISTS `error_logs`;
CREATE TABLE `error_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `error_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `line_number` int(11) DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_uri` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_error_type` (`error_type`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_ip_address` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `backup_logs`
--

DROP TABLE IF EXISTS `backup_logs`;
CREATE TABLE `backup_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `backup_type` enum('manual','automatic','scheduled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual',
  `backup_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `backup_size` bigint(20) DEFAULT NULL,
  `status` enum('success','failed','in_progress') COLLATE utf8mb4_unicode_ci DEFAULT 'in_progress',
  `error_message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `fk_backup_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `file_uploads`
--

DROP TABLE IF EXISTS `file_uploads`;
CREATE TABLE `file_uploads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` bigint(20) NOT NULL,
  `file_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'general',
  `uploaded_by` int(11) DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_file_name` (`file_name`),
  KEY `idx_category` (`category`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_is_active` (`is_active`),
  KEY `fk_uploaded_by` (`uploaded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
--

DROP TABLE IF EXISTS `security_logs`;
CREATE TABLE `security_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` enum('low','medium','high','critical') COLLATE utf8mb4_unicode_ci DEFAULT 'medium',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_uri` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `additional_data` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_severity` (`severity`),
  KEY `idx_ip_address` (`ip_address`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Adding Foreign Key Constraints
--

ALTER TABLE `backup_logs`
  ADD CONSTRAINT `fk_backup_created_by` FOREIGN KEY (`created_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

ALTER TABLE `file_uploads`
  ADD CONSTRAINT `fk_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

ALTER TABLE `security_logs`
  ADD CONSTRAINT `fk_security_user_id` FOREIGN KEY (`user_id`) REFERENCES `admin_users` (`id`) ON DELETE SET NULL;

-- --------------------------------------------------------

--
-- Create Views for Analytics
--

-- Daily QR Statistics View
CREATE OR REPLACE VIEW `daily_qr_stats` AS
SELECT 
    DATE(created_at) as date,
    qr_type,
    COUNT(*) as count,
    COUNT(DISTINCT ip_address) as unique_users
FROM qr_statistics 
GROUP BY DATE(created_at), qr_type
ORDER BY date DESC, count DESC;

-- Monthly Analytics View
CREATE OR REPLACE VIEW `monthly_analytics` AS
SELECT 
    YEAR(created_at) as year,
    MONTH(created_at) as month,
    DATE_FORMAT(created_at, '%Y-%m') as month_year,
    COUNT(*) as total_qr_codes,
    COUNT(DISTINCT ip_address) as unique_visitors,
    COUNT(DISTINCT country) as countries_reached
FROM qr_statistics 
GROUP BY YEAR(created_at), MONTH(created_at)
ORDER BY year DESC, month DESC;

-- Popular QR Types View
CREATE OR REPLACE VIEW `popular_qr_types` AS
SELECT 
    qr_type,
    COUNT(*) as total_generated,
    COUNT(DISTINCT ip_address) as unique_users,
    ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM qr_statistics)), 2) as percentage,
    MAX(created_at) as last_generated
FROM qr_statistics 
GROUP BY qr_type
ORDER BY total_generated DESC;

-- --------------------------------------------------------

--
-- Create Stored Procedures
--

DELIMITER $$

-- Procedure to clean old analytics data
CREATE PROCEDURE CleanOldAnalytics(IN days_to_keep INT)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    DELETE FROM site_analytics 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_to_keep DAY);
    
    DELETE FROM qr_statistics 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_to_keep DAY);
    
    DELETE FROM error_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
    
    DELETE FROM security_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
    
    COMMIT;
END$$

-- Procedure to get dashboard statistics
CREATE PROCEDURE GetDashboardStats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM barcode_statistics) as total_barcodes,
        (SELECT COUNT(*) FROM barcode_statistics WHERE DATE(created_at) = CURDATE()) as today_barcodes,
        (SELECT COUNT(*) FROM site_analytics) as total_visits,
        (SELECT COUNT(*) FROM site_analytics WHERE visit_date = CURDATE()) as today_visits,
        (SELECT COUNT(DISTINCT country) FROM qr_statistics WHERE country IS NOT NULL AND country != 'Unknown') as countries_reached,
        (SELECT COUNT(DISTINCT ip_address) FROM qr_statistics) as unique_users;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Create Triggers for Automatic Logging
--

DELIMITER $$

-- Trigger to log admin user changes
CREATE TRIGGER admin_user_changes 
AFTER UPDATE ON admin_users
FOR EACH ROW
BEGIN
    IF OLD.password != NEW.password THEN
        INSERT INTO security_logs (event_type, severity, description, user_id, ip_address) 
        VALUES ('password_change', 'medium', 'Admin password changed', NEW.id, @user_ip);
    END IF;
    
    IF OLD.is_active != NEW.is_active THEN
        INSERT INTO security_logs (event_type, severity, description, user_id, ip_address) 
        VALUES ('account_status_change', 'high', 
                CONCAT('Admin account ', IF(NEW.is_active, 'activated', 'deactivated')), 
                NEW.id, @user_ip);
    END IF;
END$$

-- Trigger to log settings changes
CREATE TRIGGER settings_changes 
AFTER UPDATE ON settings
FOR EACH ROW
BEGIN
    INSERT INTO security_logs (event_type, severity, description, additional_data) 
    VALUES ('settings_change', 'low', 
            CONCAT('Setting changed: ', NEW.setting_key), 
            JSON_OBJECT('old_value', OLD.setting_value, 'new_value', NEW.setting_value));
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Sample Data for Testing (Optional)
--

-- Insert sample QR statistics for testing
INSERT INTO `qr_statistics` (`qr_type`, `ip_address`, `country`, `city`) VALUES
('url', '192.168.1.1', 'Bangladesh', 'Dhaka'),
('vcard', '192.168.1.2', 'Qatar', 'Doha'),
('email', '192.168.1.3', 'United States', 'New York'),
('text', '192.168.1.4', 'United Kingdom', 'London'),
('wifi', '192.168.1.5', 'Germany', 'Berlin'),
('phone', '192.168.1.6', 'France', 'Paris'),
('sms', '192.168.1.7', 'Canada', 'Toronto');

-- Insert sample site analytics
INSERT INTO `site_analytics` (`page_url`, `ip_address`, `country`, `city`, `visit_date`, `visit_time`) VALUES
('/', '192.168.1.1', 'Bangladesh', 'Dhaka', CURDATE(), CURTIME()),
('/', '192.168.1.2', 'Qatar', 'Doha', CURDATE(), CURTIME()),
('/', '192.168.1.3', 'United States', 'New York', CURDATE(), CURTIME());

-- --------------------------------------------------------

--
-- Index Optimization for Better Performance
--

-- Composite indexes for common queries
ALTER TABLE `qr_statistics` ADD INDEX `idx_type_date` (`qr_type`, `created_at`);
ALTER TABLE `qr_statistics` ADD INDEX `idx_country_date` (`country`, `created_at`);
ALTER TABLE `site_analytics` ADD INDEX `idx_date_page` (`visit_date`, `page_url`(100));

-- Full-text indexes for search functionality
ALTER TABLE `settings` ADD FULLTEXT(`setting_value`);
ALTER TABLE `seo_settings` ADD FULLTEXT(`meta_title`, `meta_description`, `meta_keywords`);

COMMIT;

-- --------------------------------------------------------

--
-- Final Notes
--

/*
Installation Instructions:

1. Import this SQL file into your database: if0_38846720_QRCG
2. Update the admin password after first login
3. Configure settings through the admin panel
4. Set up proper backup procedures
5. Monitor the error_logs and security_logs tables regularly

Default Admin Credentials:
- Username: QRCG
- Password: MasumAhmed@10
- Email: msa.masum.bd@gmail.com

IMPORTANT SECURITY NOTES:
- Change the default admin password immediately after installation
- Regularly backup your database
- Monitor security logs for suspicious activities
- Keep the system updated

Database Features:
- Full UTF-8 support for international characters
- Optimized indexes for fast queries
- Automatic logging and triggers
- Data cleanup procedures
- Analytics views for reporting
- Foreign key constraints for data integrity

Performance Optimization:
- Indexed columns for fast searches
- Composite indexes for complex queries
- Views for common analytics queries
- Stored procedures for batch operations
*/