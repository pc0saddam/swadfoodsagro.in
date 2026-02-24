<?php
// Get counts for badges
$product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$category_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM categories"))['count'];
$enquiry_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enquiries"))['count'];
$new_enquiry_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enquiries WHERE DATE(created_at) = CURDATE()"))['count'];

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Admin Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-leaf"></i> SWAD
        </div>
        <div class="sidebar-subtitle">FOODS AGRO PRODUCTS</div>
    </div>
    
    <div class="sidebar-user">
        <div class="user-welcome">Welcome back,</div>
        <div class="user-name"><?php echo htmlspecialchars($admin['username']); ?></div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            
            <div class="nav-item">
                <a href="dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Products</div>
            
            <div class="nav-item">
                <a href="manage-products.php" class="nav-link <?php echo $current_page == 'manage-products.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>All Products</span>
                    <span class="badge"><?php echo $product_count; ?></span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="add-product.php" class="nav-link <?php echo $current_page == 'add-product.php' ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Product</span>
                </a>
            </div>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Categories</div>
            
            <div class="nav-item">
                <a href="manage-categories.php" class="nav-link <?php echo $current_page == 'manage-categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <span>All Categories</span>
                    <span class="badge"><?php echo $category_count; ?></span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="add-category.php" class="nav-link <?php echo $current_page == 'add-category.php' ? 'active' : ''; ?>">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Category</span>
                </a>
            </div>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Enquiries</div>
            
            <div class="nav-item">
                <a href="view-enquiries.php" class="nav-link <?php echo $current_page == 'view-enquiries.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i>
                    <span>All Enquiries</span>
                    <span class="badge"><?php echo $enquiry_count; ?></span>
                </a>
            </div>
            
            <?php if($new_enquiry_count > 0): ?>
            <div class="nav-item">
                <a href="new-enquiries.php" class="nav-link">
                    <i class="fas fa-clock"></i>
                    <span>New Enquiries</span>
                    <span class="badge" style="background: var(--admin-success);"><?php echo $new_enquiry_count; ?></span>
                </a>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">System</div>
            
            <div class="nav-item">
                <a href="settings.php" class="nav-link">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </nav>
</aside>