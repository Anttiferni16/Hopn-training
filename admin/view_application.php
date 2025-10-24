<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    exit('Access denied');
}

$application_id = $_GET['id'] ?? '';

if (!$application_id) {
    http_response_code(400);
    exit('Application ID required');
}

try {
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$application_id]);
    $application = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$application) {
        http_response_code(404);
        exit('Application not found');
    }
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database error');
}
?>

<div class="row">
    <div class="col-md-8">
        <!-- Personal Information -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Full Name</label>
                        <p class="mb-0"><?php echo htmlspecialchars($application['full_name']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email Address</label>
                        <p class="mb-0">
                            <a href="mailto:<?php echo htmlspecialchars($application['email']); ?>">
                                <?php echo htmlspecialchars($application['email']); ?>
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Phone Number</label>
                        <p class="mb-0">
                            <a href="tel:<?php echo htmlspecialchars($application['phone']); ?>">
                                <?php echo htmlspecialchars($application['phone']); ?>
                            </a>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Application Date</label>
                        <p class="mb-0"><?php echo date('F j, Y \a\t g:i A', strtotime($application['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Program Details -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Program Details</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Program Type</label>
                        <p class="mb-0">
                            <span class="badge bg-primary"><?php echo htmlspecialchars($application['program_type']); ?></span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Specialization</label>
                        <p class="mb-0"><?php echo htmlspecialchars($application['specialization']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Duration</label>
                        <p class="mb-0">
                            <span class="badge bg-info"><?php echo htmlspecialchars($application['duration']); ?></span>
                            <?php if ($application['duration'] === '3 months'): ?>
                                <small class="text-muted">(€499)</small>
                            <?php else: ?>
                                <small class="text-muted">(€699)</small>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">English Level</label>
                        <p class="mb-0"><?php echo htmlspecialchars($application['english_level']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CV Download -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-file-pdf me-2"></i>Curriculum Vitae</h6>
            </div>
            <div class="card-body">
                <?php if ($application['cv_filename']): ?>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-pdf fa-2x text-danger me-3"></i>
                        <div class="flex-grow-1">
                            <h6 class="mb-1"><?php echo htmlspecialchars($application['cv_filename']); ?></h6>
                            <small class="text-muted">Uploaded on <?php echo date('M j, Y', strtotime($application['created_at'])); ?></small>
                        </div>
                        <a href="../uploads/cv/<?php echo urlencode($application['cv_filename']); ?>" 
                           class="btn btn-primary btn-sm" target="_blank">
                            <i class="fas fa-download me-1"></i>Download CV
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">No CV file uploaded</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Status Information -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Current Status</label>
                    <?php
                    $status_badge = 'bg-warning';
                    if ($application['status'] === 'Paid') $status_badge = 'bg-success';
                    elseif ($application['status'] === 'Reviewed') $status_badge = 'bg-info';
                    elseif ($application['status'] === 'Incomplete') $status_badge = 'bg-danger';
                    ?>
                    <p class="mb-0">
                        <span class="badge <?php echo $status_badge; ?> fs-6">
                            <?php echo htmlspecialchars($application['status']); ?>
                        </span>
                    </p>
                </div>
                
                <?php if ($application['payment_date']): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Payment Date</label>
                        <p class="mb-0"><?php echo date('M j, Y', strtotime($application['payment_date'])); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Application ID</label>
                    <p class="mb-0">#<?php echo $application['id']; ?></p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" 
                            onclick="updateStatus(<?php echo $application['id']; ?>, 'Pending')">
                        <i class="fas fa-clock me-1"></i>Mark Pending
                    </button>
                    <button type="button" class="btn btn-outline-info btn-sm" 
                            onclick="updateStatus(<?php echo $application['id']; ?>, 'Reviewed')">
                        <i class="fas fa-eye me-1"></i>Mark Reviewed
                    </button>
                    <button type="button" class="btn btn-outline-success btn-sm" 
                            onclick="updateStatus(<?php echo $application['id']; ?>, 'Paid')">
                        <i class="fas fa-check me-1"></i>Mark Paid
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" 
                            onclick="updateStatus(<?php echo $application['id']; ?>, 'Incomplete')">
                        <i class="fas fa-exclamation-triangle me-1"></i>Mark Incomplete
                    </button>
                </div>
            </div>
        </div>

        <!-- Contact Actions -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-phone me-2"></i>Contact Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="mailto:<?php echo htmlspecialchars($application['email']); ?>" 
                       class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-envelope me-1"></i>Send Email
                    </a>
                    <a href="tel:<?php echo htmlspecialchars($application['phone']); ?>" 
                       class="btn btn-outline-success btn-sm">
                        <i class="fas fa-phone me-1"></i>Call Applicant
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm" 
                            onclick="deleteApplication(<?php echo $application['id']; ?>)">
                        <i class="fas fa-trash me-1"></i>Delete Application
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Application Timeline -->
<div class="card mt-3">
    <div class="card-header">
        <h6 class="mb-0"><i class="fas fa-history me-2"></i>Application Timeline</h6>
    </div>
    <div class="card-body">
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-marker bg-primary"></div>
                <div class="timeline-content">
                    <h6 class="mb-1">Application Submitted</h6>
                    <p class="text-muted mb-0"><?php echo date('F j, Y \a\t g:i A', strtotime($application['created_at'])); ?></p>
                </div>
            </div>
            
            <?php if ($application['status'] === 'Reviewed' || $application['status'] === 'Paid'): ?>
            <div class="timeline-item">
                <div class="timeline-marker bg-info"></div>
                <div class="timeline-content">
                    <h6 class="mb-1">Application Reviewed</h6>
                    <p class="text-muted mb-0">Application has been reviewed by admin team</p>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($application['status'] === 'Paid' && $application['payment_date']): ?>
            <div class="timeline-item">
                <div class="timeline-marker bg-success"></div>
                <div class="timeline-content">
                    <h6 class="mb-1">Payment Confirmed</h6>
                    <p class="text-muted mb-0"><?php echo date('F j, Y \a\t g:i A', strtotime($application['payment_date'])); ?></p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content {
    padding-left: 20px;
}
</style> 