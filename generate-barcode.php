<?php
/**
 * Professional Barcode Generator - Backend Processing
 * 
 * @package BARCG
 * @author Saieed Rahman
 * @version 1.0.0
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'includes/config.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON input');
    }
    
    $barcodeData = $input['data'] ?? '';
    $format = $input['format'] ?? 'CODE128';
    $productName = $input['productName'] ?? '';
    
    if (empty($barcodeData)) {
        throw new Exception('Barcode data is required');
    }
    
    // Validate format
    $allowedFormats = ['CODE128', 'EAN13', 'EAN8', 'UPC', 'ISBN', 'CODE39', 'ITF14', 'MSI', 'pharmacode', 'codabar'];
    if (!in_array($format, $allowedFormats)) {
        throw new Exception('Invalid barcode format');
    }
    
    // Track barcode generation
    trackBarcodeGeneration($format);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'data' => $barcodeData,
        'format' => $format,
        'productName' => $productName,
        'timestamp' => time()
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'error' => $e->getMessage(),
        'success' => false
    ]);
}
?>
