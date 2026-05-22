<?php
/**
 * Database configuration
 * Copy config/database.example.php settings or edit below for your environment
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'medisync');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'MediSync');
define('APP_URL', 'http://localhost/medisync');
define('APP_ROOT', dirname(__DIR__));

// API Keys (optional - set in .env or here)
define('GOOGLE_MAPS_API_KEY', ''); // Add your Google Maps API key
define('OPENWEATHER_API_KEY', ''); // Add OpenWeatherMap API key for health alerts

// Staff registration: required when signing up as Admin (change for production)
define('ADMIN_REGISTER_CODE', 'medisync2026');

// Upload settings
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

function getDBConnection(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('Database connection failed. Please import database/medisync.sql and check config/database.php');
        }
    }
    return $pdo;
}
