<?php
/**
 * Simple Daily Email Notifications Script
 * Uses PHP mail() function - No SMTP required
 * Automatically sends emails to clients and admin (accounts@cybaemtech.com)
 * 
 * This script can be:
 * 1. Called via cron job at scheduled time
 * 2. Called via URL for testing/manual trigger
 */

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Set CORS headers for web access
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Include the simple mail service
require_once __DIR__ . '/SimpleMailService.php';

$startTime = microtime(true);
$logMessage = "===== Simple Email Notifications Started: " . date('Y-m-d H:i:s') . " =====\n";
error_log($logMessage);

try {
    // Initialize the simple email service
    $emailService = new SimpleMailService();
    
    // Send daily notifications
    $results = $emailService->sendDailyNotifications();
    
    // Calculate execution time
    $executionTime = round((microtime(true) - $startTime), 2);
    
    // Create summary report
    $summary = [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'execution_time' => $executionTime . ' seconds',
        'total_processed' => $results['total'],
        'emails_sent' => $results['sent'],
        'emails_failed' => $results['failed'],
        'details' => $results['details'],
        'message' => 'Daily notifications processed successfully',
        'admin_email' => 'accounts@cybaemtech.com'
    ];
    
    // Log the summary
    error_log(json_encode($summary));
    
    // Return JSON response
    echo json_encode($summary, JSON_PRETTY_PRINT);
    exit(0);
    
} catch (Exception $e) {
    $executionTime = round((microtime(true) - $startTime), 2);
    $errorResponse = [
        'success' => false,
        'timestamp' => date('Y-m-d H:i:s'),
        'execution_time' => $executionTime . ' seconds',
        'error' => $e->getMessage(),
        'message' => 'Failed to process daily notifications'
    ];
    
    error_log(json_encode($errorResponse));
    
    http_response_code(500);
    echo json_encode($errorResponse, JSON_PRETTY_PRINT);
    exit(1);
}
?>
