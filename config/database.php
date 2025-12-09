<?php
declare(strict_types=1);
$envPath = __DIR__ . '/../.env';

if (!file_exists($envPath)) {
    die(".env file not found");
}

$env = parse_ini_file($envPath);

$host     = $env['DB_HOST'] ?? 'localhost';
$port     = $env['DB_PORT'] ?? '5432';
$dbname   = $env['DB_NAME'] ?? 'StudentCRUDWebApp';
$user     = $env['DB_USER'] ?? 'postgres';
$password = $env['DB_PASS'] ?? '12345';

$dsn = "pgsql:host={$host};port={$port};dbname={$dbname}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    // echo "Connected to PostgreSQL successfully!";
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// IMPORTANT: tắt emulate prepares để driver gửi binary đúng (không nhồi tham số vào SQL như text)
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    return $pdo;
} catch (PDOException $e) {
    die("PostgreSQL connection failed: " . $e->getMessage());
}
