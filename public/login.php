<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Models/User.php';
require_once __DIR__ . '/../src/Middleware/AuthMiddleware.php';

// If already logged in, redirect based on role
AuthMiddleware::checkGuest();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $userObj = new User();
        $user = $userObj->login($email, $password);

        if ($user) {
            AuthMiddleware::redirectBasedOnRole($user['role']);
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MedCore Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/style.css?v=2">
</head>
<body class="auth-bg">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card card-premium w-100" style="max-width: 450px;">
            <div class="card-body p-5">
                <h2 class="text-center fw-bold mb-2 text-dark">MedCore Hospital</h2>
                <p class="text-center text-muted mb-4">Login to access your portal</p>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm rounded-3"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="name@example.com" required autofocus>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 mb-3 py-2 fw-semibold">Sign In</button>
                    <div class="text-center mt-3">
                        <a href="register.php" class="text-decoration-none text-primary fw-medium">Don't have an account? Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
