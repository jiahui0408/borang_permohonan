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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-end gap-2 mb-3">
                        <span class="badge bg-primary">Session</span>
                        <span class="badge bg-success">Cookies</span>
                        <span class="badge bg-dark">MySQL</span>
                    </div>

                    <h2 class="text-center mb-4">Application Form</h2>

                    <form action="proses.php" method="POST" novalidate>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">:</span>
                                <input 
                                    type="text" 
                                    class="form-control <?php echo !empty($errors['name']) ? 'is-invalid' : ''; ?>" 
                                    id="name" 
                                    name="name" 
                                    placeholder="Enter your full name"
                                    value="<?php echo htmlspecialchars($old['name'] ?? ''); ?>"
                                >
                            </div>
                            <?php if (!empty($errors['name'])): ?>
                                <div class="text-danger small mt-1">
                                    <?php echo htmlspecialchars($errors['name']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="ic" class="form-label fw-bold">
                                Identity Card Number <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">:</span>
                                <input 
                                    type="text" 
                                    class="form-control <?php echo !empty($errors['ic']) ? 'is-invalid' : ''; ?>" 
                                    id="ic" 
                                    name="ic" 
                                    placeholder="Example: 030512025543"
                                    value="<?php echo htmlspecialchars($old['ic'] ?? ''); ?>"
                                >
                            </div>
                            <?php if (!empty($errors['ic'])): ?>
                                <div class="text-danger small mt-1">
                                    <?php echo htmlspecialchars($errors['ic']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="emel" class="form-label fw-bold">
                                Email <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">:</span>
                                <input 
                                    type="text" 
                                    class="form-control <?php echo !empty($errors['emel']) ? 'is-invalid' : ''; ?>" 
                                    id="emel" 
                                    name="emel" 
                                    placeholder="Example: name@gmail.com"
                                    value="<?php echo htmlspecialchars($old['emel'] ?? ''); ?>"
                                >
                            </div>
                            <?php if (!empty($errors['emel'])): ?>
                                <div class="text-danger small mt-1">
                                    <?php echo htmlspecialchars($errors['emel']); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="index.php?clear=1" class="btn btn-outline-danger">Clear Session & Cookie</a>
                    </form>

                    <hr class="my-4">

                    <div class="mb-3">
                        <h6 class="text-primary fw-bold">Session <small class="text-muted fw-normal">(Lost when browser closes)</small></h6>
                        <?php if (!empty($session_data)): ?>
                            <div class="alert alert-primary py-2 mb-0">
                                <strong>Name:</strong> <?php echo htmlspecialchars($session_data['name']); ?> | 
                                <strong>IC:</strong> <?php echo htmlspecialchars($session_data['ic']); ?> | 
                                <strong>Email:</strong> <?php echo htmlspecialchars($session_data['emel']); ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary py-2 mb-0">No Session data.</div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-success fw-bold">Cookies <small class="text-muted fw-normal">(Lost after 60 seconds)</small></h6>
                        <?php if (!empty($cookie_data)): ?>
                            <div class="alert alert-success py-2 mb-0">
                                <strong>Name:</strong> <?php echo htmlspecialchars($cookie_data['name']); ?> | 
                                <strong>IC:</strong> <?php echo htmlspecialchars($cookie_data['ic']); ?> | 
                                <strong>Email:</strong> <?php echo htmlspecialchars($cookie_data['emel']); ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary py-2 mb-0">No Cookie data (or expired).</div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <h6 class="text-dark fw-bold">MySQL <small class="text-muted fw-normal">(Permanent data)</small></h6>
                        <?php if (!$mysql_connected): ?>
                            <div class="alert alert-warning py-2 mb-0">MySQL not connected.</div>
                        <?php elseif (count($mysql_rows) > 0): ?>
                            <table class="table table-bordered table-striped table-sm mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Full Name</th>
                                        <th>IC Number</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mysql_rows as $row): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['ic'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['emel'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-secondary py-2 mb-0">No MySQL data yet.</div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
