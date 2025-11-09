<?php
/**
 * Admin File Manager
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$message = '';
$error = '';

// Handle file uploads
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['files'])) {
    $uploadType = $_POST['upload_type'] ?? 'general';
    $uploadPath = '../uploads/' . $uploadType . '/';
    
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }
    
    $uploaded = 0;
    $errors = [];
    
    foreach ($_FILES['files']['tmp_name'] as $key => $tmpName) {
        if ($_FILES['files']['error'][$key] === UPLOAD_ERR_OK) {
            $file = [
                'name' => $_FILES['files']['name'][$key],
                'tmp_name' => $tmpName,
                'size' => $_FILES['files']['size'][$key],
                'error' => $_FILES['files']['error'][$key]
            ];
            
            $result = uploadFile($file, $uploadPath);
            if ($result['success']) {
                $uploaded++;
            } else {
                $errors[] = $file['name'] . ': ' . $result['message'];
            }
        }
    }
    
    if ($uploaded > 0) {
        $message = "Successfully uploaded $uploaded file(s)";
        if (!empty($errors)) {
            $message .= ". Some files failed: " . implode(', ', $errors);
        }
    } else {
        $error = 'No files were uploaded. ' . implode(', ', $errors);
    }
}

// Handle file deletion
if (isset($_GET['delete'])) {
    $filePath = '../uploads/' . $_GET['delete'];
    if (file_exists($filePath) && unlink($filePath)) {
        $message = 'File deleted successfully';
    } else {
        $error = 'Failed to delete file';
    }
}

// Get uploaded files
function getUploadedFiles($directory = '../uploads/') {
    $files = [];
    
    if (is_dir($directory)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relativePath = str_replace('../uploads/', '', $file->getPathname());
                $files[] = [
                    'name' => $file->getBasename(),
                    'path' => $relativePath,
                    'full_path' => $file->getPathname(),
                    'size' => $file->getSize(),
                    'modified' => $file->getMTime(),
                    'type' => strtolower($file->getExtension()),
                    'category' => explode('/', $relativePath)[0] ?? 'general'
                ];
            }
        }
    }
    
    // Sort by modification time (newest first)
    usort($files, function($a, $b) {
        return $b['modified'] - $a['modified'];
    });
    
    return $files;
}

function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
}

$uploadedFiles = getUploadedFiles();
$admin = getCurrentAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Manager - Admin Panel</title>
    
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
        
        .upload-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .upload-section h3 {
            font-size: 1.2rem;
            color: #1a202c;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .upload-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 1rem;
            align-items: end;
        }
        
        .upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            padding: 3rem;
            text-align: center;
            background: #f9fafb;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        
        .upload-area:hover,
        .upload-area.dragover {
            border-color: #5D5CDE;
            background: #f0f0ff;
        }
        
        .upload-area input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .upload-content {
            pointer-events: none;
        }
        
        .upload-icon {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 1rem;
        }
        
        .upload-text {
            font-size: 1.1rem;
            color: #374151;
            margin-bottom: 0.5rem;
        }
        
        .upload-hint {
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .upload-controls {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-group label {
            font-weight: 500;
            color: #374151;
            font-size: 0.9rem;
        }
        
        .form-group select {
            padding: 8px 12px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        
        .upload-btn {
            background: #5D5CDE;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }
        
        .upload-btn:hover {
            background: #4A49B8;
            transform: translateY(-1px);
        }
        
        .upload-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        
        .files-section {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .files-header {
            padding: 1.5rem;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .files-header h3 {
            font-size: 1.2rem;
            color: #1a202c;
            font-weight: 600;
        }
        
        .files-stats {
            font-size: 0.9rem;
            color: #64748b;
        }
        
        .files-filter {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .filter-btn {
            padding: 6px 12px;
            border: 2px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        
        .filter-btn.active {
            border-color: #5D5CDE;
            background: #5D5CDE;
            color: white;
        }
        
        .files-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
            padding: 1.5rem;
        }
        
        .file-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.2s;
            background: white;
        }
        
        .file-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .file-preview {
            height: 120px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .file-preview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }
        
        .file-icon {
            font-size: 2.5rem;
            color: #9ca3af;
        }
        
        .file-info {
            padding: 1rem;
        }
        
        .file-name {
            font-weight: 500;
            color: #1a202c;
            margin-bottom: 0.5rem;
            word-break: break-all;
            font-size: 0.9rem;
        }
        
        .file-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }
        
        .file-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .action-btn {
            padding: 4px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: all 0.2s;
        }
        
        .action-btn.view {
            background: #3b82f6;
            color: white;
        }
        
        .action-btn.copy {
            background: #10b981;
            color: white;
        }
        
        .action-btn.delete {
            background: #ef4444;
            color: white;
        }
        
        .action-btn:hover {
            transform: scale(1.05);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .copy-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: 500;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            z-index: 1000;
        }
        
        .copy-notification.show {
            transform: translateX(0);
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
            
            .upload-form {
                grid-template-columns: 1fr;
            }
            
            .files-header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .files-filter {
                flex-wrap: wrap;
            }
            
            .files-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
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
            <a href="seo.php"><i class="fas fa-search"></i> SEO</a>
            <a href="analytics.php"><i class="fas fa-chart-bar"></i> Analytics</a>
            <a href="file-manager.php" class="active"><i class="fas fa-folder"></i> Files</a>
        </nav>
        <div class="admin-user">
            <span>Welcome, <?php echo escape($admin['username']); ?></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="page-header">
            <h2><i class="fas fa-folder-open"></i> File Manager</h2>
            <p>Upload and manage your website files including logos, images, and documents.</p>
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
        
        <!-- Upload Section -->
        <div class="upload-section">
            <h3><i class="fas fa-cloud-upload-alt"></i> Upload Files</h3>
            
            <form method="POST" enctype="multipart/form-data" class="upload-form" id="uploadForm">
                <div class="upload-area" id="uploadArea">
                    <input type="file" name="files[]" id="fileInput" multiple accept="image/*,.pdf,.doc,.docx,.txt">
                    <div class="upload-content">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text">
                            Click to upload files or drag and drop
                        </div>
                        <div class="upload-hint">
                            Supports: Images (JPG, PNG, GIF), Documents (PDF, DOC), max 5MB each
                        </div>
                    </div>
                </div>
                
                <div class="upload-controls">
                    <div class="form-group">
                        <label for="upload_type">Category</label>
                        <select name="upload_type" id="upload_type">
                            <option value="general">General</option>
                            <option value="logos">Logos</option>
                            <option value="seo">SEO Images</option>
                            <option value="social">Social Media</option>
                            <option value="documents">Documents</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="upload-btn" id="uploadBtn" disabled>
                        <i class="fas fa-upload"></i>
                        Upload Files
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Files Section -->
        <div class="files-section">
            <div class="files-header">
                <h3><i class="fas fa-images"></i> Uploaded Files</h3>
                <div class="files-stats">
                    <?php echo count($uploadedFiles); ?> files total
                </div>
            </div>
            
            <div class="files-filter">
                <button class="filter-btn active" onclick="filterFiles('all')">All</button>
                <button class="filter-btn" onclick="filterFiles('logos')">Logos</button>
                <button class="filter-btn" onclick="filterFiles('seo')">SEO</button>
                <button class="filter-btn" onclick="filterFiles('social')">Social</button>
                <button class="filter-btn" onclick="filterFiles('general')">General</button>
            </div>
            
            <?php if (!empty($uploadedFiles)): ?>
                <div class="files-grid" id="filesGrid">
                    <?php foreach ($uploadedFiles as $file): ?>
                        <div class="file-card" data-category="<?php echo $file['category']; ?>">
                            <div class="file-preview">
                                <?php if (in_array($file['type'], ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                    <img src="../uploads/<?php echo $file['path']; ?>" alt="<?php echo escape($file['name']); ?>">
                                <?php else: ?>
                                    <i class="file-icon fas fa-<?php 
                                        $iconMap = [
                                            'pdf' => 'file-pdf',
                                            'doc' => 'file-word',
                                            'docx' => 'file-word',
                                            'txt' => 'file-alt',
                                            'zip' => 'file-archive'
                                        ];
                                        echo $iconMap[$file['type']] ?? 'file';
                                    ?>"></i>
                                <?php endif; ?>
                            </div>
                            
                            <div class="file-info">
                                <div class="file-name"><?php echo escape($file['name']); ?></div>
                                <div class="file-meta">
                                    <span><?php echo formatFileSize($file['size']); ?></span>
                                    <span><?php echo date('M j, Y', $file['modified']); ?></span>
                                </div>
                                
                                <div class="file-actions">
                                    <a href="../uploads/<?php echo $file['path']; ?>" target="_blank" class="action-btn view">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <button class="action-btn copy" onclick="copyToClipboard('<?php echo SITE_URL . '/uploads/' . $file['path']; ?>')">
                                        <i class="fas fa-copy"></i> Copy URL
                                    </button>
                                    <a href="?delete=<?php echo urlencode($file['path']); ?>" 
                                       class="action-btn delete" 
                                       onclick="return confirm('Are you sure you want to delete this file?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h3>No files uploaded yet</h3>
                    <p>Upload your first files using the upload area above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Copy notification -->
    <div class="copy-notification" id="copyNotification">
        <i class="fas fa-check"></i> URL copied to clipboard!
    </div>
    
    <script>
        // File upload handling
        const fileInput = document.getElementById('fileInput');
        const uploadArea = document.getElementById('uploadArea');
        const uploadBtn = document.getElementById('uploadBtn');
        
        // Enable upload button when files are selected
        fileInput.addEventListener('change', function() {
            uploadBtn.disabled = this.files.length === 0;
        });
        
        // Drag and drop functionality
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            fileInput.files = files;
            uploadBtn.disabled = files.length === 0;
        });
        
        // File filtering
        function filterFiles(category) {
            const fileCards = document.querySelectorAll('.file-card');
            const filterBtns = document.querySelectorAll('.filter-btn');
            
            // Update active button
            filterBtns.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter cards
            fileCards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        // Copy to clipboard function
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showCopyNotification();
            }).catch(function(err) {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                showCopyNotification();
            });
        }
        
        function showCopyNotification() {
            const notification = document.getElementById('copyNotification');
            notification.classList.add('show');
            
            setTimeout(function() {
                notification.classList.remove('show');
            }, 3000);
        }
        
        // Form validation
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            if (fileInput.files.length === 0) {
                e.preventDefault();
                alert('Please select files to upload');
                return;
            }
            
            // Check file sizes
            for (let i = 0; i < fileInput.files.length; i++) {
                if (fileInput.files[i].size > 5 * 1024 * 1024) { // 5MB
                    e.preventDefault();
                    alert('File "' + fileInput.files[i].name + '" is too large. Maximum size is 5MB.');
                    return;
                }
            }
            
            // Update button state
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            uploadBtn.disabled = true;
        });
    </script>
</body>
</html>