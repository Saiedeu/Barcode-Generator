<?php
/**
 * Database Schema Setup
 */

require_once 'config.php';

function createTables() {
    global $pdo;
    
    try {
        // Settings table
        $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(255) UNIQUE NOT NULL,
            setting_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // SEO settings table
        $pdo->exec("CREATE TABLE IF NOT EXISTS seo_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            meta_title VARCHAR(255),
            meta_description TEXT,
            meta_keywords TEXT,
            google_analytics VARCHAR(255),
            google_verification VARCHAR(255),
            bing_verification VARCHAR(255),
            facebook_pixel VARCHAR(255),
            facebook_app_id VARCHAR(255),
            twitter_site VARCHAR(255),
            favicon_path VARCHAR(255),
            og_image_path VARCHAR(255),
            twitter_image_path VARCHAR(255),
            robots_content TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Barcode Statistics table
        $pdo->exec("CREATE TABLE IF NOT EXISTS barcode_statistics (
            id INT AUTO_INCREMENT PRIMARY KEY,
            barcode_type ENUM('CODE128', 'EAN13', 'EAN8', 'UPC', 'ISBN', 'CODE39', 'ITF14', 'MSI', 'pharmacode', 'codabar') NOT NULL,
            ip_address VARCHAR(45),
            user_agent TEXT,
            country VARCHAR(100),
            city VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_created_at (created_at),
            INDEX idx_barcode_type (barcode_type),
            INDEX idx_ip_address (ip_address)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Admin users table
        $pdo->exec("CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) UNIQUE NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            is_active BOOLEAN DEFAULT TRUE,
            last_login TIMESTAMP NULL,
            login_attempts INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Site analytics table
        $pdo->exec("CREATE TABLE IF NOT EXISTS site_analytics (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_url VARCHAR(500),
            ip_address VARCHAR(45),
            user_agent TEXT,
            referer VARCHAR(500),
            country VARCHAR(100),
            city VARCHAR(100),
            visit_date DATE,
            visit_time TIME,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_visit_date (visit_date),
            INDEX idx_page_url (page_url),
            INDEX idx_ip_address (ip_address)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Insert default admin user if not exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM admin_users WHERE username = ?");
        $stmt->execute(['QRCG']);
        
        if ($stmt->fetchColumn() == 0) {
            $hashedPassword = password_hash('MasumAhmed@10', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute(['QRCG', 'msa.masum.bd@gmail.com', $hashedPassword]);
        }

        // Insert default settings
        $defaultSettings = [
            'site_name' => 'Professional Barcode Generator',
            'site_description' => 'Create stunning and customizable high-quality barcodes in seconds! Professional barcode generator with multiple formats and customization options.',
            'site_logo' => '',
            'header_color' => '#5D5CDE',
            'footer_color' => '#2c3e50',
            'footer_copyright' => '© 2025 Professional Barcode Generator. All Rights Reserved.',
            'contact_email' => 'msa.masum.bd@gmail.com',
            'contact_phone' => '+974-66489944',
            'enable_analytics' => '1',
            'maintenance_mode' => '0'
        ];

        foreach ($defaultSettings as $key => $value) {
            $stmt = $pdo->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (?, ?)");
            $stmt->execute([$key, $value]);
        }

        // Insert default SEO settings
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM seo_settings");
        $stmt->execute();
        
        if ($stmt->fetchColumn() == 0) {
            $stmt = $pdo->prepare("INSERT INTO seo_settings (
                meta_title, meta_description, meta_keywords, robots_content
            ) VALUES (?, ?, ?, ?)");
            
            $stmt->execute([
                'Barcode Generator | Create Your Free Barcodes',
                'Professional Barcode Generator for creating high-quality barcodes in multiple formats including CODE128, EAN13, UPC, ISBN and more. Download in high print quality.',
                'barcode generator, free barcode generator, create barcode online, barcode tool, generate barcode, professional barcodes, custom barcode, CODE128, EAN13, UPC, ISBN',
                "User-agent: *\nAllow: /\nSitemap: " . SITE_URL . "/sitemap.xml"
            ]);
        }

        return true;
        
    } catch (PDOException $e) {
        error_log("Database setup error: " . $e->getMessage());
        return false;
    }
}

// Auto-create tables on first run
createTables();
?>