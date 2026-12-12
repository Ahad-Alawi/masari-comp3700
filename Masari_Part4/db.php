<?php
$host = '127.0.0.1';
$user = 'root';
$pass = 'root';
$dbname = 'masari';
$port = 8889;

// Connect to the Masari database
function connectDB() {
    global $host, $user, $pass, $dbname, $port;

    $db = new mysqli($host, $user, $pass, $dbname, $port);

    if ($db->connect_error) {
        throw new Exception('Database connection failed.');
    }

    $db->set_charset('utf8mb4');
    return $db;
}

// Make text safe to display in HTML
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Run SQL queries with parameters
function runQuery($db, $sql, $values = [], $types = '') {
    $stmt = $db->prepare($sql);

    if (!$stmt) {
        throw new Exception('SQL statement could not be prepared.');
    }

    if ($types) {
        $stmt->bind_param($types, ...$values);
    }

    $stmt->execute();
    return $stmt;
}
?>