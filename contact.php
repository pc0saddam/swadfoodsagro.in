<?php
require_once 'config.php';
$pageTitle = 'Contact Us';
include 'includes/header.php';
include 'includes/navbar.php';

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_enquiry'])) {
    // Sanitize inputs
    $name = escape($_POST['name']);
    $phone = escape($_POST['phone']);
    $email = escape($_POST['email']);
    $msg = escape($_POST['message']);
    
    // Validate inputs
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($phone)) $errors[] = 'Phone is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($msg)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        // Insert into database
        $query = "INSERT INTO enquiries (name, phone, email, message) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $msg);
        
        if (mysqli_stmt_execute($stmt)) {
            // For AJAX requests
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                echo json_encode(['status' => 'success', 'message' => 'Thank you! We will contact you soon.']);
                exit();
            } else {
                $_SESSION['success_msg'] = 'Thank you! We will contact you soon.';
                header('Location: ' . BASE_URL . '/contact?success=1');
                exit();
            }
        } else {
            $message = displayMessage('Something went wrong. Please try again.', 'danger');
        }
    } else {
        $message = displayMessage(implode('<br>', $errors), 'danger');
    }
}

// Check for success message
if (isset($_GET['success'])) {
    $message = displayMessage('Thank you! We will contact you soon.');
}

// For AJAX response
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    if (isset($errors) && !empty($errors)) {
        echo json_encode(['status' => 'error', 'message' => implode('<br>', $errors)]);
        exit();
    }
}
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4" data-aos="fade-down">Contact Us</h1>
                <nav aria-label="breadcrumb" data-aos="fade-up">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Contact</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4" data-aos="fade-right">
                <div class="contact-info">
                    <h3 class="mb-4">Get In Touch</h3>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-map-marker-alt me-2"></i>Our Address</h5>
                        <p>172/2/1, Dhamalwadi, Bhekrai Nagar,<br> Phursungi, Pune, Maharashtra 412308</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-phone me-2"></i>Phone Number</h5>
                        <p><a href="tel:+918482829589" class="text-white">+91 8482829589</a></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-envelope me-2"></i>Email Address</h5>
                        <p><a href="mailto:sales@swadfoodsagro.in" class="text-white">sales@swadfoodsagro.in</a></p>
                    </div>
                    
                    <div class="mb-4">
                        <h5><i class="fas fa-clock me-2"></i>Business Hours</h5>
                        <p>Monday - Saturday: 9:00 AM - 7:00 PM<br>Sunday: Closed</p>
                    </div>
                    
                    <hr class="bg-white">
                    
                    <h5 class="mt-4">Follow Us</h5>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-linkedin-in fa-lg"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-8" data-aos="fade-left">
                <div class="contact-form">
                    <h3 class="mb-4">Send Us a Message</h3>
                    
                    <?php echo $message; ?>
                    
                    <form id="contactForm" method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="message" class="form-label">Your Message *</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="submit_enquiry" id="submitBtn" class="btn btn-primary btn-lg">
                                    Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="responseMessage" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map -->
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="section-title text-center" data-aos="fade-up">Our Location</h3>
        <div class="row">
            <div class="col-12" data-aos="zoom-in">
                <div class="ratio ratio-21x9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3784.025988032516!2d73.9506481!3d18.482482!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2e9f7c4a4bce3%3A0x521aa3a0c7ddddcb!2sSWAD%20FOODS%20AGRO%20PRODUCTS!5e0!3m2!1sen!2sin!4v1771434690538!5m2!1sen!2sin" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>