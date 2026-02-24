<?php
require_once 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Get category slug from URL
$slug = isset($_GET['slug']) ? escape($_GET['slug']) : '';

// Fetch category details
$cat_query = "SELECT * FROM categories WHERE slug = ? AND status = 1";
$cat_stmt = mysqli_prepare($conn, $cat_query);
mysqli_stmt_bind_param($cat_stmt, "s", $slug);
mysqli_stmt_execute($cat_stmt);
$cat_result = mysqli_stmt_get_result($cat_stmt);
$category = mysqli_fetch_assoc($cat_result);

if (!$category) {
    header('Location: ' . BASE_URL . '/categories');
    exit();
}

$pageTitle = $category['name'] . ' - Products';

// Fetch products in this category
$prod_query = "SELECT * FROM products WHERE category_id = ? ORDER BY name";
$prod_stmt = mysqli_prepare($conn, $prod_query);
mysqli_stmt_bind_param($prod_stmt, "i", $category['id']);
mysqli_stmt_execute($prod_stmt);
$products = mysqli_stmt_get_result($prod_stmt);
$product_count = mysqli_num_rows($products);
?>

<!-- Category Header -->
<section class="category-header">
    <div class="container">
        <h1 data-aos="fade-down"><?php echo htmlspecialchars($category['name']); ?></h1>
        <p data-aos="fade-up"><?php echo htmlspecialchars($category['description']); ?></p>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="100">
            <ol class="breadcrumb justify-content-center bg-transparent">
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/" class="text-white">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/categories" class="text-white">Categories</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($category['name']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <!-- Category Info -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-box me-2"></i>
                        Showing <strong><?php echo $product_count; ?></strong> products in this category
                    </span>
                    <a href="<?php echo BASE_URL; ?>/products" class="btn btn-sm btn-outline-primary">
                        View All Products
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Products Grid -->
        <?php if ($product_count > 0): ?>
        <div class="row">
            <?php while($product = mysqli_fetch_assoc($products)): ?>
            <div class="col-md-6 col-lg-4 mb-4" data-aos="zoom-in">
                <div class="card product-card h-100">
                    <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                        <a href="<?php echo BASE_URL; ?>/product-details?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-box-open fa-5x text-muted mb-3"></i>
                    <h3>No Products Found</h3>
                    <p class="text-muted">There are no products in this category yet.</p>
                    <a href="<?php echo BASE_URL; ?>/categories" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Browse Other Categories
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>