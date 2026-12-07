<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $_SESSION['error'] = 'Error: Full Name is required.';
        $_SESSION['old_name'] = $name;
        header('Location: index.php');
        exit;
    }

    $_SESSION['session_name'] = $name;

    setcookie('cookie_name', $name, time() + 60, '/');

    try {
        $conn = mysqli_connect('localhost', 'root', '', 'db_permohonan');
        if ($conn) {
            $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (name) VALUES (?)");
            mysqli_stmt_bind_param($stmt, "s", $name);
            mysqli_stmt_execute($stmt);
            mysqli_close($conn);
        }
    } catch (Throwable $e) {
    }

    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}