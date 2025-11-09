<?php
/**
 * Admin Dashboard
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdminLogin();

$admin = getCurrentAdmin();
$stats = getDashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barcode Generator Admin</title>
    
    <!-- Fonts & Icons -->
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
            justify-content: between;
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
        
        .admin-user span {
            color: #64748b;
            font-size: 0.9rem;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-left: 4px solid;
        }
        
        .stat-card.barcode-total { border-left-color: #5D5CDE; }
        .stat-card.barcode-today { border-left-color: #10b981; }
        .stat-card.visits-total { border-left-color: #f59e0b; }
        .stat-card.visits-today { border-left-color: #ef4444; }
        
        .stat-card h3 {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: #1a202c;
        }
        
        .stat-card .change {
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }
        
        .change.positive { color: #10b981; }
        .change.negative { color: #ef4444; }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .card-header {
            padding: 1.5rem 1.5rem 0;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
        }
        
        .card-header h3 {
            font-size: 1.1rem;
            color: #1a202c;
            font-weight: 600;
        }
        
        .card-body {
            padding: 0 1.5rem 1.5rem;
        }
        
        .qr-types-list {
            list-style: none;
        }
        
        .qr-types-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .qr-types-list li:last-child {
            border-bottom: none;
        }
        
        .qr-type {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .qr-type-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: white;
        }
        
        .qr-type-icon.url { background: #5D5CDE; }
        .qr-type-icon.vcard { background: #10b981; }
        .qr-type-icon.email { background: #f59e0b; }
        .qr-type-icon.text { background: #6366f1; }
        .qr-type-icon.wifi { background: #8b5cf6; }
        .qr-type-icon.phone { background: #06b6d4; }
        .qr-type-icon.sms { background: #84cc16; }
        
        .qr-count {
            font-weight: 600;
            color: #1a202c;
        }
        
        .activity-list {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.8rem;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-title {
            font-size: 0.9rem;
            color: #1a202c;
            font-weight: 500;
        }
        
        .activity-meta {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 0.25rem;
        }
        
        .activity-time {
            font-size: 0.8rem;
            color: #64748b;
        }
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .admin-nav {
                margin-left: 0;
            }
            
            .admin-user {
                margin-left: 0;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 0 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1><i class="fas fa-barcode"></i> Barcode Generator</h1>
        <nav class="admin-nav">
            <a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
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
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card barcode-total">
                <h3>Total Barcodes</h3>
                <div class="number"><?php echo formatNumber($stats['total_barcode']); ?></div>
                <div class="change positive">
                    <i class="fas fa-arrow-up"></i> All time
                </div>
            </div>
            
            <div class="stat-card barcode-today">
                <h3>Barcodes Today</h3>
                <div class="number"><?php echo formatNumber($stats['today_barcode']); ?></div>
                <div class="change positive">
                    <i class="fas fa-calendar-day"></i> Today
                </div>
            </div>
            
            <div class="stat-card visits-total">
                <h3>Total Visits</h3>
                <div class="number"><?php echo formatNumber($stats['total_visits']); ?></div>
                <div class="change positive">
                    <i class="fas fa-eye"></i> All time
                </div>
            </div>
            
            <div class="stat-card visits-today">
                <h3>Visits Today</h3>
                <div class="number"><?php echo formatNumber($stats['today_visits']); ?></div>
                <div class="change positive">
                    <i class="fas fa-calendar-day"></i> Today
                </div>
            </div>
        </div>
        
        <!-- Dashboard Grid -->
        <div class="dashboard-grid">
            <!-- Barcode Types Distribution -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-pie"></i> Barcode Types</h3>
                </div>
                <div class="card-body">
                    <ul class="barcode-types-list">
                        <?php foreach ($stats['barcode_types'] as $type): ?>
                        <li>
                            <div class="barcode-type">
                                <div class="barcode-type-icon <?php echo $type['barcode_type']; ?>">
                                    <i class="fas fa-<?php 
                                        $icons = [
                                            'CODE128' => 'barcode',
                                            'EAN13' => 'shopping-cart',
                                            'EAN8' => 'tag',
                                            'UPC' => 'barcode',
                                            'ISBN' => 'book',
                                            'CODE39' => 'industry',
                                            'ITF14' => 'box',
                                            'MSI' => 'clipboard-list',
                                            'pharmacode' => 'pills',
                                            'codabar' => 'hospital'
                                        ];
                                        echo $icons[$type['barcode_type']] ?? 'barcode';
                                    ?>"></i>
                                </div>
                                <span><?php echo ucfirst($type['barcode_type']); ?></span>
                            </div>
                            <span class="qr-count"><?php echo number_format($type['count']); ?></span>
                        </li>
                        <?php endforeach; ?>
                        
                        <?php if (empty($stats['barcode_types'])): ?>
                        <li style="text-align: center; color: #64748b; padding: 2rem;">
                            <i class="fas fa-info-circle"></i> No barcodes generated yet
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-clock"></i> Recent Activity</h3>
                </div>
                <div class="card-body">
                    <ul class="activity-list">
                        <?php foreach ($stats['recent_activity'] as $activity): ?>
                        <li class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-barcode"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">
                                    <?php echo ucfirst($activity['barcode_type']); ?> Barcode Generated
                                </div>
                                <div class="activity-meta">
                                    <?php echo escape($activity['city'] ?? 'Unknown'); ?>, <?php echo escape($activity['country'] ?? 'Unknown'); ?>
                                </div>
                            </div>
                            <div class="activity-time">
                                <?php echo date('M j, H:i', strtotime($activity['created_at'])); ?>
                            </div>
                        </li>
                        <?php endforeach; ?>
                        
                        <?php if (empty($stats['recent_activity'])): ?>
                        <li style="text-align: center; color: #64748b; padding: 2rem;">
                            <i class="fas fa-info-circle"></i> No recent activity
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto-refresh every 30 seconds
        setTimeout(() => {
            window.location.reload();
        }, 30000);
    </script>
</body>
</html>