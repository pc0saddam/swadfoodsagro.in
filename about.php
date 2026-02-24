<?php
require_once 'config.php';
$pageTitle = 'About Us';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4" data-aos="fade-down">About SWAD FOODS</h1>
                <nav aria-label="breadcrumb" data-aos="fade-up">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4" data-aos="slide-right">
                <h2 class="section-title text-start">Our Story</h2>
                <p class="lead">SWAD FOODS AGRO PRODUCTS started with a simple mission: to provide pure, natural, and high-quality food powders to households and businesses across India.</p>
                <p>Located in the industrial hub of Pune, Maharashtra, we have state-of-the-art processing facilities that ensure our products retain their natural nutrients and flavors. Our team of experts carefully selects raw materials and processes them using modern technology while maintaining traditional quality standards.</p>
                <p>We believe in transparency, quality, and customer satisfaction. Whether you're a home cook looking for pure spices or a business requiring bulk supplies, SWAD FOODS is your trusted partner.</p>
                
                <div class="row mt-4">
                    <div class="col-6">
                        <h3 class="text-accent counter">500+</h3>
                        <p>Happy Clients</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-accent counter">50+</h3>
                        <p>Products</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-accent counter">10+</h3>
                        <p>Years Experience</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-accent counter">100%</h3>
                        <p>Quality Guarantee</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="slide-left">
                <img src="img/log.png" alt="Our Facility" class="img-fluid rounded-4 shadow mb-4">
                <div class="row">
                    <div class="col-6">
                        <img src="img/swad.jpg" alt="Processing" class="img-fluid rounded-4 shadow">
                    </div>
                    <div class="col-6">
                        <img src="img/swad.jpg" alt="Packaging" class="img-fluid rounded-4 shadow">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Vision Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4" data-aos="fade-right">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-bullseye text-accent fa-4x mb-4"></i>
                        <h3>Our Mission</h3>
                        <p class="lead">To provide pure, natural, and affordable food powders that enhance the taste and nutrition of every meal while supporting local farmers and sustainable practices.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4" data-aos="fade-left">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-eye text-accent fa-4x mb-4"></i>
                        <h3>Our Vision</h3>
                        <p class="lead">To become India's most trusted brand for food powders, recognized for quality, purity, and customer satisfaction across the nation and beyond.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Our Core Values</h2>
        <div class="row g-4">
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="text-center">
                    <i class="fas fa-heart text-red fa-3x mb-3"></i>
                    <h4>Quality First</h4>
                    <p>We never compromise on quality. Every product is tested for purity and freshness.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="text-center">
                    <i class="fas fa-handshake text-red fa-3x mb-3"></i>
                    <h4>Customer Focus</h4>
                    <p>Our customers are our priority. We listen, understand, and deliver what they need.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                <div class="text-center">
                    <i class="fas fa-seedling text-red fa-3x mb-3"></i>
                    <h4>Sustainability</h4>
                    <p>We support sustainable farming and eco-friendly packaging practices.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>