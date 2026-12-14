<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'db_permohonan');
if ($conn->connect_error) {
    die('Sambungan database gagal: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

$source = $_POST['source'] ?? 'session';
if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

$data = [
    'name' => trim($_POST['name'] ?? ''),
    'ic'   => trim($_POST['ic'] ?? ''),
    'emel' => trim($_POST['emel'] ?? '')
];

$errors = [];

if ($data['name'] === '') {
    $errors['name'] = 'Please enter your full name';
}

if ($data['ic'] === '') {
    $errors['ic'] = 'Please enter your identity card number';
} elseif (!ctype_digit($data['ic'])) {
    $errors['ic'] = 'Identity card number must contain digits only';
} elseif (strlen($data['ic']) !== 12) {
    $errors['ic'] = 'Identity card number must be 12 digits';
}

if ($data['emel'] === '') {
    $errors['emel'] = 'Please enter your email';
} elseif (!filter_var($data['emel'], FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = 'Your email is incomplete';
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = $data;
    $conn->close();
    header('Location: index.php?source=' . urlencode($source));
    exit;
}

$_SESSION['session_data'] = $data;
setcookie('cookie_data', json_encode($data), time() + 60, '/');

$result = $conn->query("SELECT id FROM permohonan ORDER BY id DESC LIMIT 1");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $id = (int)$row['id'];

    $stmt = $conn->prepare("UPDATE permohonan SET name = ?, ic = ?, emel = ? WHERE id = ?");
    $stmt->bind_param("sssi", $data['name'], $data['ic'], $data['emel'], $id);
    $stmt->execute();
    $stmt->close();
} else {
    $stmt = $conn->prepare("INSERT INTO permohonan (name, ic, emel) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $data['name'], $data['ic'], $data['emel']);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

header('Location: index.php?source=' . urlencode($source));
exit;