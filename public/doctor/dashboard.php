<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../src/Models/Doctor.php';

AuthMiddleware::checkRole('doctor');

$doctor = new Doctor();
$doctorId = $_SESSION['user_id'];

$stats = $doctor->getDashboardStats($doctorId);
$recentRecords = $doctor->getRecentRecords($doctorId);
$myPatients = $doctor->getMyPatients($doctorId);

// Handle Patient Search
$searchResults = [];
$searchQuery = '';
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchQuery = trim($_GET['search']);
    $searchResults = $doctor->searchPatients($searchQuery);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - MedCore</title>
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
                <span class="fs-4 fw-bold text-primary">MedCore Doctor Portal</span>
            </a>
            <div class="d-flex align-items-center">
                <span class="nav-item nav-link fw-medium me-3 text-dark">Dr. <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="/health_database_system/public/logout.php" class="btn btn-outline-danger btn-sm fw-semibold rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-bold mb-4 text-dark">Dashboard Overview</h2>
        
        <!-- Dashboard Statistics -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-value text-primary"><?php echo $stats['total_patients']; ?></div>
                    <div class="stat-label">My Patients</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card" style="border-top-color: var(--secondary-color);">
                    <div class="stat-value" style="color: var(--secondary-color);"><?php echo $stats['total_records']; ?></div>
                    <div class="stat-label">Total Records Created</div>
                </div>
            </div>
        </div>

        <!-- Patient Search -->
        <div class="card card-premium mb-5">
            <div class="card-body p-4">
                <h3 class="fw-bold fs-4 mb-3 text-dark">Search Patients</h3>
                <form method="GET" action="" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                    <button type="submit" class="btn btn-primary px-4 fw-medium">Search</button>
                    <?php if ($searchQuery): ?>
                        <a href="dashboard.php" class="btn btn-outline-secondary px-4 fw-medium">Clear</a>
                    <?php endif; ?>
                </form>

                <?php if ($searchQuery): ?>
                    <div class="mt-4">
                        <h4 class="fs-5 fw-bold mb-3">Search Results</h4>
                        <?php if (empty($searchResults)): ?>
                            <div class="alert alert-light text-muted border">No patients found matching "<?php echo htmlspecialchars($searchQuery); ?>"</div>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($searchResults as $p): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center p-3 border rounded mb-2">
                                        <div>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($p['name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($p['email']); ?></small>
                                        </div>
                                        <a href="add_record.php?patient_id=<?php echo $p['id']; ?>" class="btn btn-sm btn-primary rounded-pill px-3">Add Record</a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Records -->
        <div class="card card-premium mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold fs-4 mb-0 text-dark">Recent Medical Records</h3>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover table-premium align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Patient Name</th>
                                <th scope="col">Visit Date</th>
                                <th scope="col">Diagnosis</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentRecords as $record): ?>
                            <tr>
                                <td class="fw-medium text-dark"><?php echo htmlspecialchars($record['patient_name']); ?></td>
                                <td class="text-muted"><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars(substr($record['diagnosis'], 0, 50)) . (strlen($record['diagnosis']) > 50 ? '...' : ''); ?></td>
                                <td class="text-end">
                                    <a href="view_record.php?id=<?php echo $record['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">View / Edit</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentRecords)): ?>
                                <tr><td colspan="4" class="text-center py-4 text-muted">No records created yet. Search for a patient to create one.</td></tr>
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
