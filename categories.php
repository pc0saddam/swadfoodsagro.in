<?php
require_once 'config.php';
$pageTitle = 'Product Categories';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch all categories with product count
$query = "SELECT c.*, COUNT(p.id) as product_count 
          FROM categories c 
          LEFT JOIN products p ON c.id = p.category_id 
          WHERE c.status = 1 
          GROUP BY c.id 
          ORDER BY c.name";
$categories = mysqli_query($conn, $query);
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4" data-aos="fade-down">Product Categories</h1>
                <nav aria-label="breadcrumb" data-aos="fade-up">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Categories</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <?php if (mysqli_num_rows($categories) > 0): ?>
                <?php while($category = mysqli_fetch_assoc($categories)): ?>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in">
                    <a href="<?php echo BASE_URL; ?>/category/<?php echo $category['slug']; ?>" class="text-decoration-none">
                        <div class="category-card">
                            <?php if (!empty($category['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>/uploads/categories/<?php echo htmlspecialchars($category['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($category['name']); ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                     alt="<?php echo htmlspecialchars($category['name']); ?>">
                            <?php endif; ?>
                            
                            <div class="category-badge">
                                <?php echo $category['product_count']; ?> Products
                            </div>
                            
                            <div class="category-overlay">
                                <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                                <p><?php echo htmlspecialchars($category['description']); ?></p>
                                <span class="btn btn-sm btn-outline-light">View Products</span>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>No categories found.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>