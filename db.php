<?php
// Database connection (PostgreSQL).
// Credentials come from environment variables so they are never stored in the repo.
// Copy .env.example to .env, or set DB_HOST, DB_NAME, DB_USER, DB_PASS on your server.

$env = __DIR__ . '/.env';
if (is_readable($env)) {
    foreach (file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] === '#' || strpos($line, '=') === false) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        putenv("$k=$v");
    }
}

$host     = getenv('DB_HOST') ?: 'localhost';
$dbname   = getenv('DB_NAME') ?: 'farmer_market';
$user     = getenv('DB_USER') ?: 'postgres';
$password = getenv('DB_PASS') ?: '';

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

if (!$conn) {
    error_log('DB connection failed: ' . pg_last_error());
    die('Database connection failed. Please try again later.');
}
?>
