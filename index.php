<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'db_permohonan');
if ($conn->connect_error) {
    die('Sambungan database gagal: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

$source = $_GET['source'] ?? 'session';
if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

$data = [
    'name' => '',
    'ic'   => '',
    'emel' => ''
];

if ($source === 'session' && isset($_SESSION['session_data']) && is_array($_SESSION['session_data'])) {
    $data = array_merge($data, $_SESSION['session_data']);
} elseif ($source === 'cookies' && isset($_COOKIE['cookie_data'])) {
    $cookieData = json_decode($_COOKIE['cookie_data'], true);
    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
} elseif ($source === 'mysql') {
    $result = $conn->query("SELECT name, ic, emel FROM permohonan ORDER BY id DESC LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
if (!empty($old)) {
    $data = array_merge($data, $old);
}

unset($_SESSION['errors'], $_SESSION['old']);
$conn->close();

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php';