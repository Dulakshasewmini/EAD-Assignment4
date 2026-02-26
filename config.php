<?php
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'studentdb');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('<div style="font-family:monospace;background:#050810;color:#f87171;padding:2rem;border:1px solid #450a0a;border-radius:8px;margin:2rem;">
        <strong>⚠ Connection Failed:</strong><br><br>' . $conn->connect_error . '
    </div>');
}
$conn->set_charset("utf8");
?>
