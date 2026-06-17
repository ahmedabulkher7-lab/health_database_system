<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../src/Models/Patient.php';
require_once __DIR__ . '/../../src/Models/Prescription.php';

AuthMiddleware::checkRole('patient');

$patient = new Patient();
$patientId = $_SESSION['user_id'];

// Get Medical Records (Timeline format)
$records = $patient->getMyRecords($patientId);

$prescriptionObj = new Prescription();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - MedCore</title>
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
                <span class="fs-4 fw-bold text-primary">MedCore Patient Portal</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPatient" aria-controls="navbarPatient" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPatient">
                <div class="navbar-nav ms-auto align-items-center">
                    <span class="nav-item nav-link fw-medium me-3 text-dark">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                    <a href="profile.php" class="btn btn-outline-secondary btn-sm fw-medium rounded-pill px-3 me-2">Update Profile</a>
                    <a href="/health_database_system/public/logout.php" class="btn btn-outline-danger btn-sm fw-semibold rounded-pill px-3">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-5 text-center">
            <h2 class="fw-bold mb-2 text-dark">My Medical History</h2>
            <p class="text-muted fs-5">A timeline of your visits, diagnoses, and prescriptions.</p>
        </div>

        <?php if (empty($records)): ?>
            <div class="card card-premium text-center p-5 mx-auto" style="max-width: 600px;">
                <div class="card-body">
                    <h4 class="text-muted fw-normal">No medical records found in your history.</h4>
                    <p class="text-muted mt-2">When a doctor creates a record for you, it will appear here.</p>
                </div>
            </div>
        <?php else: ?>
            <!-- Medical History Tracking Timeline -->
            <div class="timeline px-3 px-md-0">
                <?php foreach ($records as $record): ?>
                    <div class="timeline-item">
                        <div class="timeline-content card card-premium border-0 mb-4 p-4 p-md-5">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 border-bottom pb-3">
                                <div>
                                    <h3 class="fw-bold fs-4 text-dark mb-1">Visit with Dr. <?php echo htmlspecialchars($record['doctor_name']); ?></h3>
                                    <span class="badge bg-primary rounded-pill px-3 py-2 fw-medium fs-6"><?php echo date('F j, Y', strtotime($record['visit_date'])); ?></span>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h5 class="fw-bold text-dark mb-2">Diagnosis:</h5>
                                <p class="text-muted fs-5 lh-base"><?php echo nl2br(htmlspecialchars($record['diagnosis'])); ?></p>
                            </div>
                            
                            <?php if (!empty($record['notes'])): ?>
                                <div class="mb-4 p-3 bg-light rounded-3 border">
                                    <h5 class="fw-bold text-dark mb-2 fs-6">Clinical Notes:</h5>
                                    <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($record['notes'])); ?></p>
                                </div>
                            <?php endif; ?>

                            <?php 
                            // Fetch Prescriptions for this specific record
                            $prescriptions = $patient->getMyPrescriptions($patientId, $record['id']);
                            if ($prescriptions && count($prescriptions) > 0): 
                            ?>
                                <div class="bg-primary bg-opacity-10 p-4 rounded-4 border border-primary border-opacity-25 mt-4">
                                    <h5 class="fw-bold text-primary mb-3"><span class="fs-4 me-2">â„ž</span> Prescriptions</h5>
                                    <div class="list-group list-group-flush border-0">
                                        <?php foreach ($prescriptions as $rx): ?>
                                            <div class="list-group-item bg-transparent border-primary border-opacity-25 py-3 px-0">
                                                <div class="d-flex w-100 justify-content-between align-items-center">
                                                    <h6 class="mb-1 fw-bold fs-5 text-dark"><?php echo htmlspecialchars($rx['medication_name']); ?></h6>
                                                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?php echo htmlspecialchars($rx['dosage']); ?></span>
                                                </div>
                                                <small class="text-muted fst-italic"><?php echo htmlspecialchars($rx['instructions']); ?></small>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
