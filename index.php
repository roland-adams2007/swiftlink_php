<?php
ob_start();

// ----------------------
// Error Handling Setup
// ----------------------
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/autoload.php';
require_once __DIR__ . '/core/middleware.php';

// ----------------------
// Load Environment Variables
// ----------------------
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Example usage (optional check)
// $dbHost = $_ENV['DB_HOST'] ?? 'localhost';

// ----------------------
// Error and Exception Handlers
// ----------------------
set_error_handler(function ($severity, $message, $file, $line) {
    log_message("Error: [$severity] $message in $file on line $line");
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error']);
    exit;
});

set_exception_handler(function ($exception) {
    log_message("Uncaught Exception: " . $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine());
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error']);
    exit;
});

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error) {
        log_message("Fatal Error: [{$error['type']}] {$error['message']} in {$error['file']} on line {$error['line']}");
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
    }
});

// ----------------------
// CORS & Middleware
// ----------------------
$allowedOrigins = [];
Middleware::handleCORS($allowedOrigins);
$method = Middleware::allowMethods(['GET', 'POST']);
Middleware::rateLimit();

include_once("connection/connection.php");
include_once("connection/createtable.php");
include_once("connection/query.php");

// ----------------------
// Input Handling
// ----------------------
$data = [];
if ($method === 'POST') {
    if (!isset($_SERVER['CONTENT_TYPE']) || $_SERVER['CONTENT_TYPE'] !== 'application/json') {
        http_response_code(400);
        die(json_encode(['error' => 'Invalid Content-Type. Expected application/json.']));
    }
    $input_data = file_get_contents("php://input");
    if (strlen($input_data) > 10 * 1024 * 1024) {
        http_response_code(413);
        die(json_encode(['error' => 'Payload too large.']));
    }
    $data = json_decode($input_data, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        die(json_encode(['error' => 'Invalid JSON payload.']));
    }
} elseif ($method === 'GET') {
    $data = $_GET;
}

$data = Middleware::sanitize($data);

// ----------------------
// Routing
// ----------------------
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/index.php', '', $uri);
$baseDir = '/' . basename(dirname(__FILE__));
$uri = preg_replace("#^{$baseDir}#", '', $uri);
$route = strtolower(trim($uri, '/'));

include_once __DIR__ . '/routes/api.php';

ob_end_flush();
