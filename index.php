<?php
/**
 * Professional Barcode Generator - Main Page
 * 
 * @package BARCG
 * @author Saieed Rahman
 * @version 1.0.0
 */

// Set proper charset for international support
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

require_once 'includes/config.php';
require_once 'includes/functions.php';

// Track page visit
trackPageVisit('/barcode/');

// Handle Barcode generation tracking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['track_barcode'])) {
    $barcodeType = $_POST['barcode_type'] ?? 'CODE128';
    trackBarcodeGeneration($barcodeType);
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    exit;
}

// Get settings with fallbacks
$siteName = getSetting('site_name', 'Professional Barcode Generator');
$siteDescription = getSetting('site_description', 'Create stunning and customizable high-quality barcodes in seconds! Professional barcode generator with multiple formats and customization options.');
$headerColor = getSetting('header_color', '#5D5CDE');
$footerColor = getSetting('footer_color', '#2c3e50');
$footerCopyright = getSetting('footer_copyright', '© 2025 SidMan Solutions. All Rights Reserved.');

// Get SEO settings
$seoSettings = getSEOSettings();
$metaTitle = $seoSettings['meta_title'] ?? 'Barcode Generator | Create Your Free High Quality Barcodes';
$metaDescription = $seoSettings['meta_description'] ?? $siteDescription;
$metaKeywords = $seoSettings['meta_keywords'] ?? 'barcode generator, free barcode generator, create barcode online, barcode tool, generate barcode, professional barcodes, custom barcode, EAN13, CODE128, UPC';

// Enhanced image URL function
function getImageUrl($imagePath) {
    if (empty($imagePath)) return '';
    
    $siteUrl = rtrim(SITE_URL, '/');
    
    // Handle both relative and absolute paths
    if (strpos($imagePath, 'uploads/') === 0) {
        $cleanPath = $imagePath;
    } else {
        $cleanPath = 'uploads/' . ltrim($imagePath, '/');
    }
    
    // Check if file exists in the uploads directory
    $fullPath = __DIR__ . '/../' . $cleanPath;
    
    if (file_exists($fullPath) && filesize($fullPath) > 0) {
        return $siteUrl . '/' . $cleanPath;
    }
    
    return '';
}

// Generate meta tags
$siteUrl = rtrim(SITE_URL, '/');
$metaTags = '';
$metaTags .= "<title>" . htmlspecialchars($metaTitle, ENT_QUOTES, 'UTF-8') . "</title>\n";
$metaTags .= "<meta name=\"description\" content=\"" . htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') . "\">\n";
$metaTags .= "<meta name=\"keywords\" content=\"" . htmlspecialchars($metaKeywords, ENT_QUOTES, 'UTF-8') . "\">\n";
$metaTags .= "<meta name=\"author\" content=\"Saieed Rahman\">\n";
$metaTags .= "<meta name=\"robots\" content=\"index, follow\">\n";
$metaTags .= "<meta name=\"theme-color\" content=\"{$headerColor}\">\n";
$metaTags .= "<link rel=\"canonical\" href=\"{$siteUrl}/barcode/\">\n";

// JSON-LD structured data
$jsonLd = [
    "@context" => "https://schema.org",
    "@type" => "WebApplication",
    "name" => $siteName,
    "alternateName" => "Professional Barcode Generator",
    "url" => $siteUrl . "/barcode/",
    "applicationCategory" => "UtilityApplication",
    "operatingSystem" => "All",
    "description" => $metaDescription,
    "keywords" => $metaKeywords,
    "browserRequirements" => "Requires JavaScript. HTML5 compatible browser recommended.",
    "inLanguage" => "en",
    "offers" => [
        "@type" => "Offer",
        "price" => "0",
        "priceCurrency" => "USD",
        "availability" => "https://schema.org/InStock"
    ],
    "author" => [
        "@type" => "Person",
        "name" => "Saieed Rahman",
        "url" => $siteUrl
    ],
    "publisher" => [
        "@type" => "Organization", 
        "name" => "Professional Barcode Generator",
        "url" => $siteUrl
    ],
    "datePublished" => "2025-01-01",
    "dateModified" => date('Y-m-d'),
    "version" => "1.0.0"
];

$jsonLdScript = json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <?php echo $metaTags; ?>
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    <?php echo $jsonLdScript; ?>
    </script>
    
    <!-- CSS Framework -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- Barcode Library -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            500: '<?php echo $headerColor; ?>',
                            600: '<?php echo $headerColor; ?>dd',
                        }
                    },
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                        'poppins': ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/barcode.css">
</head>
<body class="font-inter bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-white min-h-screen">
    
    <!-- Header -->
    <header class="shadow-lg" style="background-color: <?php echo $headerColor; ?>;">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="flex items-center">
                        <i class="fas fa-barcode text-3xl text-white mr-3"></i>
                        <h1 class="text-2xl md:text-3xl font-bold text-white"><?php echo htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8'); ?></h1>
                    </div>
                </div>
                
                <!-- Navigation -->
                <nav class="hidden md:flex space-x-6">
                    <a href="#generator" class="text-white hover:text-gray-200 transition duration-300 font-medium">
                        <i class="fas fa-barcode mr-1"></i>
                        Generator
                    </a>
                    <a href="#guide" class="text-white hover:text-gray-200 transition duration-300 font-medium">
                        <i class="fas fa-book mr-1"></i>
                        Guide
                    </a>
                    <a href="https://qrcode-generator.gt.tc/" class="text-white hover:text-gray-200 transition duration-300 font-medium">
                        <i class="fas fa-qrcode mr-1"></i>
                        QR Generator
                    </a>
                </nav>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden absolute top-16 left-0 right-0 bg-white dark:bg-gray-800 shadow-lg py-4 px-6 z-50">
        <nav class="flex flex-col space-y-4">
            <a href="#generator" class="text-gray-800 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300 font-medium py-2" onclick="toggleMobileMenu()">
                <i class="fas fa-barcode mr-2"></i>
                Generator
            </a>
            <a href="#guide" class="text-gray-800 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300 font-medium py-2" onclick="toggleMobileMenu()">
                <i class="fas fa-book mr-2"></i>
                Guide
            </a>
            <a href="https://qrcode-generator.gt.tc/" class="text-gray-800 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300 font-medium py-2">
                <i class="fas fa-qrcode mr-2"></i>
                QR Generator
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        
        <!-- Hero Section -->
        <header class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold gradient-text mb-4">Professional Barcode Generator</h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-6"><?php echo htmlspecialchars($siteDescription, ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="flex flex-wrap justify-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                <span><i class="fas fa-check text-green-500 mr-1"></i>Free & Professional</span>
                <span><i class="fas fa-check text-green-500 mr-1"></i>Multiple Formats</span>
                <span><i class="fas fa-check text-green-500 mr-1"></i>Custom Colors & Sizes</span>
                <span><i class="fas fa-check text-green-500 mr-1"></i>High Quality Output</span>
            </div>
        </header>

        <!-- Barcode Generator Section -->
        <div id="generator" class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-6 md:p-8 mb-12">
            
            <!-- Tab Navigation -->
            <div class="mb-8">
                <div class="flex flex-wrap justify-center gap-2 md:gap-4 p-2 bg-gray-100 dark:bg-gray-700 rounded-xl">
                    <button class="tab-btn tab-active px-4 py-2 rounded-lg font-medium transition duration-300" data-tab="content">
                        <i class="fas fa-file-alt mr-2"></i>Content
                    </button>
                    <button class="tab-btn px-4 py-2 rounded-lg font-medium transition duration-300 text-gray-600 dark:text-gray-300" data-tab="style">
                        <i class="fas fa-palette mr-2"></i>Style
                    </button>
                    <button class="tab-btn px-4 py-2 rounded-lg font-medium transition duration-300 text-gray-600 dark:text-gray-300" data-tab="formats">
                        <i class="fas fa-list mr-2"></i>Formats
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Panel - Controls -->
                <div class="space-y-6">
                    
                    <!-- Content Tab -->
                    <div id="content-tab" class="tab-content">
                        <div class="bg-blue-50 dark:bg-blue-900 p-6 rounded-xl mb-6">
                            <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-100 mb-3">
                                <i class="fas fa-info-circle mr-2"></i>Barcode Content
                            </h3>
                            <div class="mb-4">
                                <label class="block text-blue-700 dark:text-blue-200 mb-2 font-medium">Barcode Format</label>
                                <select id="barcodeFormat" class="w-full p-3 border-2 border-blue-200 dark:border-blue-700 rounded-xl text-base input-focus" onchange="updateFormatHelp()">
                                    <option value="auto">🔍 Auto-detect Format</option>
                                    <option value="CODE128">📊 Code 128 (General Purpose)</option>
                                    <option value="EAN13">🛒 EAN-13 (Product Codes)</option>
                                    <option value="EAN8">🏷️ EAN-8 (Shortened Product Codes)</option>
                                    <option value="UPC">🇺🇸 UPC (Universal Product Code)</option>
                                    <option value="ISBN">📚 ISBN (Books)</option>
                                    <option value="CODE39">🏭 Code 39 (Industrial/Logistics)</option>
                                    <option value="ITF14">📦 ITF-14 (Packaging Levels)</option>
                                    <option value="MSI">📋 MSI (Inventory Management)</option>
                                    <option value="pharmacode">💊 Pharmacode (Pharmaceutical)</option>
                                    <option value="codabar">🏥 Codabar (Libraries/Blood Banks)</option>
                                </select>
                                <p id="formatHelp" class="mt-2 text-sm text-blue-600 dark:text-blue-300"></p>
                            </div>
                            <div class="mb-4">
                                <label class="block text-blue-700 dark:text-blue-200 mb-2 font-medium">Product Name (Optional)</label>
                                <input type="text" id="productName" class="w-full p-3 border-2 border-blue-200 dark:border-blue-700 rounded-xl text-base input-focus" placeholder="Enter product name">
                            </div>
                            <div class="mb-4">
                                <label class="block text-blue-700 dark:text-blue-200 mb-2 font-medium">Barcode Data <span class="text-red-500">*</span></label>
                                <input type="text" id="barcodeData" class="w-full p-3 border-2 border-blue-200 dark:border-blue-700 rounded-xl text-base input-focus" placeholder="Enter your barcode data">
                                <p id="validationMessage" class="mt-2 text-sm text-red-500 hidden"></p>
                            </div>
                            <button id="generateBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                <i class="fas fa-wand-magic-sparkles mr-2"></i>Generate Barcode
                            </button>
                        </div>
                    </div>

                    <!-- Style Tab -->
                    <div id="style-tab" class="tab-content hidden">
                        <div class="space-y-6">
                            <!-- Size Settings -->
                            <div class="bg-purple-50 dark:bg-purple-900 p-6 rounded-xl">
                                <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-100 mb-4">
                                    <i class="fas fa-ruler-combined mr-2"></i>Size Settings
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-purple-700 dark:text-purple-200 mb-2 font-medium">Bar Width <span id="widthValue">2</span></label>
                                        <input type="range" id="barcodeWidth" min="1" max="5" step="0.5" value="2" class="w-full h-2 bg-purple-200 rounded-lg appearance-none cursor-pointer" onchange="updateBarcodePreview()">
                                    </div>
                                    <div>
                                        <label class="block text-purple-700 dark:text-purple-200 mb-2 font-medium">Bar Height <span id="heightValue">100</span>px</label>
                                        <input type="range" id="barcodeHeight" min="50" max="200" step="10" value="100" class="w-full h-2 bg-purple-200 rounded-lg appearance-none cursor-pointer" onchange="updateBarcodePreview()">
                                    </div>
                                </div>
                            </div>

                            <!-- Colors -->
                            <div class="bg-green-50 dark:bg-green-900 p-6 rounded-xl">
                                <h3 class="text-lg font-semibold text-green-800 dark:text-green-100 mb-4">
                                    <i class="fas fa-fill-drip mr-2"></i>Colors
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-green-700 dark:text-green-200 mb-2 font-medium">Bar Color</label>
                                        <div class="flex items-center space-x-3">
                                            <input type="color" id="barColor" value="#000000" class="w-16 h-12 rounded-lg border-2 cursor-pointer" onchange="updateBarcodePreview()">
                                            <input type="text" id="barColorText" value="#000000" class="flex-1 p-3 border-2 border-green-200 dark:border-green-700 rounded-xl input-focus" onchange="updateColorFromText('bar')">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-green-700 dark:text-green-200 mb-2 font-medium">Background Color</label>
                                        <div class="flex items-center space-x-3">
                                            <input type="color" id="bgColor" value="#ffffff" class="w-16 h-12 rounded-lg border-2 cursor-pointer" onchange="updateBarcodePreview()">
                                            <input type="text" id="bgColorText" value="#ffffff" class="flex-1 p-3 border-2 border-green-200 dark:border-green-700 rounded-xl input-focus" onchange="updateColorFromText('bg')">
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" id="transparentBg" class="mr-2 h-5 w-5 text-green-600 focus:ring-green-500 rounded" onchange="updateBarcodePreview()">
                                        <span class="text-green-700 dark:text-green-200 font-medium">Transparent Background</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Display Options -->
                            <div class="bg-orange-50 dark:bg-orange-900 p-6 rounded-xl">
                                <h3 class="text-lg font-semibold text-orange-800 dark:text-orange-100 mb-4">
                                    <i class="fas fa-eye mr-2"></i>Display Options
                                </h3>
                                <div class="space-y-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" id="displayText" class="mr-2 h-5 w-5 text-orange-600 focus:ring-orange-500 rounded" checked onchange="updateBarcodePreview()">
                                        <span class="text-orange-700 dark:text-orange-200 font-medium">Show Barcode Text</span>
                                    </label>
                                    <div>
                                        <label class="block text-orange-700 dark:text-orange-200 mb-2 font-medium">Text Size <span id="textSizeValue">16</span>px</label>
                                        <input type="range" id="textSize" min="10" max="24" step="2" value="16" class="w-full h-2 bg-orange-200 rounded-lg appearance-none cursor-pointer" onchange="updateBarcodePreview()">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formats Tab -->
                    <div id="formats-tab" class="tab-content hidden">
                        <div class="bg-indigo-50 dark:bg-indigo-900 p-6 rounded-xl">
                            <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-100 mb-4">
                                <i class="fas fa-list mr-2"></i>Supported Formats
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="format-card p-4 bg-white dark:bg-gray-700 rounded-lg border border-indigo-200 dark:border-indigo-600">
                                    <h4 class="font-semibold text-indigo-800 dark:text-indigo-200 mb-2">📊 Code 128</h4>
                                    <p class="text-sm text-indigo-600 dark:text-indigo-300">General purpose, supports all ASCII characters</p>
                                </div>
                                <div class="format-card p-4 bg-white dark:bg-gray-700 rounded-lg border border-indigo-200 dark:border-indigo-600">
                                    <h4 class="font-semibold text-indigo-800 dark:text-indigo-200 mb-2">🛒 EAN-13</h4>
                                    <p class="text-sm text-indigo-600 dark:text-indigo-300">European Article Number for retail products</p>
                                </div>
                                <div class="format-card p-4 bg-white dark:bg-gray-700 rounded-lg border border-indigo-200 dark:border-indigo-600">
                                    <h4 class="font-semibold text-indigo-800 dark:text-indigo-200 mb-2">🇺🇸 UPC</h4>
                                    <p class="text-sm text-indigo-600 dark:text-indigo-300">Universal Product Code for North America</p>
                                </div>
                                <div class="format-card p-4 bg-white dark:bg-gray-700 rounded-lg border border-indigo-200 dark:border-indigo-600">
                                    <h4 class="font-semibold text-indigo-800 dark:text-indigo-200 mb-2">📚 ISBN</h4>
                                    <p class="text-sm text-indigo-600 dark:text-indigo-300">International Standard Book Number</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Panel - Preview -->
                <div class="space-y-6">
                    <div class="preview-card rounded-xl p-8 text-center min-h-96 flex flex-col justify-center">
                        <div id="barcodePreview">
                            <i class="fas fa-barcode text-6xl text-gray-400 mb-4"></i>
                            <p class="text-gray-500 dark:text-gray-400">Enter data and generate your barcode</p>
                        </div>
                        <div id="barcodeContainer" class="hidden">
                            <div id="productNameDisplay" class="text-lg font-semibold mb-4 text-gray-800 dark:text-white"></div>
                            <div class="flex justify-center">
                                <svg id="barcode"></svg>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Download Section -->
                    <div id="downloadSection" class="hidden space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <button id="downloadBtn" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                <i class="fas fa-download mr-2"></i>Download
                            </button>
                            <button id="copyBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition duration-300">
                                <i class="fas fa-copy mr-2"></i>Copy
                            </button>
                        </div>
                        <div id="statusMessage" class="text-center text-sm font-medium hidden"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="guide" class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-6 md:p-8 mb-12">
            <h2 class="text-3xl font-bold text-center mb-8 gradient-text">How to Use</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card text-center p-6 rounded-xl">
                    <i class="fas fa-edit text-4xl text-blue-500 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-3">1. Enter Data</h3>
                    <p class="text-gray-600 dark:text-gray-300">Input your barcode data and select the appropriate format</p>
                </div>
                <div class="feature-card text-center p-6 rounded-xl">
                    <i class="fas fa-palette text-4xl text-purple-500 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-3">2. Customize</h3>
                    <p class="text-gray-600 dark:text-gray-300">Adjust colors, size, and display options to match your needs</p>
                </div>
                <div class="feature-card text-center p-6 rounded-xl">
                    <i class="fas fa-download text-4xl text-green-500 mb-4"></i>
                    <h3 class="text-xl font-semibold mb-3">3. Download</h3>
                    <p class="text-gray-600 dark:text-gray-300">Generate and download your high-quality barcode</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-8 mt-16 text-white" style="background-color: <?php echo $footerColor; ?>;">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-barcode mr-2"></i>
                        Professional Barcode Generator
                    </h3>
                    <p class="text-gray-200 leading-relaxed">
                        Create professional high-quality barcodes with multiple formats and customization options. 
                        Free, fast, and highest quality barcode generation for business and personal use.
                    </p>
                </div>
                
                <!-- Features -->
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-star mr-2"></i>
                        Key Features
                    </h3>
                    <ul class="space-y-2 text-gray-200">
                        <li><i class="fas fa-check text-green-400 mr-2"></i>Multiple barcode formats</li>
                        <li><i class="fas fa-check text-green-400 mr-2"></i>High resolution output</li>
                        <li><i class="fas fa-check text-green-400 mr-2"></i>Custom colors & sizes</li>
                        <li><i class="fas fa-check text-green-400 mr-2"></i>Print-ready quality</li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <i class="fas fa-envelope mr-2"></i>
                        Contact & Support
                    </h3>
                    <div class="text-gray-200 space-y-2">
                        <p><i class="fas fa-user mr-2"></i>Developer: <a href="https://www.fiverr.com/s/YR7RVLp" target="_blank" class="font-bold text-white hover:text-gray-300 transition duration-300">Saieed Rahman</a></p>
                        <p><i class="fas fa-envelope mr-2"></i>Email: <a href="mailto:msa.masum.bd@gmail.com" class="font-bold text-white hover:text-gray-300 transition duration-300">msa.masum.bd@gmail.com</a></p>
                        <p><i class="fas fa-phone mr-2"></i>Phone: <a href="https://wa.me/+974-66489944" target="_blank" class="font-bold text-white hover:text-gray-300 transition duration-300">+974-66489944</a></p>
                        <p><i class="fas fa-code mr-2"></i>Version: 1.0.0</p>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-400 mt-8 pt-6 text-center">
                <p class="text-gray-200">
                    © 2025 <a href="https://saieed-rahman.rf.gd" target="_blank" class="font-bold text-white hover:text-gray-300 transition duration-300">SidMan Solutions</a>  | All Rights Reserved
                </p>
                <div class="flex justify-center space-x-6 mt-4">
                    <a href="https://facebook.com/sr.Maassum" target="_blank" class="text-gray-300 hover:text-white transition duration-300">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="https://twitter.com/fstd_solu10" target="_blank" class="text-gray-300 hover:text-white transition duration-300">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="https://wa.me/+974-66489944" target="_blank" class="text-gray-300 hover:text-white transition duration-300">
                        <i class="fab fa-whatsapp text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Toggle mobile menu
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu) {
                mobileMenu.classList.toggle('hidden');
            }
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuButton = document.querySelector('button[onclick="toggleMobileMenu()"]');
            
            if (mobileMenu && !mobileMenu.contains(event.target) && 
                menuButton && !menuButton.contains(event.target)) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
    <script src="assets/js/barcode.js"></script>
</body>
</html>