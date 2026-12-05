<?php
/**
 * CivicBridge - Database Configuration & PDO Connection
 *
 * Default configuration for Windows XAMPP (MySQL / MariaDB).
 * Update these constants if your local or production credentials differ.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'civicbridge');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Create and return a reusable PDO database connection.
 *
 * Uses utf8mb4 encoding, exception error mode, associative fetch mode,
 * and disables emulated prepares for stronger SQL injection protection.
 *
 * @return PDO
 * @throws PDOException When the database connection fails.
 */
function getDBConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Log the detailed error to the server error log without exposing credentials.
        error_log('CivicBridge DB Connection Error: ' . $e->getMessage());
        throw new PDOException('Unable to connect to the CivicBridge database. Please check your configuration.', (int) $e->getCode());
    }
}

/**
 * Safely attempt a database connection without halting page rendering.
 * Useful for foundation pages that can gracefully fall back to demo data.
 *
 * @return PDO|null Returns PDO instance on success, or null if unavailable.
 */
function tryDBConnection(): ?PDO
{
    try {
        return getDBConnection();
    } catch (PDOException $e) {
        return null;
    }
}
