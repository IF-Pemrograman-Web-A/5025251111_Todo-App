<?php
$envPath = __DIR__ . '/.env';
if (!file_exists($envPath)) {
    http_response_code(500);
    die(json_encode(['status' => 'error', 'message' => 'File konfigurasi .env tidak ditemukan.']));
}

$env = parse_ini_file($envPath);

$isDebug = isset($env['APP_DEBUG']) && $env['APP_DEBUG'] === 'true';
ini_set('display_errors', $isDebug ? '1' : '0');
error_reporting($isDebug ? E_ALL : 0);

$host = $env['DB_HOST'] ?? 'localhost';
$user = $env['DB_USER'] ?? 'root';
$pass = $env['DB_PASS'] ?? '';
$db   = $env['DB_NAME'] ?? 'todo_app';
$port = isset($env['DB_PORT']) ? (int)$env['DB_PORT'] : 3306;

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['status' => 'error', 'message' => 'Koneksi database gagal.']));
}

$conn->set_charset('utf8mb4');
?>