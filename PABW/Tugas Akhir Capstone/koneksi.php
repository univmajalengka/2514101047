<?php
$settings = [];
$configPath = __DIR__ . '/database.config.php';
if (is_file($configPath)) {
    $loadedSettings = require $configPath;
    if (is_array($loadedSettings)) {
        $settings = $loadedSettings;
    }
}

$host = $settings['host'] ?? getenv('DB_HOST') ?: '127.0.0.1';
$db = $settings['database'] ?? getenv('DB_NAME') ?: 'curug_muara_jaya';
$user = $settings['username'] ?? getenv('DB_USER') ?: 'root';
$pass = $settings['password'] ?? getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa database.config.php dan pastikan skema database sudah diimpor.');
}
