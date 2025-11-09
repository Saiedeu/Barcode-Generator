<?php
/**
 * Social Media Testing Tool
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$admin = getCurrentAdmin();
$seoSettings = getSEOSettings();

// Get current meta tags
$siteUrl = rtrim(SITE_URL, '/');
$metaTitle = $seoSettings['meta_title'] ?? 'Barcode Generator | Create Your Free Barcodes';
$metaDescription = $seoSettings['meta_description'] ?? 'Professional Barcode Generator for creating high-quality barcodes';
$ogImagePath = $seoSettings['og_image_path'] ?? '';
$twitterImagePath = $seoSettings['twitter_image_path'] ?? '';
$faviconPath = $seoSettings['favicon_path'] ?? '';

// Enhanced image URL function (same as index.php)
function getImageUrl($imagePath) {
    if (empty($imagePath)) return '';
    
    $siteUrl = rtrim(SITE_URL, '/');
    
    if (strpos($imagePath, 'uploads/') === 0) {
        $cleanPath = $imagePath;
    } else {
        $cleanPath = 'uploads/' . ltrim($imagePath, '/');
    }
    
    $fullPath = __DIR__ . '/../' . $cleanPath;
    
    if (file_exists($fullPath) && filesize($fullPath) > 0) {
        return $siteUrl . '/' . $cleanPath;
    }
    
    return '';
}

// Test URLs
$testUrls = [
    'Facebook Debugger' => 'https://developers.facebook.com/tools/debug/?q=' . urlencode($siteUrl),
    'Twitter Card Validator' => 'https://cards-dev.twitter.com/validator?url=' . urlencode($siteUrl),
    'LinkedIn Post Inspector' => 'https://www.linkedin.com/post-inspector/inspect/' . urlencode($siteUrl),
    'Open Graph Check' => 'https://opengraphcheck.com/result.php?url=' . urlencode($siteUrl)
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Social Media Testing - Admin Panel</title>
    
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
            max-width: 1200px;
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
        
        .test-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .test-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .test-card-header {
            background: #5D5CDE;
            color: white;
            padding: 1rem;
            font-weight: 600;
        }
        
        .test-card-body {
            padding: 1.5rem;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }
        
        .status-success { background: #10b981; }
        .status-warning { background: #f59e0b; }
        .status-error { background: #ef4444; }
        
        .meta-preview {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
        }
        
        .meta-preview h4 {
            color: #1a202c;
            margin-bottom: 0.5rem;
        }
        
        .meta-preview p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        
        .meta-image {
            width: 100%;
            max-width: 200px;
            height: auto;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        
        .test-btn {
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
            margin-top: 1rem;
        }
        
        .test-btn:hover {
            background: #4A49B8;
        }
        
        .debug-info {
            background: #1e293b;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.8rem;
            overflow-x: auto;
            margin-top: 1rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-barcode"></i> Barcode Generator</h1>
        <nav class="admin-nav">
            <a href="index.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="seo.php"><i class="fas fa-search"></i> SEO</a>
            <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
            <a href="file-manager.php"><i class="fas fa-folder"></i> Files</a>
            <a href="social-media-test.php" class="active"><i class="fas fa-share-alt"></i> Social Test</a>
        </nav>
        <div class="admin-user">
            <span>Welcome, <?php echo escape($admin['username']); ?></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="page-header">
            <h2><i class="fas fa-share-alt"></i> Social Media Testing</h2>
            <p>Test and validate your social media sharing configuration.</p>
        </div>
        
        <?php
        $ogImageUrl = getImageUrl($ogImagePath);
        $twitterImageUrl = getImageUrl($twitterImagePath);
        $faviconUrl = getImageUrl($faviconPath);
        
        $issues = [];
        
        if (empty($metaTitle)) $issues[] = "Meta title is missing";
        if (empty($metaDescription)) $issues[] = "Meta description is missing";
        if (empty($ogImageUrl)) $issues[] = "Open Graph image is missing or not accessible";
        if (empty($twitterImageUrl)) $issues[] = "Twitter image is missing or not accessible";
        if (empty($faviconUrl)) $issues[] = "Favicon is missing or not accessible";
        
        if (!empty($issues)):
        ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Issues Found:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                        <?php foreach ($issues as $issue): ?>
                            <li><?php echo escape($issue); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                All social media settings appear to be configured correctly!
            </div>
        <?php endif; ?>
        
        <div class="test-grid">
            <!-- Facebook Open Graph -->
            <div class="test-card">
                <div class="test-card-header">
                    <i class="fab fa-facebook"></i> Facebook Open Graph
                </div>
                <div class="test-card-body">
                    <div class="meta-preview">
                        <h4><?php echo escape($metaTitle); ?></h4>
                        <p><?php echo escape($metaDescription); ?></p>
                        <p style="color: #5D5CDE; font-size: 0.8rem;"><?php echo escape($siteUrl); ?></p>
                        <?php if ($ogImageUrl): ?>
                            <img src="<?php echo escape($ogImageUrl); ?>" alt="OG Image" class="meta-image">
                        <?php else: ?>
                            <div style="background: #f3f4f6; padding: 2rem; text-align: center; border-radius: 6px;">
                                <i class="fas fa-image" style="font-size: 2rem; color: #9ca3af;"></i>
                                <p style="margin-top: 0.5rem; color: #6b7280;">No image configured</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <span class="status-indicator <?php echo $ogImageUrl ? 'status-success' : 'status-warning'; ?>"></span>
                        Image: <?php echo $ogImageUrl ? 'Configured' : 'Missing'; ?>
                    </div>
                    
                    <a href="<?php echo $testUrls['Facebook Debugger']; ?>" target="_blank" class="test-btn">
                        <i class="fas fa-external-link-alt"></i> Test on Facebook
                    </a>
                </div>
            </div>
            
            <!-- Twitter Card -->
            <div class="test-card">
                <div class="test-card-header">
                    <i class="fab fa-twitter"></i> Twitter Card
                </div>
                <div class="test-card-body">
                    <div class="meta-preview">
                        <h4><?php echo escape($metaTitle); ?></h4>
                        <p><?php echo escape($metaDescription); ?></p>
                        <p style="color: #5D5CDE; font-size: 0.8rem;"><?php echo escape($siteUrl); ?></p>
                        <?php if ($twitterImageUrl): ?>
                            <img src="<?php echo escape($twitterImageUrl); ?>" alt="Twitter Image" class="meta-image">
                        <?php elseif ($ogImageUrl): ?>
                            <img src="<?php echo escape($ogImageUrl); ?>" alt="Fallback Image" class="meta-image">
                        <?php else: ?>
                            <div style="background: #f3f4f6; padding: 2rem; text-align: center; border-radius: 6px;">
                                <i class="fas fa-image" style="font-size: 2rem; color: #9ca3af;"></i>
                                <p style="margin-top: 0.5rem; color: #6b7280;">No image configured</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <span class="status-indicator <?php echo ($twitterImageUrl || $ogImageUrl) ? 'status-success' : 'status-warning'; ?>"></span>
                        Image: <?php echo ($twitterImageUrl || $ogImageUrl) ? 'Configured' : 'Missing'; ?>
                    </div>
                    
                    <a href="<?php echo $testUrls['Twitter Card Validator']; ?>" target="_blank" class="test-btn">
                        <i class="fas fa-external-link-alt"></i> Test on Twitter
                    </a>
                </div>
            </div>
            
            <!-- LinkedIn -->
            <div class="test-card">
                <div class="test-card-header">
                    <i class="fab fa-linkedin"></i> LinkedIn
                </div>
                <div class="test-card-body">
                    <div class="meta-preview">
                        <h4><?php echo escape($metaTitle); ?></h4>
                        <p><?php echo escape($metaDescription); ?></p>
                        <p style="color: #5D5CDE; font-size: 0.8rem;"><?php echo escape($siteUrl); ?></p>
                        <?php if ($ogImageUrl): ?>
                            <img src="<?php echo escape($ogImageUrl); ?>" alt="LinkedIn Image" class="meta-image">
                        <?php else: ?>
                            <div style="background: #f3f4f6; padding: 2rem; text-align: center; border-radius: 6px;">
                                <i class="fas fa-image" style="font-size: 2rem; color: #9ca3af;"></i>
                                <p style="margin-top: 0.5rem; color: #6b7280;">Uses Open Graph image</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div style="margin-top: 1rem;">
                        <span class="status-indicator <?php echo $ogImageUrl ? 'status-success' : 'status-warning'; ?>"></span>
                        Image: <?php echo $ogImageUrl ? 'Configured' : 'Missing'; ?>
                    </div>
                    
                    <a href="<?php echo $testUrls['LinkedIn Post Inspector']; ?>" target="_blank" class="test-btn">
                        <i class="fas fa-external-link-alt"></i> Test on LinkedIn
                    </a>
                </div>
            </div>
            
            <!-- General Open Graph -->
            <div class="test-card">
                <div class="test-card-header">
                    <i class="fas fa-globe"></i> General Validation
                </div>
                <div class="test-card-body">
                    <div style="margin-bottom: 1rem;">
                        <h4>Meta Tags Status:</h4>
                        <div style="margin-top: 0.5rem;">
                            <span class="status-indicator <?php echo !empty($metaTitle) ? 'status-success' : 'status-error'; ?>"></span>
                            Title: <?php echo !empty($metaTitle) ? 'Set' : 'Missing'; ?>
                        </div>
                        <div>
                            <span class="status-indicator <?php echo !empty($metaDescription) ? 'status-success' : 'status-error'; ?>"></span>
                            Description: <?php echo !empty($metaDescription) ? 'Set' : 'Missing'; ?>
                        </div>
                        <div>
                            <span class="status-indicator <?php echo $faviconUrl ? 'status-success' : 'status-warning'; ?>"></span>
                            Favicon: <?php echo $faviconUrl ? 'Set' : 'Missing'; ?>
                        </div>
                    </div>
                    
                    <a href="<?php echo $testUrls['Open Graph Check']; ?>" target="_blank" class="test-btn">
                        <i class="fas fa-external-link-alt"></i> General Test
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Debug Information -->
        <div class="test-card">
            <div class="test-card-header">
                <i class="fas fa-bug"></i> Debug Information
            </div>
            <div class="test-card-body">
                <div class="debug-info">
Site URL: <?php echo escape($siteUrl); ?>

Meta Title: <?php echo escape($metaTitle); ?>

Meta Description: <?php echo escape($metaDescription); ?>

Favicon Path: <?php echo escape($faviconPath); ?>
Favicon URL: <?php echo escape($faviconUrl ?: 'Not accessible'); ?>

OG Image Path: <?php echo escape($ogImagePath); ?>
OG Image URL: <?php echo escape($ogImageUrl ?: 'Not accessible'); ?>

Twitter Image Path: <?php echo escape($twitterImagePath); ?>
Twitter Image URL: <?php echo escape($twitterImageUrl ?: 'Not accessible'); ?>

Facebook App ID: <?php echo escape($seoSettings['facebook_app_id'] ?? 'Not set'); ?>
Twitter Site: <?php echo escape($seoSettings['twitter_site'] ?? 'Not set'); ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
