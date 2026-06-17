<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../src/Models/Doctor.php';
require_once __DIR__ . '/../../src/Models/User.php';

AuthMiddleware::checkRole('doctor');

$doctorId = $_SESSION['user_id'];
$doctor = new Doctor();
$userObj = new User();

// Validate Patient ID from URL
if (!isset($_GET['patient_id']) || empty($_GET['patient_id'])) {
    header("Location: dashboard.php");
    exit();
}

$patientId = $_GET['patient_id'];
$patient = $userObj->getUserById($patientId);

if (!$patient || $patient['role'] !== 'patient') {
    die("Invalid Patient.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visitDate = trim($_POST['visit_date']);
    $diagnosis = trim($_POST['diagnosis']);
    $notes = trim($_POST['notes']);

    if (empty($visitDate) || empty($diagnosis)) {
        $error = 'Visit Date and Diagnosis are required.';
    } else {
        $recordId = $doctor->addRecord($doctorId, $patientId, $diagnosis, $notes, $visitDate);
        if ($recordId) {
            $success = "Medical record added successfully. You will be redirected shortly.";
            header("refresh:2;url=view_record.php?id=" . $recordId);
        } else {
            $error = 'Failed to add medical record.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical Record - MedCore</title>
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
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm fw-medium rounded-pill px-3 me-3">&larr; Back to Dashboard</a>
                <a href="/health_database_system/public/logout.php" class="btn btn-outline-danger btn-sm fw-semibold rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="card card-premium mx-auto" style="max-width: 600px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="fw-bold mb-3 text-dark text-center">Add Medical Record</h2>
                <div class="alert alert-secondary border-0 text-center text-dark mb-4 rounded-3">
                    Patient: <strong class="text-primary"><?php echo htmlspecialchars($patient['name']); ?></strong>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger shadow-sm rounded-3"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success shadow-sm rounded-3"><?php echo $success; ?></div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label" for="visit_date">Visit Date <span class="text-danger">*</span></label>
                            <input type="date" id="visit_date" name="visit_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label" for="diagnosis">Diagnosis <span class="text-danger">*</span></label>
                            <textarea id="diagnosis" name="diagnosis" class="form-control" rows="3" placeholder="Enter initial diagnosis..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label" for="notes">Clinical Notes</label>
                            <textarea id="notes" name="notes" class="form-control" rows="5" placeholder="Enter any additional observations or notes..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Save Record</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
