<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Successful - InternConnect</title>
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

    <!-- Success Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow text-center">
                        <div class="card-body p-5">
                            <!-- Success Icon -->
                            <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                                <i class="fas fa-check-circle fa-3x text-success"></i>
                            </div>
                            
                            <h1 class="display-5 fw-bold text-success mb-4">Application Successful!</h1>
                            <p class="lead text-muted mb-4">
                                Congratulations! Your internship application has been submitted and payment has been confirmed.
                            </p>
                            
                            <!-- Next Steps -->
                            <div class="alert alert-info text-start">
                                <h6 class="mb-3"><i class="fas fa-info-circle me-2"></i>What Happens Next?</h6>
                                <ol class="mb-0">
                                    <li>Our team will review your application within 2-3 business days</li>
                                    <li>You'll receive an email with your application status and next steps</li>
                                    <li>If approved, you'll get access to our internship portal</li>
                                    <li>Your program coordinator will contact you to discuss your goals</li>
                                </ol>
                            </div>
                            
                            <!-- Contact Information -->
                            <div class="row g-4 mt-4">
                                <div class="col-md-6">
                                    <div class="card border h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                                            <h6>Email Support</h6>
                                            <p class="small text-muted">Get quick answers to your questions</p>
                                            <a href="mailto:support@hopntraining.com" class="btn btn-outline-primary btn-sm">
                                                Contact Support
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border h-100">
                                        <div class="card-body text-center">
                                            <i class="fas fa-phone fa-2x text-success mb-3"></i>
                                            <h6>Phone Support</h6>
                                            <p class="small text-muted">Speak directly with our team</p>
                                            <a href="tel:+15551234567" class="btn btn-outline-success btn-sm">
                                                Call Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="mt-5">
                                <a href="index.php" class="btn btn-primary btn-lg me-3">
                                    <i class="fas fa-home me-2"></i>Return Home
                                </a>
                                <a href="apply.php" class="btn btn-outline-secondary btn-lg">
                                    <i class="fas fa-plus me-2"></i>Apply Again
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <small>&copy; 2024 HOPn Training. All rights reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 