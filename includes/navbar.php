<?php
// Get current page name
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Fetch categories for dropdown
$categories_query = "SELECT * FROM categories WHERE status = 1 ORDER BY name";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!-- Sticky Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/">
            <i class="fas fa-leaf me-2"></i>SWAD FOODS AGRO PRODUCTS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'index' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                
                <!-- Categories Dropdown - NEW -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo ($current_page == 'categories' || $current_page == 'category') ? 'active' : ''; ?>" 
                       href="#" 
                       id="categoriesDropdown" 
                       role="button" 
                       data-bs-toggle="dropdown">
                        <i class="fas fa-th-large me-1"></i>Categories
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/categories">All Categories</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php while($category = mysqli_fetch_assoc($categories_result)): ?>
                        <li>
                            <a class="dropdown-item" href="<?php echo BASE_URL; ?>/category/<?php echo $category['slug']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'products' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/products">
                        <i class="fas fa-box me-1"></i>All Products
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'about' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/about">
                        <i class="fas fa-info-circle me-1"></i>About
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?php echo $current_page == 'contact' ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>/contact">
                        <i class="fas fa-envelope me-1"></i>Contact
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php
// Reset pointer for categories (if needed elsewhere)
mysqli_data_seek($categories_result, 0);
?>