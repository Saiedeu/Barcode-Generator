<?php
/**
 * Admin Settings Page
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'site_name' => trim($_POST['site_name'] ?? ''),
        'site_description' => trim($_POST['site_description'] ?? ''),
        'header_color' => $_POST['header_color'] ?? '#5D5CDE',
        'footer_color' => $_POST['footer_color'] ?? '#2c3e50',
        'footer_copyright' => trim($_POST['footer_copyright'] ?? ''),
        'contact_email' => trim($_POST['contact_email'] ?? ''),
        'contact_phone' => trim($_POST['contact_phone'] ?? ''),
        'enable_analytics' => isset($_POST['enable_analytics']) ? '1' : '0',
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0'
    ];
    
    $updated = 0;
    foreach ($settings as $key => $value) {
        if (updateSetting($key, $value)) {
            $updated++;
        }
    }
    
    // Handle logo upload
    if (!empty($_FILES['site_logo']['name'])) {
        $uploadResult = uploadFile($_FILES['site_logo'], '../uploads/logos');
        if ($uploadResult['success']) {
            updateSetting('site_logo', 'logos/' . $uploadResult['filename']);
            $updated++;
        } else {
            $error = 'Logo upload failed: ' . $uploadResult['message'];
        }
    }
    
    if ($updated > 0 && empty($error)) {
        $message = "Settings updated successfully! ($updated changes)";
    } elseif (empty($error)) {
        $error = 'No changes were made.';
    }
}

$admin = getCurrentAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Generator Settings - Admin Panel</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1a202c;
            line-height: 1.6;
        }
        
        .admin-header {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .admin-header h1 {
            color: #5D5CDE;
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .admin-nav {
            display: flex;
            gap: 2rem;
            margin-left: 2rem;
        }
        
        .admin-nav a {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .admin-nav a:hover, .admin-nav a.active {
            color: #5D5CDE;
            background: #f1f5f9;
        }
        
        .admin-user {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s;
        }
        
        .logout-btn:hover {
            background: #dc2626;
        }
        
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h2 {
            font-size: 1.8rem;
            color: #1a202c;
            margin-bottom: 0.5rem;
        }
        
        .page-header p {
            color: #64748b;
        }
        
        .settings-form {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .form-section {
            padding: 2rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .form-section:last-child {
            border-bottom: none;
        }
        
        .form-section h3 {
            font-size: 1.2rem;
            color: #1a202c;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-section h3 i {
            color: #5D5CDE;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #374151;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #5D5CDE;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .color-input {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .color-input input[type="color"] {
            width: 60px;
            height: 40px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .color-preview {
            flex: 1;
            padding: 8px 12px;
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-family: monospace;
            font-size: 0.9rem;
        }
        
        .file-upload {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        
        .file-upload-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: #f9fafb;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }
        
        .file-upload-label:hover {
            background: #f3f4f6;
            border-color: #5D5CDE;
        }
        
        .file-upload-label i {
            font-size: 2rem;
            color: #9ca3af;
            margin-bottom: 0.5rem;
        }
        
        .current-logo {
            max-width: 200px;
            max-height: 100px;
            border-radius: 8px;
            margin-top: 1rem;
            border: 2px solid #e5e7eb;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .save-btn {
            background: linear-gradient(135deg, #5D5CDE, #6366F1);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.2s;
        }
        
        .save-btn:hover {
            transform: translateY(-2px);
        }
        
        .form-actions {
            padding: 2rem;
            background: #f9fafb;
            text-align: right;
        }
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .admin-nav {
                margin-left: 0;
            }
            
            .admin-user {
                margin-left: 0;
            }
            
            .container {
                padding: 0 1rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-barcode"></i> Barcode Generator</h1>
        <nav class="admin-nav">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a>
            <a href="seo.php"><i class="fas fa-search"></i> SEO</a>
            <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
            <a href="file-manager.php"><i class="fas fa-folder"></i> Files</a>
        </nav>
        <div class="admin-user">
            <span>Welcome, <?php echo escape($admin['username']); ?></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="page-header">
            <h2><i class="fas fa-cog"></i> Site Settings</h2>
            <p>Configure your Barcode Generator website settings and appearance.</p>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo escape($message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo escape($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="settings-form">
            <!-- Basic Information -->
            <div class="form-section">
                <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="site_name">Site Name</label>
                        <input type="text" id="site_name" name="site_name" 
                               value="<?php echo escape(getSetting('site_name', 'Professional QR Code Generator')); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_email">Contact Email</label>
                        <input type="email" id="contact_email" name="contact_email" 
                               value="<?php echo escape(getSetting('contact_email', 'msa.masum.bd@gmail.com')); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="site_description">Site Description</label>
                    <textarea id="site_description" name="site_description" rows="3"><?php echo escape(getSetting('site_description', 'Create stunning and customizable high-quality QR codes in seconds!')); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="contact_phone">Contact Phone</label>
                    <input type="tel" id="contact_phone" name="contact_phone" 
                           value="<?php echo escape(getSetting('contact_phone', '+974-66489944')); ?>">
                </div>
            </div>
            
            <!-- Logo Upload -->
            <div class="form-section">
                <h3><i class="fas fa-image"></i> Site Logo</h3>
                <div class="form-group">
                    <label for="site_logo">Upload Logo</label>
                    <div class="file-upload">
                        <input type="file" id="site_logo" name="site_logo" accept="image/*">
                        <label for="site_logo" class="file-upload-label">
                            <div>
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div>Click to upload logo or drag and drop</div>
                                <small>PNG, JPG, GIF up to 5MB</small>
                            </div>
                        </label>
                    </div>
                    
                    <?php $currentLogo = getSetting('site_logo'); ?>
                    <?php if ($currentLogo): ?>
                        <img src="../uploads/<?php echo escape($currentLogo); ?>" alt="Current Logo" class="current-logo">
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Appearance -->
            <div class="form-section">
                <h3><i class="fas fa-palette"></i> Appearance</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="header_color">Header Color</label>
                        <div class="color-input">
                            <input type="color" id="header_color" name="header_color" 
                                   value="<?php echo escape(getSetting('header_color', '#5D5CDE')); ?>">
                            <input type="text" class="color-preview" 
                                   value="<?php echo escape(getSetting('header_color', '#5D5CDE')); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="footer_color">Footer Color</label>
                        <div class="color-input">
                            <input type="color" id="footer_color" name="footer_color" 
                                   value="<?php echo escape(getSetting('footer_color', '#2c3e50')); ?>">
                            <input type="text" class="color-preview" 
                                   value="<?php echo escape(getSetting('footer_color', '#2c3e50')); ?>" readonly>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Settings -->
            <div class="form-section">
                <h3><i class="fas fa-copyright"></i> Footer Settings</h3>
                <div class="form-group">
                    <label for="footer_copyright">Copyright Text</label>
                    <input type="text" id="footer_copyright" name="footer_copyright" 
                           value="<?php echo escape(getSetting('footer_copyright', '© 2025 Professional QR Code Generator. All Rights Reserved.')); ?>">
                </div>
            </div>
            
            <!-- System Settings -->
            <div class="form-section">
                <h3><i class="fas fa-cogs"></i> System Settings</h3>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="enable_analytics" name="enable_analytics" 
                           <?php echo getSetting('enable_analytics', '1') === '1' ? 'checked' : ''; ?>>
                    <label for="enable_analytics">Enable Analytics Tracking</label>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                           <?php echo getSetting('maintenance_mode', '0') === '1' ? 'checked' : ''; ?>>
                    <label for="maintenance_mode">Maintenance Mode</label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="save-btn">
                    <i class="fas fa-save"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
    
    <script>
        // Color picker synchronization
        document.getElementById('header_color').addEventListener('input', function() {
            document.querySelector('#header_color').nextElementSibling.value = this.value;
        });
        
        document.getElementById('footer_color').addEventListener('input', function() {
            document.querySelector('#footer_color').nextElementSibling.value = this.value;
        });
        
        // File upload preview
        document.getElementById('site_logo').addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const existingImg = document.querySelector('.current-logo');
                    if (existingImg) {
                        existingImg.src = e.target.result;
                    } else {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'current-logo';
                        img.alt = 'Logo Preview';
                        document.querySelector('.file-upload').appendChild(img);
                    }
                };
                reader.readAsDataURL(file);
            }
        });
        
        // Form validation
        document.querySelector('.settings-form').addEventListener('submit', function(e) {
            const siteName = document.getElementById('site_name').value.trim();
            if (!siteName) {
                e.preventDefault();
                alert('Site name is required!');
                document.getElementById('site_name').focus();
            }
        });
    </script>
</body>
</html>