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
                        <a href="index.php?source=session" class="btn btn-sm <?= $source === 'session' ? 'btn-primary' : 'btn-outline-primary' ?>">Session</a>
                        <a href="index.php?source=cookies" class="btn btn-sm <?= $source === 'cookies' ? 'btn-success' : 'btn-outline-success' ?>">Cookies</a>
                        <a href="index.php?source=mysql" class="btn btn-sm <?= $source === 'mysql' ? 'btn-dark' : 'btn-outline-dark' ?>">MySQL</a>
                    </div>

                    <h2 class="text-center mb-4">Application Form</h2>

                    <form action="proses.php" method="POST" novalidate>
                        <input type="hidden" name="source" value="<?= e($source) ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">
                                Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">:</span>
                                <input
                                    type="text"
                                    class="form-control <?= !empty($errors['name']) ? 'is-invalid' : '' ?>"
                                    id="name"
                                    name="name"
                                    placeholder="Enter your full name"
                                    value="<?= e($data['name']) ?>"
                                >
                            </div>
                            <?php if (!empty($errors['name'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= e($errors['name']) ?>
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
                                    class="form-control <?= !empty($errors['ic']) ? 'is-invalid' : '' ?>"
                                    id="ic"
                                    name="ic"
                                    placeholder="Example: 030512025543"
                                    value="<?= e($data['ic']) ?>"
                                >
                            </div>
                            <?php if (!empty($errors['ic'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= e($errors['ic']) ?>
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
                                    class="form-control <?= !empty($errors['emel']) ? 'is-invalid' : '' ?>"
                                    id="emel"
                                    name="emel"
                                    placeholder="Example: name@gmail.com"
                                    value="<?= e($data['emel']) ?>"
                                >
                            </div>
                            <?php if (!empty($errors['emel'])): ?>
                                <div class="text-danger small mt-1">
                                    <?= e($errors['emel']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>