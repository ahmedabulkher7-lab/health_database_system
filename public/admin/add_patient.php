<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../src/Models/Admin.php';

AuthMiddleware::checkRole('admin');

$admin = new Admin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Name, Email, and Password are required.';
    } else {
        $added = $admin->addPatient($name, $email, $password, $phone);
        if ($added) {
            $success = "Patient added successfully!";
        } else {
            $error = 'Failed to add patient. Email might be in use.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient - MedCore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <!-- Premium Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-premium sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class="fs-4 fw-bold text-primary">MedCore Admin</span>
            </a>
            <div class="d-flex align-items-center">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-medium rounded-pill px-3 me-3">&larr; Back to Dashboard</a>
                <a href="/health_database_system/public/logout.php" class="btn btn-outline-danger btn-sm fw-semibold rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="card card-premium mx-auto" style="max-width: 500px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="fw-bold mb-4 text-dark text-center">Add New Patient</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm rounded-3"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success shadow-sm rounded-3"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label" for="name">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="patient@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label" for="password">Initial Password <span class="text-danger">*</span></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Add Patient</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
