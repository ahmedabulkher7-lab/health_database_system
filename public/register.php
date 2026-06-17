<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Middleware/AuthMiddleware.php';

AuthMiddleware::checkGuest();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];

    // Basic validation
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $error = 'Please fill in all required fields.';
    } elseif (!in_array($role, ['doctor', 'patient'])) {
        $error = 'Invalid role selected.';
    } else {
        $userObj = new User();
        $registered = $userObj->register($name, $email, $password, $role, $phone);

        if ($registered) {
            $success = 'Registration successful! You can now <a href="index.php" class="alert-link">login</a>.';
        } else {
            $error = 'Registration failed. Email might already be in use.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MedCore Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css?v=2">
</head>
<body class="auth-bg">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh; padding: 2rem 0;">
        <div class="card card-premium w-100" style="max-width: 500px;">
            <div class="card-body p-5">
                <h2 class="text-center fw-bold mb-2 text-dark">Create an Account</h2>
                <p class="text-center text-muted mb-4">Join the MedCore Hospital</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm rounded-3"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success shadow-sm rounded-3"><?php echo $success; ?></div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label" for="name">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" required autofocus>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="role">Role <span class="text-danger">*</span></label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="">Select a role...</option>
                                <option value="patient">Patient</option>
                                <option value="doctor">Doctor</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 characters" required minlength="6">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-3 py-2 fw-semibold">Register</button>
                        <div class="text-center mt-3">
                            <a href="login.php" class="text-decoration-none text-primary fw-medium">Already have an account? Sign In</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
