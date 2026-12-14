<?php
session_start();
require_once __DIR__ . '/functions.php';

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$db_error = $_SESSION['db_error'] ?? null;
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['db_error']);

$session_data = $_SESSION['session_data'] ?? null;
$cookie_data = isset($_COOKIE['cookie_data']) ? json_decode($_COOKIE['cookie_data'], true) : null;

$mysql_rows = [];
$mysql_connected = false;

try {
    $conn = get_db_connection();
    $mysql_connected = true;
    $result = $conn->query("SELECT * FROM permohonan ORDER BY id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $mysql_rows[] = $row;
        }
    }
    $conn->close();
} catch (Throwable $e) {
    error_log('index.php DB error: ' . $e->getMessage());
    $mysql_connected = false;
    $db_error = 'Unable to load MySQL records.';
}

require_once __DIR__ . '/borang.view.php';