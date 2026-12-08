<?php
session_start();

if (isset($_GET['clear'])) {
    unset($_SESSION['session_data']);
    setcookie('cookie_data', '', time() - 3600, '/');
    header('Location: index.php');
    exit;
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

$session_data = $_SESSION['session_data'] ?? null;
$cookie_data = isset($_COOKIE['cookie_data']) ? json_decode($_COOKIE['cookie_data'], true) : null;

$mysql_rows = [];
$mysql_connected = false;

try {
    $conn = mysqli_connect('localhost', 'root', '', 'db_permohonan');
    if ($conn) {
        $mysql_connected = true;
        $result = mysqli_query($conn, "SELECT * FROM permohonan ORDER BY id DESC");
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $mysql_rows[] = $row;
            }
        }
        mysqli_close($conn);
    }
} catch (Throwable $e) {
    $mysql_connected = false;
}

require 'borang.view.php';