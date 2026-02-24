<?php
require_once 'config.php';
$pageTitle = 'Product Details';
include 'includes/header.php';
include 'includes/navbar.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
$query = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    // Redirect if product not found
    header('Location: ' . BASE_URL . '/products');
    exit();
}
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4" data-aos="fade-down"><?php echo htmlspecialchars($product['name']); ?></h1>
                <nav aria-label="breadcrumb" data-aos="fade-up">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/products">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Product Details -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                     class="img-fluid rounded-4 shadow" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <h2 class="mb-4"><?php echo htmlspecialchars($product['name']); ?></h2>
                <p class="lead"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                
                <hr class="my-4">
                
                <h4 class="mb-3">Product Features:</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check-circle text-accent me-2"></i> 100% Natural</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-accent me-2"></i> No Preservatives</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-accent me-2"></i> Premium Quality</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-accent me-2"></i> Hygienically Processed</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-accent me-2"></i> Available in Bulk</li>
                </ul>
                
                <hr class="my-4">
                
                <h4 class="mb-3">Interested in this product?</h4>
                <div class="d-grid gap-2 d-md-block">
                    <a href="https://wa.me/918482829589?text=Hello%2C%20I%27m%20interested%20in%20<?php echo urlencode($product['name']); ?>%20from%20SWAD%20FOODS." 
                       class="btn btn-success btn-lg me-md-2 mb-2" 
                       target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Enquire on WhatsApp
                    </a>
                    <a href="<?php echo BASE_URL; ?>/contact" class="btn btn-primary btn-lg mb-2">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="py-5 bg-light">
    <div class="container">
        <h3 class="section-title text-center" data-aos="fade-up">Related Products</h3>
        <div class="row">
            <?php
            // Fetch related products (excluding current product)
            $related_query = "SELECT * FROM products WHERE id != ? ORDER BY RAND() LIMIT 3";
            $related_stmt = mysqli_prepare($conn, $related_query);
            mysqli_stmt_bind_param($related_stmt, "i", $product_id);
            mysqli_stmt_execute($related_stmt);
            $related_result = mysqli_stmt_get_result($related_stmt);
            
            if (mysqli_num_rows($related_result) > 0):
                while($related = mysqli_fetch_assoc($related_result)):
            ?>
            <div class="col-md-4 mb-4" data-aos="zoom-in">
                <div class="card product-card h-100">
                    <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo htmlspecialchars($related['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($related['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($related['name']); ?></h5>
                        <a href="<?php echo BASE_URL; ?>/product-details?id=<?php echo $related['id']; ?>" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>