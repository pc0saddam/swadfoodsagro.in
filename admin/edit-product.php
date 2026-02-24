<?php
require_once 'admin-auth.php';
$pageTitle = 'Edit Product';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch product details
$query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header('Location: manage-products.php');
    exit();
}

// Fetch categories for dropdown
$cat_query = "SELECT * FROM categories WHERE status = 1 ORDER BY name";
$cat_result = mysqli_query($conn, $cat_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
    $image = $product['image']; // Keep old image by default
    
    // Handle image upload if new image provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../uploads/products/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Delete old image
                if (!empty($product['image']) && file_exists('../uploads/products/' . $product['image'])) {
                    unlink('../uploads/products/' . $product['image']);
                }
                $image = $new_filename;
            } else {
                $_SESSION['error'] = 'Failed to upload image';
            }
        } else {
            $_SESSION['error'] = 'Invalid file type. Only JPG, JPEG, PNG, GIF, WEBP allowed';
        }
    }
    
    if (!isset($_SESSION['error']) && !empty($name) && !empty($description)) {
        $query = "UPDATE products SET name = ?, category_id = ?, image = ?, description = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sissi", $name, $category_id, $image, $description, $id);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'Product updated successfully!';
            header('Location: manage-products.php');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update product';
        }
    }
}

// Get statistics for header
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_categories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM categories"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - SWAD FOODS Admin</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #1E3A8A;
            --secondary-red: #C62828;
            --accent-green: #2E7D32;
            --light-gray: #f8f9fa;
            --dark-text: #333333;
            --white: #ffffff;
            --shadow-sm: 0 2px 4px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-hover: 0 10px 25px rgba(0,0,0,0.2);
            --transition: all 0.3s ease;
        }
        
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        /* Admin Wrapper */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* ===== SIDEBAR STYLES - Exactly like dashboard ===== */
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--primary-blue) 0%, #0a1b4e 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-logo {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .sidebar-logo i {
            color: var(--accent-green);
            margin-right: 10px;
        }
        
        .sidebar-subtitle {
            font-size: 0.85rem;
            opacity: 0.8;
            letter-spacing: 1px;
        }
        
        .sidebar-user {
            padding: 25px 20px;
            background: rgba(0,0,0,0.2);
            margin: 20px 0;
            border-radius: 0;
        }
        
        .sidebar-user div:first-child {
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .sidebar-user div:last-child {
            font-weight: 600;
            font-size: 1.2rem;
            margin-top: 5px;
        }
        
        .sidebar-nav {
            padding: 0 15px;
        }
        
        .sidebar-nav .nav-section {
            margin-bottom: 25px;
        }
        
        .sidebar-nav .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.5;
            padding-left: 15px;
            margin-bottom: 10px;
        }
        
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            transition: var(--transition);
            text-decoration: none;
            margin-bottom: 5px;
        }
        
        .sidebar-nav .nav-link i {
            width: 25px;
            font-size: 1.2rem;
            margin-right: 10px;
            color: rgba(255,255,255,0.6);
        }
        
        .sidebar-nav .nav-link span {
            flex: 1;
        }
        
        .sidebar-nav .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-nav .nav-link:hover i {
            color: white;
        }
        
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white;
            border-left: 3px solid var(--accent-green);
        }
        
        .sidebar-nav .nav-link.active i {
            color: white;
        }
        
        /* ===== MAIN CONTENT ===== */
        .admin-main {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
        }
        
        /* ===== TOP BAR - Exactly like dashboard ===== */
        .admin-topbar {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 1px solid #eef2f7;
        }
        
        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin: 0;
            position: relative;
        }
        
        .page-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--secondary-red);
            border-radius: 2px;
        }
        
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .profile-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-green));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.3rem;
            box-shadow: var(--shadow-sm);
        }
        
        .profile-info {
            line-height: 1.5;
        }
        
        .profile-name {
            font-weight: 600;
            color: var(--dark-text);
            font-size: 1.1rem;
        }
        
        .profile-role {
            font-size: 0.85rem;
            color: #6c757d;
        }
        
        .logout-btn {
            padding: 10px 25px;
            background: var(--secondary-red);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: var(--transition);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
        }
        
        .logout-btn:hover {
            background: #b71c1c;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        /* ===== STATS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: var(--transition);
            border: 1px solid #eef2f7;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .stat-info h3 {
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--primary-blue);
            margin: 0 0 5px 0;
        }
        
        .stat-info p {
            color: #6c757d;
            margin: 0;
            font-size: 0.95rem;
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            background: rgba(30, 58, 138, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: var(--primary-blue);
        }
        
        /* ===== FORM CARD ===== */
        .admin-card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 25px;
            overflow: hidden;
            border: 1px solid #eef2f7;
        }
        
        .admin-card-header {
            padding: 20px 25px;
            background: white;
            border-bottom: 1px solid #eef2f7;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .admin-card-header h5 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-blue);
        }
        
        .admin-card-header h5 i {
            margin-right: 10px;
            color: var(--accent-green);
        }
        
        .admin-card-body {
            padding: 30px;
        }
        
        /* ===== FORM STYLES ===== */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-text);
            margin-bottom: 10px;
            display: block;
            font-size: 0.95rem;
        }
        
        .form-label i {
            color: var(--accent-green);
            margin-right: 8px;
        }
        
        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eef2f7;
            border-radius: 8px;
            transition: var(--transition);
            font-size: 0.95rem;
            background: white;
        }
        
        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .form-text i {
            margin-right: 5px;
        }
        
        /* ===== IMAGE PREVIEW ===== */
        .current-image {
            margin: 15px 0;
            padding: 15px;
            background: #f8fafd;
            border-radius: 8px;
            border: 1px solid #eef2f7;
        }
        
        .current-image img {
            max-width: 200px;
            border-radius: 8px;
            border: 2px solid #eef2f7;
        }
        
        .image-preview {
            margin-top: 15px;
            max-width: 250px;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #eef2f7;
            background: #f8fafd;
            padding: 10px;
        }
        
        .image-preview img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 4px;
        }
        
        /* ===== BUTTONS ===== */
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .admin-btn {
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        
        .admin-btn-primary {
            background: var(--primary-blue);
            color: white;
        }
        
        .admin-btn-primary:hover {
            background: #0f2b5e;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .admin-btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .admin-btn-secondary:hover {
            background: #5a6268;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .admin-btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .admin-btn-warning:hover {
            background: #e0a800;
            color: #212529;
            transform: translateY(-2px);
        }
        
        /* ===== ALERT MESSAGES ===== */
        .alert {
            padding: 15px 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }
        
        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }
        
        .alert i {
            font-size: 1.2rem;
        }
        
        /* ===== REQUIRED FIELD INDICATOR ===== */
        .required::after {
            content: '*';
            color: var(--secondary-red);
            margin-left: 4px;
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1024px) {
            .admin-sidebar {
                width: 240px;
            }
            
            .admin-main {
                margin-left: 240px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }
            
            .admin-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
            
            .admin-main {
                margin-left: 0;
                padding: 20px;
            }
            
            .admin-topbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .page-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .admin-profile {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .admin-btn {
                width: 100%;
                justify-content: center;
            }
            
            .admin-card-body {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .admin-main {
                padding: 15px;
            }
            
            .admin-card-header {
                padding: 15px;
            }
            
            .admin-card-body {
                padding: 15px;
            }
            
            .form-control, .form-select {
                padding: 10px 12px;
            }
            
            .current-image img {
                max-width: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar - Exactly like dashboard -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-leaf"></i> SWAD
                </div>
                <div class="sidebar-subtitle">FOODS AGRO PRODUCTS</div>
            </div>
            
            <div class="sidebar-user">
                <div>Welcome back,</div>
                <div><?php echo htmlspecialchars($admin['username']); ?></div>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">MAIN</div>
                    <a href="dashboard.php" class="nav-link">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">PRODUCTS</div>
                    <a href="manage-products.php" class="nav-link">
                        <i class="fas fa-box"></i>
                        <span>Manage Products</span>
                    </a>
                    <a href="add-product.php" class="nav-link">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Product</span>
                    </a>
                    <a href="edit-product.php?id=<?php echo $id; ?>" class="nav-link active">
                        <i class="fas fa-edit"></i>
                        <span>Edit Product</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">CATEGORIES</div>
                    <a href="manage-categories.php" class="nav-link">
                        <i class="fas fa-tags"></i>
                        <span>Manage Categories</span>
                    </a>
                    <a href="add-category.php" class="nav-link">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add Category</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">ENQUIRIES</div>
                    <a href="view-enquiries.php" class="nav-link">
                        <i class="fas fa-envelope"></i>
                        <span>View Enquiries</span>
                    </a>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-title">SYSTEM</div>
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Bar - Exactly like dashboard -->
            <div class="admin-topbar">
                <h1 class="page-title">Edit Product: <?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="admin-profile">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($admin['username'], 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name"><?php echo htmlspecialchars($admin['username']); ?></div>
                        <div class="profile-role">Administrator</div>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $total_products; ?></h3>
                        <p>Total Products</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $total_categories; ?></h3>
                        <p>Categories</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
            </div>
            
            <!-- Alert Messages -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $_SESSION['success']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $_SESSION['error']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            <!-- Edit Product Form -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-edit"></i> Edit Product Information</h5>
                </div>
                <div class="admin-card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <!-- Product Name -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tag"></i> Product Name <span class="required"></span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($product['name']); ?>" 
                                   required 
                                   placeholder="Enter product name">
                        </div>
                        
                        <!-- ===================================================== -->
                        <!-- CATEGORY DROPDOWN - FIXED -->
                        <!-- ===================================================== -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tags"></i> Category
                            </label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">-- Select Category (Optional) --</option>
                                <?php 
                                // Reset the result pointer
                                if (mysqli_num_rows($cat_result) > 0) {
                                    mysqli_data_seek($cat_result, 0);
                                    while($cat = mysqli_fetch_assoc($cat_result)):
                                        $selected = ($cat['id'] == $product['category_id']) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                                <?php 
                                    endwhile;
                                } else {
                                    echo '<option value="" disabled>No categories available</option>';
                                }
                                ?>
                            </select>
                            <div class="form-text">
                                <i class="fas fa-info-circle"></i>
                                <a href="manage-categories.php">Manage Categories</a> to add or edit categories
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-align-left"></i> Description <span class="required"></span>
                            </label>
                            <textarea name="description" 
                                      class="form-control" 
                                      rows="6" 
                                      required 
                                      placeholder="Enter product description"><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        
                        <!-- Current Image -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-image"></i> Current Image
                            </label>
                            <div class="current-image">
                                <?php if (!empty($product['image']) && file_exists('../uploads/products/' . $product['image'])): ?>
                                    <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" 
                                         alt="Current Product Image">
                                    <p class="form-text mt-2">
                                        <i class="fas fa-check-circle text-success"></i>
                                        Current image: <?php echo htmlspecialchars($product['image']); ?>
                                    </p>
                                <?php else: ?>
                                    <div class="text-muted">
                                        <i class="fas fa-exclamation-circle"></i>
                                        No image uploaded
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- New Image Upload -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-cloud-upload-alt"></i> New Image (Leave empty to keep current)
                            </label>
                            <input type="file" 
                                   name="image" 
                                   class="form-control" 
                                   accept="image/*" 
                                   id="productImage">
                            <div class="form-text">
                                <i class="fas fa-info-circle"></i>
                                Allowed: JPG, JPEG, PNG, GIF, WEBP (Max 2MB)
                            </div>
                            <div class="image-preview">
                                <img id="imagePreview" src="#" alt="Preview" style="display: none;">
                            </div>
                        </div>
                        
                        <!-- Form Buttons -->
                        <div class="btn-group">
                            <button type="submit" class="admin-btn admin-btn-primary">
                                <i class="fas fa-save"></i> Update Product
                            </button>
                            <a href="manage-products.php" class="admin-btn admin-btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <a href="add-product.php" class="admin-btn admin-btn-warning">
                                <i class="fas fa-plus-circle"></i> Add New
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Image preview functionality
        $("#productImage").change(function() {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $("#imagePreview").attr("src", e.target.result).show();
                }
                reader.readAsDataURL(file);
            } else {
                $("#imagePreview").hide();
            }
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
    </script>
</body>
</html>