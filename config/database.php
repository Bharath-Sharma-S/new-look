<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    if (ob_get_level() === 0) {
        ob_start();
    }
    session_start();
}

define('APP_NAME', 'ShowPulse');
define('BASE_URL', 'http://localhost/movie-ticket-booking');
define('DB_HOST', 'localhost');
define('DB_NAME', 'movie_ticket_booking');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed. Import database/movie_ticket_booking.sql and check config/database.php.');
}
