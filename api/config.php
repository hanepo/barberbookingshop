<?php
// --- DATABASE CONNECTION & ERROR HANDLING ---

// Allow access from any origin (for development)
header("Access-Control-Allow-Origin: *");
// Set the content type to JSON for all API responses
header("Content-Type: application/json; charset=UTF-8");
// Specify allowed methods
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// --- UTILITY FUNCTION ---
function send_json_response($data) {
    // Clean any previous output buffer
    if (ob_get_level() > 0) {
        ob_end_clean();
    }
    // Encode the data to JSON and terminate the script
    die(json_encode($data));
}

// ================== DEBUGGING SETTINGS ==================
// This will help us see any errors that might still occur.
error_reporting(E_ALL);
ini_set('display_errors', 1);
// ========================================================

// --- Database Credentials ---
$host = '127.0.0.1:3306'; // Use 127.0.0.1 instead of localhost
$dbname = 'barbershop_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

// --- PDO Connection ---
try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    // This is the PDO connection object that other files will use
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    // If the connection fails, send a clean JSON error response
    send_json_response([
        'status' => 'error',
        'message' => 'Database Connection Failed: ' . $e->getMessage()
    ]);
}
?>
