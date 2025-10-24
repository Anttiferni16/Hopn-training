<?php
session_start();
require_once 'config/database.php';

// Check if user has an application
if (!isset($_SESSION['application_id']) || !isset($_SESSION['duration'])) {
    header('Location: apply.php');
    exit;
}

$application_id = $_SESSION['application_id'];
$duration = $_SESSION['duration'];

// Get application details
try {
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
    $stmt->execute([$application_id]);
    $application = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$application) {
        header('Location: apply.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: apply.php');
    exit;
}

// Calculate price based on duration
$price = ($duration === '6 months') ? 699 : 499;
$currency = 'EUR';

// Handle payment success callback
if (isset($_GET['success']) && $_GET['success'] === 'true') {
    try {
        // Update application status to Paid
        $stmt = $pdo->prepare("UPDATE applications SET status = 'Paid', payment_date = NOW() WHERE id = ?");
        $stmt->execute([$application_id]);
        
        // Send confirmation email (optional)
        $to = $application['email'];
        $subject = "Payment Confirmed - HOPn Training Internship";
        $message = "Dear " . $application['full_name'] . ",\n\n";
        $message .= "Thank you for your payment of €" . $price . " for the " . $duration . " internship program.\n";
        $message .= "Your application has been confirmed and is now being processed.\n\n";
        $message .= "We will contact you within 2-3 business days with further instructions.\n\n";
        $message .= "Best regards,\nHOPn Training Team";
        
        mail($to, $subject, $message);
        
        // Clear session and redirect to success page
        unset($_SESSION['application_id']);
        unset($_SESSION['duration']);
        header('Location: success.php');
        exit;
        
    } catch (PDOException $e) {
        $error_message = "An error occurred while processing your payment.";
    }
}

// Handle payment cancellation
if (isset($_GET['canceled']) && $_GET['canceled'] === 'true') {
    $error_message = "Payment was cancelled. You can try again or contact support.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - InternConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>InternConnect
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="apply.php">Apply</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Payment Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow">
                        <div class="card-header bg-success text-white text-center py-4">
                            <h2 class="mb-0">
                                <i class="fas fa-credit-card me-2"></i>Complete Your Payment
                            </h2>
                            <p class="mb-0 mt-2">Secure payment for your internship application</p>
                        </div>
                        <div class="card-body p-5">
                            <?php if (isset($error_message)): ?>
                                <div class="alert alert-danger">
                                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                                </div>
                            <?php endif; ?>

                            <!-- Application Summary -->
                            <div class="alert alert-info">
                                <h6 class="mb-3"><i class="fas fa-info-circle me-2"></i>Application Summary</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Name:</strong> <?php echo htmlspecialchars($application['full_name']); ?><br>
                                        <strong>Program:</strong> <?php echo htmlspecialchars($application['program_type']); ?><br>
                                        <strong>Specialization:</strong> <?php echo htmlspecialchars($application['specialization']); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Duration:</strong> <?php echo htmlspecialchars($application['duration']); ?><br>
                                        <strong>English Level:</strong> <?php echo htmlspecialchars($application['english_level']); ?><br>
                                        <strong>Application ID:</strong> #<?php echo $application_id; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Details -->
                            <div class="text-center mb-4">
                                <h4 class="mb-3">Payment Amount</h4>
                                <div class="display-4 fw-bold text-success mb-2">€<?php echo $price; ?></div>
                                <p class="text-muted"><?php echo htmlspecialchars($application['duration']); ?> Internship Program</p>
                            </div>

                            <!-- PayPal Payment Button -->
                            <div class="text-center">
                                <div id="paypal-button-container" class="mb-4"></div>
                                <p class="text-muted small">
                                    <i class="fas fa-lock me-1"></i>Your payment is secured by PayPal
                                </p>
                            </div>

                            <!-- Alternative Payment Methods -->
                            <div class="mt-4">
                                <h6 class="mb-3">Other Payment Options</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="card border">
                                            <div class="card-body text-center">
                                                <i class="fas fa-university fa-2x text-primary mb-2"></i>
                                                <h6>Bank Transfer</h6>
                                                <p class="small text-muted">Contact us for bank details</p>
                                                <button class="btn btn-outline-primary btn-sm" onclick="showBankDetails()">
                                                    Get Details
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border">
                                            <div class="card-body text-center">
                                                <i class="fas fa-phone fa-2x text-success mb-2"></i>
                                                <h6>Phone Payment</h6>
                                                <p class="small text-muted">Call us to pay over phone</p>
                                                <a href="tel:+15551234567" class="btn btn-outline-success btn-sm">
                                                    Call Now
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Support -->
                            <div class="mt-4 text-center">
                                <p class="text-muted">Need help with payment?</p>
                                <a href="mailto:support@hopntraining.com" class="btn btn-outline-secondary">
                                    <i class="fas fa-envelope me-2"></i>Contact Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bank Details Modal -->
    <div class="modal fade" id="bankDetailsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bank Transfer Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <strong>Bank Name:</strong><br>
                            <span class="text-muted">Example Bank</span>
                        </div>
                        <div class="col-6">
                            <strong>Account Number:</strong><br>
                            <span class="text-muted">1234567890</span>
                        </div>
                        <div class="col-6">
                            <strong>IBAN:</strong><br>
                            <span class="text-muted">DE89 3704 0044 0532 0130 00</span>
                        </div>
                        <div class="col-6">
                            <strong>BIC/SWIFT:</strong><br>
                            <span class="text-muted">COBADEFFXXX</span>
                        </div>
                        <div class="col-12">
                            <strong>Reference:</strong><br>
                            <span class="text-muted">InternConnect #<?php echo $application_id; ?></span>
                        </div>
                        <div class="col-12">
                            <strong>Amount:</strong><br>
                            <span class="text-muted">€<?php echo $price; ?></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <small>&copy; 2024 HOPn Training. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://www.paypal.com/sdk/js?client-id=YOUR_PAYPAL_CLIENT_ID&currency=<?php echo $currency; ?>"></script>
    <script>
        function showBankDetails() {
            new bootstrap.Modal(document.getElementById('bankDetailsModal')).show();
        }

        // PayPal Integration
        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: '<?php echo $price; ?>',
                            currency_code: '<?php echo $currency; ?>'
                        },
                        description: '<?php echo htmlspecialchars($application['duration']); ?> Internship Program - <?php echo htmlspecialchars($application['full_name']); ?>',
                        custom_id: '<?php echo $application_id; ?>'
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    // Redirect to success page
                    window.location.href = 'payment.php?success=true&orderID=' + data.orderID;
                });
            },
            onCancel: function(data) {
                window.location.href = 'payment.php?canceled=true';
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html> 