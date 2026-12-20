<?php
/**
 * Database configuration and mysqli connection helper.
 * Uses environment variables when available, with standard local MySQL/XAMPP defaults.
 */

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_NAME', getenv('DB_NAME') ?: 'tourist_guide_db');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 3307));

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function get_db_connection(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }

    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        $conn->set_charset('utf8mb4');
        return $conn;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        die(
            '<h2>Database Connection Error</h2>' .
            '<p>Could not connect to MySQL database <code>' . htmlspecialchars(DB_NAME) . '</code>.</p>' .
            '<p>Please make sure MySQL is running and you have imported <code>database.sql</code>.</p>' .
            '<p><small>Details: ' . htmlspecialchars($e->getMessage()) . '</small></p>'
        );
    }
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
