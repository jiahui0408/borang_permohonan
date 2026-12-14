<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
        $conn = mysqli_connect('localhost', 'root', '', 'db_permohonan');
        if ($conn) {
            $current_id = $_SESSION['current_id'] ?? null;

            if (!empty($current_id)) {
                $stmt = mysqli_prepare($conn, "UPDATE permohonan SET name = ?, ic = ?, emel = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $name, $ic, $emel, $current_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO permohonan (name, ic, emel) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $name, $ic, $emel);
                mysqli_stmt_execute($stmt);
                $_SESSION['current_id'] = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt);
            }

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