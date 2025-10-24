<?php
session_start();
require_once 'config/database.php';

$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $program_type = $_POST['program_type'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $english_level = $_POST['english_level'] ?? '';
    $consent = isset($_POST['consent']);

    // Validation
    if (empty($full_name)) {
        $errors['full_name'] = 'Full name is required';
    }
    
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }
    
    if (empty($phone)) {
        $errors['phone'] = 'Phone number is required';
    }
    
    if (empty($program_type)) {
        $errors['program_type'] = 'Please select a program type';
    }
    
    if (empty($specialization)) {
        $errors['specialization'] = 'Please select a specialization';
    }
    
    if (empty($duration)) {
        $errors['duration'] = 'Please select a duration';
    }
    
    if (empty($english_level)) {
        $errors['english_level'] = 'Please select your English level';
    }
    
    if (!$consent) {
        $errors['consent'] = 'You must agree to data processing';
    }

    // Handle file upload
    $cv_file = null;
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['application/pdf'];
        $file_type = $_FILES['cv']['type'];
        
        if (!in_array($file_type, $allowed_types)) {
            $errors['cv'] = 'Only PDF files are allowed';
        } else {
            $file_size = $_FILES['cv']['size'];
            if ($file_size > 5 * 1024 * 1024) { // 5MB limit
                $errors['cv'] = 'File size must be less than 5MB';
            } else {
                $cv_file = $_FILES['cv'];
            }
        }
    } else {
        $errors['cv'] = 'CV file is required';
    }

    // If no errors, save to database and redirect to payment
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO applications (full_name, email, phone, program_type, specialization, duration, english_level, cv_filename, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())
            ");
            
            $cv_filename = time() . '_' . $cv_file['name'];
            $stmt->execute([$full_name, $email, $phone, $program_type, $specialization, $duration, $english_level, $cv_filename]);
            
            // Move uploaded file
            $upload_dir = 'uploads/cv/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            move_uploaded_file($cv_file['tmp_name'], $upload_dir . $cv_filename);
            
            // Store application ID in session for payment
            $_SESSION['application_id'] = $pdo->lastInsertId();
            $_SESSION['duration'] = $duration;
            
            // Redirect to payment page
            header('Location: payment.php');
            exit;
            
        } catch (PDOException $e) {
            $errors['database'] = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Internship - HOPn Training</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="index.php" class="brand-link">HOPn Training</a>
            </div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link">Home</a>
                <a href="index.php#services" class="nav-link">Services</a>
                <a href="index.php#programs" class="nav-link">Programs</a>
                <a href="index.php#footer" class="nav-link">About</a>
                <a href="index.php#contact" class="nav-link">Contact</a>
                <a href="apply.php" class="nav-link cta-button active">Apply Now</a>
            </div>
            <div class="nav-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="apply-hero">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">APPLICATION FORM</div>
                <h1 class="hero-title">
                    <span class="title-line">Join Our Team</span>
                    <span class="title-line">Start Your Journey</span>
                </h1>
                <p class="hero-subtitle "style="color: white; font-size: 1rem;">
                    Take the first step towards your professional future with HOPn Training's comprehensive internship program.
                </p>
            </div>
            <div class="hero-visual">
                <div class="floating-elements">
                    <div class="element" data-speed="0.3">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="element" data-speed="-0.2">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="element" data-speed="0.4">
                        <i class="fas fa-rocket"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Application Form Section -->
    <section class="application-section">
        <div class="section-container">
            <div class="form-container">
                <div class="form-header">
                    <h2>Complete Your Application</h2>
                    <p>Fill out the form below to apply for our internship program</p>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="error-container">
                        <div class="error-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="error-content">
                            <h4>Please correct the following errors:</h4>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" id="applicationForm" class="application-form">
                    <div class="form-section">
                        <h3 class="section-title">Personal Information</h3>
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="full_name">Full Name *</label>
                                <input type="text" id="full_name" name="full_name" 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" 
                                       class="<?php echo isset($errors['full_name']) ? 'error' : ''; ?>" required>
                                <?php if (isset($errors['full_name'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['full_name']); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       class="<?php echo isset($errors['email']) ? 'error' : ''; ?>" required>
                                <?php if (isset($errors['email'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['email']); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                                       class="<?php echo isset($errors['phone']) ? 'error' : ''; ?>" required>
                                <?php if (isset($errors['phone'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['phone']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title">Program Details</h3>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="program_type">Program Type *</label>
                                <select id="program_type" name="program_type" 
                                        class="<?php echo isset($errors['program_type']) ? 'error' : ''; ?>" required>
                                    <option value="">Select Program Type</option>
                                    <option value="Tech" <?php echo ($_POST['program_type'] ?? '') === 'Tech' ? 'selected' : ''; ?>>Tech</option>
                                    <option value="Non-Tech" <?php echo ($_POST['program_type'] ?? '') === 'Non-Tech' ? 'selected' : ''; ?>>Non-Tech</option>
                                </select>
                                <?php if (isset($errors['program_type'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['program_type']); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="specialization">Specialization *</label>
                                <select id="specialization" name="specialization" 
                                        class="<?php echo isset($errors['specialization']) ? 'error' : ''; ?>" required>
                                    <option value="">Select Specialization</option>
                                    <option value="Web Development" <?php echo ($_POST['specialization'] ?? '') === 'Web Development' ? 'selected' : ''; ?>>Web Development</option>
                                    <option value="Mobile App Development" <?php echo ($_POST['specialization'] ?? '') === 'Mobile App Development' ? 'selected' : ''; ?>>Mobile App Development</option>
                                    <option value="Data Analysis" <?php echo ($_POST['specialization'] ?? '') === 'Data Analysis' ? 'selected' : ''; ?>>Data Analysis</option>
                                    <option value="AI & Machine Learning" <?php echo ($_POST['specialization'] ?? '') === 'AI & Machine Learning' ? 'selected' : ''; ?>>AI & Machine Learning</option>
                                    <option value="Business Development" <?php echo ($_POST['specialization'] ?? '') === 'Business Development' ? 'selected' : ''; ?>>Business Development</option>
                                    <option value="Digital Marketing" <?php echo ($_POST['specialization'] ?? '') === 'Digital Marketing' ? 'selected' : ''; ?>>Digital Marketing</option>
                                    <option value="Financial Analysis" <?php echo ($_POST['specialization'] ?? '') === 'Financial Analysis' ? 'selected' : ''; ?>>Financial Analysis</option>
                                    <option value="Project Management" <?php echo ($_POST['specialization'] ?? '') === 'Project Management' ? 'selected' : ''; ?>>Project Management</option>
                                </select>
                                <?php if (isset($errors['specialization'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['specialization']); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="duration">Duration *</label>
                                <select id="duration" name="duration" 
                                        class="<?php echo isset($errors['duration']) ? 'error' : ''; ?>" required>
                                    <option value="">Select Duration</option>
                                    <option value="3 months" <?php echo ($_POST['duration'] ?? '') === '3 months' ? 'selected' : ''; ?>>3 Months - €499</option>
                                    <option value="6 months" <?php echo ($_POST['duration'] ?? '') === '6 months' ? 'selected' : ''; ?>>6 Months - €699</option>
                                </select>
                                <?php if (isset($errors['duration'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['duration']); ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="form-group">
                                <label for="english_level">English Level *</label>
                                <select id="english_level" name="english_level" 
                                        class="<?php echo isset($errors['english_level']) ? 'error' : ''; ?>" required>
                                    <option value="">Select English Level</option>
                                    <option value="Beginner" <?php echo ($_POST['english_level'] ?? '') === 'Beginner' ? 'selected' : ''; ?>>Beginner</option>
                                    <option value="Elementary" <?php echo ($_POST['english_level'] ?? '') === 'Elementary' ? 'selected' : ''; ?>>Elementary</option>
                                    <option value="Intermediate" <?php echo ($_POST['english_level'] ?? '') === 'Intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                                    <option value="Upper Intermediate" <?php echo ($_POST['english_level'] ?? '') === 'Upper Intermediate' ? 'selected' : ''; ?>>Upper Intermediate</option>
                                    <option value="Advanced" <?php echo ($_POST['english_level'] ?? '') === 'Advanced' ? 'selected' : ''; ?>>Advanced</option>
                                    <option value="Proficient" <?php echo ($_POST['english_level'] ?? '') === 'Proficient' ? 'selected' : ''; ?>>Proficient</option>
                                </select>
                                <?php if (isset($errors['english_level'])): ?>
                                    <span class="error-message"><?php echo htmlspecialchars($errors['english_level']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title">Document Upload</h3>
                        <div class="form-group full-width">
                            <label for="cv">Upload CV (PDF only) *</label>
                            <div class="file-upload-container">
                                <input type="file" id="cv" name="cv" accept=".pdf" 
                                       class="file-input <?php echo isset($errors['cv']) ? 'error' : ''; ?>" required>
                                <div class="file-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Choose a PDF file or drag it here</span>
                                    <small>Maximum file size: 5MB</small>
                                </div>
                            </div>
                            <?php if (isset($errors['cv'])): ?>
                                <span class="error-message"><?php echo htmlspecialchars($errors['cv']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3 class="section-title">Terms & Conditions</h3>
                        <div class="form-group full-width">
                            <div class="checkbox-container">
                                <input type="checkbox" id="consent" name="consent" 
                                       class="<?php echo isset($errors['consent']) ? 'error' : ''; ?>" required>
                                <label for="consent">
                                    I agree to the processing of my personal data for the purpose of this internship application. *
                                </label>
                            </div>
                            <?php if (isset($errors['consent'])): ?>
                                <span class="error-message"><?php echo htmlspecialchars($errors['consent']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="submit-button">
                            <span>Submit Application</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="footer" class="footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>About HOPn</h3>
                    <p>At HOPn Training, we believe in nurturing the next generation of professionals through hands-on experience and mentorship. Our internship program offers students and recent graduates the chance to work on real projects, collaborate with industry experts, and develop essential skills for their careers.</p>
                </div>
                <div class="footer-links">
                    <div class="footer-section">
                        <h4>Quick Links</h4>
                        <a href="index.php">Home</a>
                        <a href="index.php#services">Services</a>
                        <a href="index.php#programs">Programs</a>
                        <a href="apply.php">Apply</a>
                    </div>
                    <div class="footer-section">
                        <h4>Contact</h4>
                        <p>123 Business Ave, City</p>
                        <p>+1 (555) 123-4567</p>
                        <p>info@hopntraining.com</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="social-links">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
                <div class="footer-legal">
                    <span>&copy; 2024 HOPn Training. All rights reserved.</span>
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html> 