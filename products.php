<?php
require_once 'config.php';
$pageTitle = 'Our Products';
include 'includes/header.php';
include 'includes/navbar.php';

// Get filter parameters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? escape($_GET['search']) : '';

// Build query based on filters
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE 1=1";

if ($category_id > 0) {
    $query .= " AND p.category_id = $category_id";
}

if (!empty($search)) {
    $query .= " AND (p.name LIKE '%$search%' OR p.description LIKE '%$search%')";
}

$query .= " ORDER BY p.id DESC";
$result = mysqli_query($conn, $query);

// Fetch all categories for filter
$categories_query = "SELECT * FROM categories WHERE status = 1 ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!-- Page Header -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h1 class="display-4" data-aos="fade-down">Our Products</h1>
                <nav aria-label="breadcrumb" data-aos="fade-up">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <!-- Search and Filter Bar -->
        <div class="row mb-4">
            <div class="col-md-8 mx-auto">
                <form method="GET" action="" class="d-flex">
                    <select name="category" class="form-select me-2" style="max-width: 200px;">
                        <option value="">All Categories</option>
                        <?php 
                        mysqli_data_seek($categories_result, 0);
                        while($cat = mysqli_fetch_assoc($categories_result)): 
                        ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                    <input type="text" name="search" class="form-control me-2" 
                           placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="row">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 col-lg-4 mb-4" data-aos="zoom-in">
                    <div class="card product-card h-100">
                        <?php if (!empty($product['category_name'])): ?>
                        <div class="position-absolute top-0 end-0 m-2">
                            <span class="badge bg-accent"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <img src="<?php echo BASE_URL; ?>/uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text flex-grow-1"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                            <a href="<?php echo BASE_URL; ?>/product-details?id=<?php echo $product['id']; ?>" class="btn btn-primary mt-3">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-search fa-4x text-muted mb-3"></i>
                        <h3>No Products Found</h3>
                        <p class="text-muted">Try adjusting your search or filter criteria.</p>
                        <a href="<?php echo BASE_URL; ?>/products" class="btn btn-primary">
                            <i class="fas fa-redo me-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>