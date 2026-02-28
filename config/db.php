<?php
// =============================================
// config/db.php — Secure Database Connection
// =============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'online_shop');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;text-align:center;padding:50px;color:#dc3545;">
        <h2>Database Connection Failed</h2>
        <p>Please ensure XAMPP MySQL is running and the database has been imported.</p>
        <code>' . htmlspecialchars($conn->connect_error) . '</code>
    </div>');
}

$conn->set_charset('utf8mb4');
