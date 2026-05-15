<?php
// =====================================================
// TripGenius — central configuration
// =====================================================

// --- Database ---
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default
define('DB_NAME', 'tripgenius');

// --- App ---
define('APP_NAME', 'TripGenius');
define('BASE_URL', '/tripgenius'); // Adjust if you deploy under a different folder

// --- Optional API keys (leave blank to use rule-based fallback) ---
define('OPENAI_API_KEY', '');                 // sk-...
define('OPENAI_MODEL',   'gpt-4o-mini');
define('GOOGLE_MAPS_KEY', '');                // for embed/static maps (optional)

// --- Session ---
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- DB connection (PDO) ---
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
