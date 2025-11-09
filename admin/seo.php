<?php
/**
 * Admin SEO Settings Page
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("UPDATE seo_settings SET 
            meta_title = ?, 
            meta_description = ?, 
            meta_keywords = ?, 
            google_analytics = ?, 
            google_verification = ?, 
            bing_verification = ?, 
            facebook_pixel = ?, 
            facebook_app_id = ?, 
            twitter_site = ?, 
            robots_content = ?,
            updated_at = CURRENT_TIMESTAMP
            WHERE id = (SELECT id FROM (SELECT id FROM seo_settings ORDER BY id DESC LIMIT 1) as temp)");
        
        $result = $stmt->execute([
            trim($_POST['meta_title'] ?? ''),
            trim($_POST['meta_description'] ?? ''),
            trim($_POST['meta_keywords'] ?? ''),
            trim($_POST['google_analytics'] ?? ''),
            trim($_POST['google_verification'] ?? ''),
            trim($_POST['bing_verification'] ?? ''),
            trim($_POST['facebook_pixel'] ?? ''),
            trim($_POST['facebook_app_id'] ?? ''),
            trim($_POST['twitter_site'] ?? ''),
            trim($_POST['robots_content'] ?? '')
        ]);
        
        // Handle file uploads
        $uploadPath = '../uploads/seo';
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }
        
        $fileUpdates = [];
        
        // Favicon upload
        if (!empty($_FILES['favicon']['name'])) {
            $faviconResult = uploadFile($_FILES['favicon'], $uploadPath);
            if ($faviconResult['success']) {
                $fileUpdates['favicon_path'] = 'uploads/seo/' . $faviconResult['filename'];
            } else {
                $error = 'Favicon upload failed: ' . $faviconResult['message'];
            }
        }
        
        // OG Image upload
        if (!empty($_FILES['og_image']['name'])) {
            $ogResult = uploadFile($_FILES['og_image'], $uploadPath);
            if ($ogResult['success']) {
                $fileUpdates['og_image_path'] = 'uploads/seo/' . $ogResult['filename'];
            } else {
                $error = 'Open Graph image upload failed: ' . $ogResult['message'];
            }
        }
        
        // Twitter Image upload
        if (!empty($_FILES['twitter_image']['name'])) {
            $twitterResult = uploadFile($_FILES['twitter_image'], $uploadPath);
            if ($twitterResult['success']) {
                $fileUpdates['twitter_image_path'] = 'uploads/seo/' . $twitterResult['filename'];
            } else {
                $error = 'Twitter image upload failed: ' . $twitterResult['message'];
            }
        }
        
        // Update file paths if any uploads were successful
        foreach ($fileUpdates as $field => $path) {
            $stmt = $pdo->prepare("UPDATE seo_settings SET {$field} = ? WHERE id = (SELECT id FROM (SELECT id FROM seo_settings ORDER BY id DESC LIMIT 1) as temp)");
            $stmt->execute([$path]);
        }
        
        // Generate sitemap
        generateSitemap();
        
        // Update robots.txt
        $robotsContent = trim($_POST['robots_content'] ?? '');
        if ($robotsContent) {
            file_put_contents('../robots.txt', $robotsContent);
        }
        
        $message = 'SEO settings updated successfully!';
        
    } catch (Exception $e) {
        $error = 'Error updating SEO settings: ' . $e->getMessage();
        error_log("SEO update error: " . $e->getMessage());
    }
}

$admin = getCurrentAdmin();
$seoSettings = getSEOSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode Generator SEO Settings - Admin Panel</title>
    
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
            max-width: 900px;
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
        
        .seo-form {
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #5D5CDE;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-group small {
            display: block;
            margin-top: 0.5rem;
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .char-counter {
            float: right;
            font-size: 0.8rem;
            color: #9ca3af;
        }
        
        .char-counter.warning {
            color: #f59e0b;
        }
        
        .char-counter.error {
            color: #ef4444;
        }
        
        .file-upload-group {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1rem;
            align-items: start;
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
            padding: 1.5rem;
            background: #f9fafb;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            min-height: 100px;
        }
        
        .file-upload-label:hover {
            background: #f3f4f6;
            border-color: #5D5CDE;
        }
        
        .current-file {
            max-width: 150px;
            max-height: 100px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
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
        
        .tools-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .tool-card {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        
        .tool-card h4 {
            color: #1a202c;
            margin-bottom: 0.5rem;
        }
        
        .tool-card p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .tool-btn {
            background: #5D5CDE;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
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
            
            .file-upload-group {
                grid-template-columns: 1fr;
            }
            
            .tools-section {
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
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="seo.php" class="active"><i class="fas fa-search"></i> SEO</a>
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
            <h2><i class="fas fa-search"></i> SEO & Meta Settings</h2>
            <p>Optimize your Barcode Generator website for search engines and social media platforms.</p>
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
        
        <form method="POST" enctype="multipart/form-data" class="seo-form">
            <!-- Meta Tags -->
            <div class="form-section">
                <h3><i class="fas fa-tags"></i> Meta Tags</h3>
                
                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" 
                           value="<?php echo escape($seoSettings['meta_title'] ?? ''); ?>" 
                           maxlength="60">
                    <small>
                        Recommended: 50-60 characters
                        <span class="char-counter" id="title-counter">0/60</span>
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" 
                              maxlength="160"><?php echo escape($seoSettings['meta_description'] ?? ''); ?></textarea>
                    <small>
                        Recommended: 150-160 characters
                        <span class="char-counter" id="desc-counter">0/160</span>
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="meta_keywords">Meta Keywords</label>
                    <textarea id="meta_keywords" name="meta_keywords" rows="3"><?php echo escape($seoSettings['meta_keywords'] ?? ''); ?></textarea>
                    <small>Comma-separated keywords (e.g., qr code generator, free qr codes, online qr tool)</small>
                </div>
            </div>
            
            <!-- Search Engine Verification -->
            <div class="form-section">
                <h3><i class="fas fa-search-plus"></i> Search Engine Verification</h3>
                
                <div class="form-group">
                    <label for="google_verification">Google Search Console Verification</label>
                    <input type="text" id="google_verification" name="google_verification" 
                           value="<?php echo escape($seoSettings['google_verification'] ?? ''); ?>" 
                           placeholder="google-site-verification content">
                    <small>Enter the content value from Google Search Console verification meta tag</small>
                </div>
                
                <div class="form-group">
                    <label for="bing_verification">Bing Webmaster Verification</label>
                    <input type="text" id="bing_verification" name="bing_verification" 
                           value="<?php echo escape($seoSettings['bing_verification'] ?? ''); ?>" 
                           placeholder="msvalidate.01 content">
                    <small>Enter the content value from Bing Webmaster Tools verification meta tag</small>
                </div>
            </div>
            
            <!-- Analytics -->
            <div class="form-section">
                <h3><i class="fas fa-chart-line"></i> Analytics & Tracking</h3>
                
                <div class="form-group">
                    <label for="google_analytics">Google Analytics ID</label>
                    <input type="text" id="google_analytics" name="google_analytics" 
                           value="<?php echo escape($seoSettings['google_analytics'] ?? ''); ?>" 
                           placeholder="G-XXXXXXXXXX or UA-XXXXXXXXX-X">
                    <small>Enter your Google Analytics tracking ID</small>
                </div>
                
                <div class="form-group">
                    <label for="facebook_pixel">Facebook Pixel ID</label>
                    <input type="text" id="facebook_pixel" name="facebook_pixel" 
                           value="<?php echo escape($seoSettings['facebook_pixel'] ?? ''); ?>" 
                           placeholder="123456789012345">
                    <small>Enter your Facebook Pixel ID for tracking conversions</small>
                </div>
            </div>
            
            <!-- Social Media -->
            <div class="form-section">
                <h3><i class="fas fa-share-alt"></i> Social Media</h3>
                
                <div class="form-group">
                    <label for="facebook_app_id">Facebook App ID</label>
                    <input type="text" id="facebook_app_id" name="facebook_app_id" 
                           value="<?php echo escape($seoSettings['facebook_app_id'] ?? ''); ?>" 
                           placeholder="123456789012345">
                    <small>Facebook App ID for Open Graph</small>
                </div>
                
                <div class="form-group">
                    <label for="twitter_site">Twitter Site Handle</label>
                    <input type="text" id="twitter_site" name="twitter_site" 
                           value="<?php echo escape($seoSettings['twitter_site'] ?? ''); ?>" 
                           placeholder="@yourusername">
                    <small>Your Twitter username including @</small>
                </div>
            </div>
            
            <!-- Image Files -->
            <div class="form-section">
                <h3><i class="fas fa-images"></i> SEO Images</h3>
                
                <div class="form-group">
                    <label for="favicon">Favicon</label>
                    <div class="file-upload-group">
                        <div class="file-upload">
                            <input type="file" id="favicon" name="favicon" accept="image/*">
                            <label for="favicon" class="file-upload-label">
                                <div>
                                    <i class="fas fa-upload"></i><br>
                                    Choose Favicon (32x32 recommended)
                                </div>
                            </label>
                        </div>
                        <?php if (!empty($seoSettings['favicon_path'])): ?>
                            <img src="../<?php echo escape($seoSettings['favicon_path']); ?>" 
                                 alt="Current Favicon" class="current-file">
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="og_image">Open Graph Image</label>
                    <div class="file-upload-group">
                        <div class="file-upload">
                            <input type="file" id="og_image" name="og_image" accept="image/*">
                            <label for="og_image" class="file-upload-label">
                                <div>
                                    <i class="fas fa-upload"></i><br>
                                    Choose OG Image (1200x630 recommended)
                                </div>
                            </label>
                        </div>
                        <?php if (!empty($seoSettings['og_image_path'])): ?>
                            <img src="../<?php echo escape($seoSettings['og_image_path']); ?>" 
                                 alt="Current OG Image" class="current-file">
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="twitter_image">Twitter Card Image</label>
                    <div class="file-upload-group">
                        <div class="file-upload">
                            <input type="file" id="twitter_image" name="twitter_image" accept="image/*">
                            <label for="twitter_image" class="file-upload-label">
                                <div>
                                    <i class="fas fa-upload"></i><br>
                                    Choose Twitter Image (1200x630 recommended)
                                </div>
                            </label>
                        </div>
                        <?php if (!empty($seoSettings['twitter_image_path'])): ?>
                            <img src="../<?php echo escape($seoSettings['twitter_image_path']); ?>" 
                                 alt="Current Twitter Image" class="current-file">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Robots.txt -->
            <div class="form-section">
                <h3><i class="fas fa-robot"></i> Robots.txt</h3>
                
                <div class="form-group">
                    <label for="robots_content">Robots.txt Content</label>
                    <textarea id="robots_content" name="robots_content" rows="8"><?php echo escape($seoSettings['robots_content'] ?? "User-agent: *\nAllow: /\nSitemap: " . SITE_URL . "/sitemap.xml"); ?></textarea>
                    <small>Configure search engine crawling rules</small>
                </div>
            </div>
            
            <!-- SEO Tools -->
            <div class="form-section">
                <h3><i class="fas fa-tools"></i> SEO Tools</h3>
                <div class="tools-section">
                    <div class="tool-card">
                        <h4>Generate Sitemap</h4>
                        <p>Create XML sitemap for search engines</p>
                        <a href="?generate_sitemap=1" class="tool-btn">
                            <i class="fas fa-sitemap"></i> Generate
                        </a>
                    </div>
                    
                    <div class="tool-card">
                        <h4>View Current Sitemap</h4>
                        <p>Check your generated sitemap</p>
                        <a href="../sitemap.xml" target="_blank" class="tool-btn">
                            <i class="fas fa-external-link-alt"></i> View
                        </a>
                    </div>
                    
                    <div class="tool-card">
                        <h4>View Robots.txt</h4>
                        <p>Check your robots.txt file</p>
                        <a href="../robots.txt" target="_blank" class="tool-btn">
                            <i class="fas fa-external-link-alt"></i> View
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="save-btn">
                    <i class="fas fa-save"></i> Save SEO Settings
                </button>
            </div>
        </form>
    </div>
    
    <script>
        // Character counters
        function updateCharCounter(inputId, counterId, maxLength) {
            const input = document.getElementById(inputId);
            const counter = document.getElementById(counterId);
            
            function updateCount() {
                const length = input.value.length;
                counter.textContent = `${length}/${maxLength}`;
                
                if (length > maxLength * 0.9) {
                    counter.className = 'char-counter error';
                } else if (length > maxLength * 0.8) {
                    counter.className = 'char-counter warning';
                } else {
                    counter.className = 'char-counter';
                }
            }
            
            input.addEventListener('input', updateCount);
            updateCount(); // Initial count
        }
        
        updateCharCounter('meta_title', 'title-counter', 60);
        updateCharCounter('meta_description', 'desc-counter', 160);
        
        // File upload previews
        function setupFilePreview(inputId) {
            document.getElementById(inputId).addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const container = document.querySelector(`#${inputId}`).closest('.file-upload-group');
                        let img = container.querySelector('.current-file');
                        if (!img) {
                            img = document.createElement('img');
                            img.className = 'current-file';
                            container.appendChild(img);
                        }
                        img.src = e.target.result;
                        img.alt = 'Preview';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
        
        setupFilePreview('favicon');
        setupFilePreview('og_image');
        setupFilePreview('twitter_image');
        
        // Form validation
        document.querySelector('.seo-form').addEventListener('submit', function(e) {
            const title = document.getElementById('meta_title').value.trim();
            const description = document.getElementById('meta_description').value.trim();
            
            if (!title) {
                e.preventDefault();
                alert('Meta title is required for SEO!');
                document.getElementById('meta_title').focus();
                return;
            }
            
            if (!description) {
                e.preventDefault();
                alert('Meta description is required for SEO!');
                document.getElementById('meta_description').focus();
                return;
            }
            
            if (title.length > 60) {
                e.preventDefault();
                alert('Meta title is too long (max 60 characters)!');
                document.getElementById('meta_title').focus();
                return;
            }
            
            if (description.length > 160) {
                e.preventDefault();
                alert('Meta description is too long (max 160 characters)!');
                document.getElementById('meta_description').focus();
                return;
            }
        });
    </script>
</body>
</html>