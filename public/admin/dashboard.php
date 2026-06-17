<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../src/Models/Admin.php';

// Enforce Admin Role
AuthMiddleware::checkRole('admin');

$admin = new Admin();
$currentAdminId = $_SESSION['user_id'];

// Handle Deletions
if (isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $userIdToDelete = $_POST['user_id'];
    $admin->deleteUser($userIdToDelete, $currentAdminId);
    // Redirect to prevent form resubmission
    header("Location: dashboard.php");
    exit();
}

$users = $admin->getUsers($currentAdminId);
$stats = $admin->getDashboardStats(); // Bonus Feature
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MedCore</title>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarAdmin">
                <div class="navbar-nav ms-auto align-items-center">
                    <span class="nav-item nav-link fw-medium me-3 text-dark">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="/health_database_system/public/logout.php" class="btn btn-outline-danger btn-sm fw-semibold rounded-pill px-3">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0 text-dark">Dashboard Overview</h2>
        </div>
        
        <!-- Dashboard Statistics -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-value text-primary"><?php echo $stats['total_users']; ?></div>
                    <div class="stat-label">Total Users</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="border-top-color: var(--secondary-color);">
                    <div class="stat-value" style="color: var(--secondary-color);"><?php echo $stats['total_doctors']; ?></div>
                    <div class="stat-label">Doctors</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="border-top-color: #10b981;">
                    <div class="stat-value" style="color: #10b981;"><?php echo $stats['total_patients']; ?></div>
                    <div class="stat-label">Patients</div>
                </div>
            </div>
        </div>

        <div class="card card-premium mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold fs-4 mb-0 text-dark">System Users</h3>
                    <div class="d-flex gap-2">
                        <a href="add_doctor.php" class="btn btn-primary btn-sm px-3 fw-medium">+ Add Doctor</a>
                        <a href="add_patient.php" class="btn btn-primary btn-sm px-3 fw-medium">+ Add Patient</a>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover table-premium align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Role</th>
                                <th scope="col">Joined</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="fw-medium text-dark"><?php echo htmlspecialchars($u['name']); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($u['email']); ?></td>
                                <td>
                                    <?php 
                                        $badgeClass = 'bg-secondary';
                                        if($u['role'] == 'admin') $badgeClass = 'bg-danger';
                                        elseif($u['role'] == 'doctor') $badgeClass = 'bg-primary';
                                        elseif($u['role'] == 'patient') $badgeClass = 'bg-success';
                                    ?>
                                    <span class="badge rounded-pill <?php echo $badgeClass; ?> px-3 py-2 fw-medium">
                                        <?php echo ucfirst($u['role']); ?>
                                    </span>
                                </td>
                                <td class="text-muted"><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                <td class="text-end">
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($users)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No other users found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
