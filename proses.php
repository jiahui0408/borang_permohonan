<?php
session_start();
require_once __DIR__ . '/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$ic   = trim($_POST['ic'] ?? '');
$emel = trim($_POST['emel'] ?? '');

$errors = [];

if ($name === '') {
    $errors['name'] = 'Please enter your full name';
}

if ($ic === '') {
    $errors['ic'] = 'Please enter your identity card number';
} elseif (!ctype_digit($ic)) {
    $errors['ic'] = 'Identity card number must contain digits only';
} elseif (strlen($ic) !== 12) {
    $errors['ic'] = 'Identity card number must be 12 digits';
}

if ($emel === '') {
    $errors['emel'] = 'Please enter your email';
} elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = 'Your email is incomplete';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'name' => $name,
        'ic'   => $ic,
        'emel' => $emel
    ];
    header('Location: index.php');
    exit;
}

$_SESSION['session_data'] = [
    'name' => $name,
    'ic'   => $ic,
    'emel' => $emel
];

$cookie_value = json_encode([
    'name' => $name,
    'ic'   => $ic,
    'emel' => $emel
]);
setcookie('cookie_data', $cookie_value, time() + 60, '/');

try {
    $conn = get_db_connection();
    $current_id = $_SESSION['current_id'] ?? null;

    if (!empty($current_id)) {
        $stmt = $conn->prepare("UPDATE permohonan SET name = ?, ic = ?, emel = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $ic, $emel, $current_id);
        $stmt->execute();
        $stmt->close();
    } else {
        $stmt = $conn->prepare("INSERT INTO permohonan (name, ic, emel) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $ic, $emel);
        $stmt->execute();
        $_SESSION['current_id'] = (int)$conn->insert_id;
        $stmt->close();
    }

    $conn->close();
} catch (Throwable $e) {
    error_log('proses.php DB error: ' . $e->getMessage());
    $_SESSION['db_error'] = 'Database operation failed.';
}

header('Location: index.php');
exit;