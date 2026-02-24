<?php
// =====================================================
// IMPORTANT: Add this at the VERY TOP of index.php
// =====================================================
require_once 'config.php';  // This defines $conn and BASE_URL

$pageTitle = 'Home';
include 'includes/header.php';
include 'includes/navbar.php';

// Fetch products for display
$products_query = "SELECT * FROM products ORDER BY id DESC LIMIT 6";
$products_result = mysqli_query($conn, $products_query);
?>

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-aos="fade-down">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/caro-a.png" class="d-block w-100 h-100" alt="Food Powders">
            <div class="carousel-caption">
                <h1>Premium Quality Dehydrated Food Powders</h1>
                <p>Trusted Manufacturer & Bulk Supplier of 100% Natural Food Powders Across India</p>
                <a href="<?php echo BASE_URL; ?>/products" class="btn btn-primary btn-lg mt-3">Explore Products</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="img/caro-b.png" class="d-block w-100" alt="Moringa Powder">
            <div class="carousel-caption">
                <h1>Pure Moringa Powder & Natural Food Ingredients</h1>
                <p>Trusted Manufacturer & Bulk Supplier from Pune, Maharashtra</p>
                <a href="<?php echo BASE_URL; ?>/products" class="btn btn-primary btn-lg mt-3">Shop Now</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="img/caro-c.png" class="d-block w-100" alt="Spices Powders">
            <div class="carousel-caption">
                <h1>Leading Manufacturer & Supplier of Premium Food Powders</h1>
                <p>Moringa | Onion | Tomato | Curry Leaves | Green Chilli | Banana</p>
                <a href="<?php echo BASE_URL; ?>/products" class="btn btn-primary btn-lg mt-3">View Collection</a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4" data-aos="slide-right">
                <h2 class="section-title text-start">Welcome to SWAD FOODS</h2>
                <h3 class="text-accent mb-3">Your Trusted Food Powder Manufacturer</h3>
                <p class="lead">With years of experience in the food industry, we specialize in manufacturing high-quality food powders that retain natural flavors and nutrients.</p>
                <p>Located in Pune, Maharashtra, we serve clients across India with our premium range of products including Moringa Powder, Onion Powder, Tomato Powder, and more. Our commitment to quality and purity makes us the preferred choice for food manufacturers and retailers.</p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-accent fa-2x me-3"></i>
                            <div>
                                <h5 class="mb-0">100% Pure</h5>
                                <small>No Additives</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-truck text-accent fa-2x me-3"></i>
                            <div>
                                <h5 class="mb-0">Fast Delivery</h5>
                                <small>Pan India</small>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="<?php echo BASE_URL; ?>/about" class="btn btn-primary mt-4">Learn More About Us</a>
            </div>
            <div class="col-lg-6" data-aos="slide-left">
                <img src="img/moringa1.jpg" alt="About Us" class="img-fluid rounded-4 shadow w-100">
            </div>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- CATEGORIES SECTION - FIXED VERSION -->
<!-- ===================================================== -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Shop by Category</h2>
        
        <?php
        // FIXED: $conn is now defined because we included config.php at the top
        $cat_query = "SELECT c.*, COUNT(p.id) as product_count 
                      FROM categories c 
                      LEFT JOIN products p ON c.id = p.category_id 
                      WHERE c.status = 1 
                      GROUP BY c.id 
                      ORDER BY c.name 
                      LIMIT 4";
        
        $cat_result = mysqli_query($conn, $cat_query);
        
        // Check if query was successful and has results
        if ($cat_result && mysqli_num_rows($cat_result) > 0):
            $loop = 0; // Initialize counter for animation delays
        ?>
        <div class="row">
            <?php while($category = mysqli_fetch_assoc($cat_result)): 
                $loop++; // Increment counter
            ?>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $loop * 100; ?>">
                <a href="<?php echo BASE_URL; ?>/category/<?php echo $category['slug']; ?>" class="text-decoration-none">
                    <div class="category-card" style="height: 200px;">
                        <?php if (!empty($category['image'])): ?>
                            <img src="<?php echo BASE_URL; ?>/uploads/categories/<?php echo htmlspecialchars($category['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($category['name']); ?>">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                                 alt="<?php echo htmlspecialchars($category['name']); ?>">
                        <?php endif; ?>
                        
                        <div class="category-overlay">
                            <h4><?php echo htmlspecialchars($category['name']); ?></h4>
                            <p><?php echo $category['product_count']; ?> Products</p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <!-- Fallback if no categories in database -->
        <div class="row">
            <?php 
            $default_categories = [
                ['name' => 'Leaf Powders', 'slug' => 'leaf-powders', 'count' => 2],
                ['name' => 'Spice Powders', 'slug' => 'spice-powders', 'count' => 2],
                ['name' => 'Vegetable Powders', 'slug' => 'vegetable-powders', 'count' => 1],
                ['name' => 'Fruit Powders', 'slug' => 'fruit-powders', 'count' => 1]
            ];
            $loop = 0;
            foreach($default_categories as $category): 
                $loop++;
            ?>
            <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $loop * 100; ?>">
                <a href="<?php echo BASE_URL; ?>/category/<?php echo $category['slug']; ?>" class="text-decoration-none">
                    <div class="category-card" style="height: 200px;">
                        <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                             alt="<?php echo $category['name']; ?>">
                        <div class="category-overlay">
                            <h4><?php echo $category['name']; ?></h4>
                            <p><?php echo $category['count']; ?> Products</p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="text-center mt-3" data-aos="fade-up">
            <a href="<?php echo BASE_URL; ?>/categories" class="btn btn-outline-primary">View All Categories</a>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Our Premium Products</h2>
        <div class="row">
            <?php if (isset($products_result) && mysqli_num_rows($products_result) > 0): ?>
                <?php while($product = mysqli_fetch_assoc($products_result)): ?>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in">
                    <div class="card product-card">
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
            <?php else: ?>
                <?php
                // Default products if database is empty
                $default_products = [
                    ['name' => 'Moringa Powder', 'desc' => 'Pure and nutrient-rich moringa powder'],
                    ['name' => 'Onion Powder', 'desc' => 'Concentrated onion flavor for cooking'],
                    ['name' => 'Tomato Powder', 'desc' => 'Natural tomato powder for sauces and soups'],
                    ['name' => 'Curry Leaves Powder', 'desc' => 'Authentic curry leaves powder'],
                    ['name' => 'Green Chilli Powder', 'desc' => 'Spicy green chilli powder'],
                    ['name' => 'Banana Powder', 'desc' => 'Natural banana powder for baby food']
                ];
                foreach($default_products as $product):
                ?>
                <div class="col-md-6 col-lg-4" data-aos="zoom-in">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text"><?php echo $product['desc']; ?></p>
                            <a href="#" class="btn btn-outline-primary">View Details</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="<?php echo BASE_URL; ?>/products" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title text-center" data-aos="fade-up">Why Choose SWAD FOODS?</h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4>100% Natural</h4>
                    <p>No preservatives or artificial colors added</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4>Premium Quality</h4>
                    <p>Best quality raw materials and processing</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h4>Best Prices</h4>
                    <p>Competitive pricing for bulk orders</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="why-choose-card">
                    <div class="why-choose-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>On-Time Delivery</h4>
                    <p>Reliable and timely delivery across India</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>