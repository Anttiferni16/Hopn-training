<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $application_id = $_POST['application_id'] ?? '';
    $new_status = $_POST['new_status'] ?? '';
    
    if ($application_id && $new_status) {
        try {
            $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $application_id]);
            $success_message = "Application status updated successfully!";
        } catch (PDOException $e) {
            $error_message = "Error updating application status.";
        }
    }
}

// Handle application deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $application_id = $_POST['application_id'] ?? '';
    
    if ($application_id) {
        try {
            // Get CV filename to delete file
            $stmt = $pdo->prepare("SELECT cv_filename FROM applications WHERE id = ?");
            $stmt->execute([$application_id]);
            $application = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($application && $application['cv_filename']) {
                $cv_path = '../uploads/cv/' . $application['cv_filename'];
                if (file_exists($cv_path)) {
                    unlink($cv_path);
                }
            }
            
            // Delete application from database
            $stmt = $pdo->prepare("DELETE FROM applications WHERE id = ?");
            $stmt->execute([$application_id]);
            $success_message = "Application deleted successfully!";
        } catch (PDOException $e) {
            $error_message = "Error deleting application.";
        }
    }
}

// Get search and filter parameters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status'] ?? '';
$program_filter = $_GET['program'] ?? '';

// Build query with filters
$where_conditions = [];
$params = [];

if ($search) {
    $where_conditions[] = "(full_name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($status_filter) {
    $where_conditions[] = "status = ?";
    $params[] = $status_filter;
}

if ($program_filter) {
    $where_conditions[] = "program_type = ?";
    $params[] = $program_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get applications with pagination
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 20;
$offset = ($page - 1) * $per_page;

try {
    // Count total applications
    $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM applications $where_clause");
    $count_stmt->execute($params);
    $total_applications = $count_stmt->fetchColumn();
    $total_pages = ceil($total_applications / $per_page);
    
    // Get applications
    $stmt = $pdo->prepare("
        SELECT * FROM applications 
        $where_clause 
        ORDER BY created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $params[] = $per_page;
    $params[] = $offset;
    $stmt->execute($params);
    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get status counts for dashboard
    $status_counts = $pdo->query("
        SELECT status, COUNT(*) as count 
        FROM applications 
        GROUP BY status
    ")->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error_message = "Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - InternConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-graduation-cap me-2"></i>InternConnect Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </span>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Dashboard Stats -->
        <div class="row g-4 mb-4">
            <?php foreach ($status_counts as $status_count): ?>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <?php
                                    $icon_class = 'fas fa-clock text-warning';
                                    $bg_class = 'bg-warning bg-opacity-10';
                                    if ($status_count['status'] === 'Paid') {
                                        $icon_class = 'fas fa-check-circle text-success';
                                        $bg_class = 'bg-success bg-opacity-10';
                                    } elseif ($status_count['status'] === 'Reviewed') {
                                        $icon_class = 'fas fa-eye text-info';
                                        $bg_class = 'bg-info bg-opacity-10';
                                    } elseif ($status_count['status'] === 'Incomplete') {
                                        $icon_class = 'fas fa-exclamation-triangle text-danger';
                                        $bg_class = 'bg-danger bg-opacity-10';
                                    }
                                    ?>
                                    <div class="<?php echo $bg_class; ?> rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="<?php echo $icon_class; ?> fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="mb-0"><?php echo $status_count['count']; ?></h4>
                                    <p class="text-muted mb-0"><?php echo htmlspecialchars($status_count['status']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Search and Filters -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               value="<?php echo htmlspecialchars($search); ?>" 
                               placeholder="Search by name, email, or phone">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="Pending" <?php echo $status_filter === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Reviewed" <?php echo $status_filter === 'Reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                            <option value="Paid" <?php echo $status_filter === 'Paid' ? 'selected' : ''; ?>>Paid</option>
                            <option value="Incomplete" <?php echo $status_filter === 'Incomplete' ? 'selected' : ''; ?>>Incomplete</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="program" class="form-label">Program Type</label>
                        <select class="form-select" id="program" name="program">
                            <option value="">All Programs</option>
                            <option value="Tech" <?php echo $program_filter === 'Tech' ? 'selected' : ''; ?>>Tech</option>
                            <option value="Non-Tech" <?php echo $program_filter === 'Non-Tech' ? 'selected' : ''; ?>>Non-Tech</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Applications (<?php echo $total_applications; ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Program</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($app['full_name']); ?></strong>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($app['phone']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['email']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($app['program_type']); ?></span>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($app['specialization']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['duration']); ?></td>
                                    <td>
                                        <?php
                                        $status_badge = 'bg-warning';
                                        if ($app['status'] === 'Paid') $status_badge = 'bg-success';
                                        elseif ($app['status'] === 'Reviewed') $status_badge = 'bg-info';
                                        elseif ($app['status'] === 'Incomplete') $status_badge = 'bg-danger';
                                        ?>
                                        <span class="badge <?php echo $status_badge; ?>"><?php echo htmlspecialchars($app['status']); ?></span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="viewApplication(<?php echo $app['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" 
                                                    data-bs-toggle="dropdown">
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $app['id']; ?>, 'Pending')">
                                                    <i class="fas fa-clock me-2"></i>Mark Pending
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $app['id']; ?>, 'Reviewed')">
                                                    <i class="fas fa-eye me-2"></i>Mark Reviewed
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $app['id']; ?>, 'Paid')">
                                                    <i class="fas fa-check me-2"></i>Mark Paid
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $app['id']; ?>, 'Incomplete')">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>Mark Incomplete
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteApplication(<?php echo $app['id']; ?>)">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($status_filter); ?>&program=<?php echo urlencode($program_filter); ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <!-- Application View Modal -->
    <div class="modal fade" id="applicationModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Application Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="applicationModalBody">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Application Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="statusForm" method="POST">
                        <input type="hidden" id="statusApplicationId" name="application_id">
                        <div class="mb-3">
                            <label for="newStatus" class="form-label">New Status</label>
                            <select class="form-select" id="newStatus" name="new_status" required>
                                <option value="Pending">Pending</option>
                                <option value="Reviewed">Reviewed</option>
                                <option value="Paid">Paid</option>
                                <option value="Incomplete">Incomplete</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewApplication(id) {
            fetch(`view_application.php?id=${id}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('applicationModalBody').innerHTML = html;
                    new bootstrap.Modal(document.getElementById('applicationModal')).show();
                });
        }

        function updateStatus(id, status) {
            document.getElementById('statusApplicationId').value = id;
            document.getElementById('newStatus').value = status;
            new bootstrap.Modal(document.getElementById('statusModal')).show();
        }

        function deleteApplication(id) {
            if (confirm('Are you sure you want to delete this application? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="delete" value="1">
                    <input type="hidden" name="application_id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html> 