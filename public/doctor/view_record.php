<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../src/Models/Doctor.php';
require_once __DIR__ . '/../../src/Models/MedicalRecord.php';
require_once __DIR__ . '/../../src/Models/Prescription.php';

AuthMiddleware::checkRole('doctor');

$doctorId = $_SESSION['user_id'];
$doctor = new Doctor();
$recordObj = new MedicalRecord();
$prescriptionObj = new Prescription();

// Validate Record ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$recordId = $_GET['id'];

// SECURITY: Fetch record with role check to ensure doctor owns it
$record = $recordObj->getRecord($recordId, $doctorId, 'doctor');

if (!$record) {
    die("Record not found or unauthorized access.");
}

$error = '';
$success = '';

// Handle Updating Diagnosis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_record') {
    $diagnosis = trim($_POST['diagnosis']);
    $notes = trim($_POST['notes']);

    if (empty($diagnosis)) {
        $error = 'Diagnosis is required.';
    } else {
        $updated = $doctor->updateDiagnosis($recordId, $doctorId, $diagnosis, $notes);
        if ($updated) {
            $success = "Record updated successfully.";
            $record['diagnosis'] = $diagnosis;
            $record['notes'] = $notes;
        } else {
            $error = 'Failed to update record.';
        }
    }
}

// Handle Adding Prescription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_prescription') {
    $medication = trim($_POST['medication']);
    $dosage = trim($_POST['dosage']);
    $instructions = trim($_POST['instructions']);

    if (empty($medication) || empty($dosage)) {
        $error = 'Medication name and dosage are required.';
    } else {
        $added = $doctor->addPrescription($recordId, $doctorId, $medication, $dosage, $instructions);
        if ($added) {
            $success = "Prescription added successfully.";
        } else {
            $error = 'Failed to add prescription.';
        }
    }
}

$prescriptions = $prescriptionObj->getByRecord($recordId);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View/Edit Record - MedCore</title>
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
        <div class="row g-4">
            <!-- Left Column: Medical Record Details -->
            <div class="col-lg-7">
                <div class="card card-premium h-100">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="fw-bold mb-3 text-dark">Record Details</h2>
                        <div class="alert alert-secondary border-0 text-dark mb-4 rounded-3">
                            Patient: <strong class="text-primary"><?php echo htmlspecialchars($record['patient_name']); ?></strong> | 
                            Visit: <strong><?php echo date('M d, Y', strtotime($record['visit_date'])); ?></strong>
                        </div>
                        
                        <?php if ($error && isset($_POST['action']) && $_POST['action'] === 'update_record'): ?>
                            <div class="alert alert-danger shadow-sm rounded-3"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <?php if ($success && isset($_POST['action']) && $_POST['action'] === 'update_record'): ?>
                            <div class="alert alert-success shadow-sm rounded-3"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_record">
                            <div class="mb-4">
                                <label class="form-label" for="diagnosis">Diagnosis <span class="text-danger">*</span></label>
                                <textarea id="diagnosis" name="diagnosis" class="form-control" rows="3" required><?php echo htmlspecialchars($record['diagnosis']); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label" for="notes">Clinical Notes</label>
                                <textarea id="notes" name="notes" class="form-control" rows="6"><?php echo htmlspecialchars($record['notes']); ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold w-100">Update Details</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Prescriptions -->
            <div class="col-lg-5">
                <!-- Add Prescription -->
                <div class="card card-premium mb-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-4 text-dark mb-3">Add Prescription</h3>
                        
                        <?php if ($error && isset($_POST['action']) && $_POST['action'] === 'add_prescription'): ?>
                            <div class="alert alert-danger shadow-sm rounded-3"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <?php if ($success && isset($_POST['action']) && $_POST['action'] === 'add_prescription'): ?>
                            <div class="alert alert-success shadow-sm rounded-3"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <input type="hidden" name="action" value="add_prescription">
                            <div class="mb-3">
                                <label class="form-label" for="medication">Medication Name <span class="text-danger">*</span></label>
                                <input type="text" id="medication" name="medication" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="dosage">Dosage <span class="text-danger">*</span></label>
                                <input type="text" id="dosage" name="dosage" class="form-control" placeholder="e.g. 500mg twice daily" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label" for="instructions">Special Instructions</label>
                                <textarea id="instructions" name="instructions" class="form-control" rows="2"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Add Prescription</button>
                        </form>
                    </div>
                </div>

                <!-- Current Prescriptions -->
                <div class="card card-premium">
                    <div class="card-body p-4">
                        <h3 class="fw-bold fs-4 text-dark mb-3">Current Prescriptions</h3>
                        <?php if (empty($prescriptions)): ?>
                            <p class="text-muted fst-italic">No prescriptions added yet.</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($prescriptions as $rx): ?>
                                    <div class="list-group-item border rounded mb-2 bg-light">
                                        <div class="d-flex w-100 justify-content-between">
                                            <h5 class="mb-1 text-primary fw-bold fs-6"><?php echo htmlspecialchars($rx['medication_name']); ?></h5>
                                            <span class="badge bg-secondary rounded-pill align-self-start py-2 px-3"><?php echo htmlspecialchars($rx['dosage']); ?></span>
                                        </div>
                                        <?php if (!empty($rx['instructions'])): ?>
                                            <p class="mb-0 mt-2 text-muted small"><i class="fw-medium">Instructions:</i> <?php echo htmlspecialchars($rx['instructions']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
