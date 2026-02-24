<?php
require_once 'admin-auth.php';
$pageTitle = 'View Enquiries';

// Handle delete request
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $query = "DELETE FROM enquiries WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Enquiry deleted successfully!';
    } else {
        $_SESSION['error'] = 'Failed to delete enquiry';
    }
    header('Location: view-enquiries.php');
    exit();
}

// Fetch single enquiry if ID provided
$single_enquiry = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $query = "SELECT * FROM enquiries WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $single_enquiry = mysqli_fetch_assoc($result);
}

// Fetch all enquiries
$enquiries = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC");

// Get statistics
$total_enquiries = mysqli_num_rows($enquiries);
$new_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enquiries WHERE DATE(created_at) = CURDATE()"))['count'];
$recent_week = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM enquiries WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Enquiries - SWAD FOODS Admin</title>
    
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
        
        /* ===== ADMIN CARD ===== */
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
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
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
            padding: 25px;
        }
        
        /* ===== TABLE STYLES ===== */
        .table-responsive {
            overflow-x: auto;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th {
            background: #f8fafd;
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #eef2f7;
        }
        
        .admin-table td {
            padding: 15px;
            border-bottom: 1px solid #eef2f7;
            vertical-align: middle;
            color: #4a5568;
        }
        
        .admin-table tbody tr:hover {
            background: #f8fafd;
        }
        
        /* ===== ENQUIRY DETAILS CARD ===== */
        .enquiry-detail-card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            margin-bottom: 30px;
            overflow: hidden;
            border: 1px solid #eef2f7;
        }
        
        .enquiry-detail-header {
            padding: 20px 25px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-green));
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .enquiry-detail-header h4 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .enquiry-detail-header h4 i {
            margin-right: 10px;
        }
        
        .enquiry-detail-body {
            padding: 30px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .info-item {
            background: #f8fafd;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--accent-green);
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        .info-value a {
            color: var(--primary-blue);
            text-decoration: none;
        }
        
        .info-value a:hover {
            color: var(--accent-green);
            text-decoration: underline;
        }
        
        .message-box {
            background: #f8fafd;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #eef2f7;
            margin-top: 20px;
        }
        
        .message-box p {
            margin: 0;
            line-height: 1.8;
            font-size: 1rem;
        }
        
        /* ===== BADGES ===== */
        .badge-new {
            background: var(--secondary-red);
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            margin-left: 10px;
        }
        
        .date-badge {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }
        
        /* ===== BUTTON STYLES ===== */
        .admin-btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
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
        
        .admin-btn-success {
            background: #25d366;
            color: white;
        }
        
        .admin-btn-success:hover {
            background: #128C7E;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .admin-btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .admin-btn-info:hover {
            background: #138496;
            color: white;
            transform: translateY(-2px);
        }
        
        .admin-btn-danger {
            background: var(--secondary-red);
            color: white;
        }
        
        .admin-btn-danger:hover {
            background: #b71c1c;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .admin-btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
        
        .action-btns {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        /* ===== SEARCH BOX ===== */
        .search-box {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .search-box input {
            padding: 10px 15px;
            border: 2px solid #eef2f7;
            border-radius: 8px;
            width: 280px;
            font-size: 0.95rem;
            transition: var(--transition);
        }
        
        .search-box input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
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
        
        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #cbd5e0;
            margin-bottom: 20px;
        }
        
        .empty-state p {
            color: #718096;
            margin-bottom: 20px;
            font-size: 1.1rem;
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .search-box {
                width: 100%;
                flex-direction: column;
            }
            
            .search-box input {
                width: 100%;
            }
            
            .admin-card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .action-btns {
                flex-direction: column;
            }
            
            .action-btns .admin-btn {
                width: 100%;
                justify-content: center;
            }
            
            .info-grid {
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
            
            .enquiry-detail-body {
                padding: 20px;
            }
            
            .info-item {
                padding: 15px;
            }
            
            .info-value {
                font-size: 1rem;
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
                    <a href="view-enquiries.php" class="nav-link active">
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
                <h1 class="page-title">
                    <?php echo isset($single_enquiry) ? 'Enquiry Details' : 'Customer Enquiries'; ?>
                </h1>
                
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
            
            <!-- Statistics Cards (only on list view) -->
            <?php if (!isset($single_enquiry)): ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $total_enquiries; ?></h3>
                        <p>Total Enquiries</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $new_today; ?></h3>
                        <p>New Today</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $recent_week; ?></h3>
                        <p>Last 7 Days</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-calendar-week"></i>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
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
            
            <?php if ($single_enquiry): ?>
                <!-- Single Enquiry Detail View -->
                <div class="enquiry-detail-card">
                    <div class="enquiry-detail-header">
                        <h4>
                            <i class="fas fa-envelope-open-text"></i>
                            Enquiry from <?php echo htmlspecialchars($single_enquiry['name']); ?>
                            <?php if (date('Y-m-d', strtotime($single_enquiry['created_at'])) == date('Y-m-d')): ?>
                                <span class="badge-new">NEW</span>
                            <?php endif; ?>
                        </h4>
                        <a href="view-enquiries.php" class="admin-btn admin-btn-sm" style="background: rgba(255,255,255,0.2); color: white;">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                    <div class="enquiry-detail-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Full Name</div>
                                <div class="info-value"><?php echo htmlspecialchars($single_enquiry['name']); ?></div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">Phone Number</div>
                                <div class="info-value">
                                    <a href="tel:<?php echo htmlspecialchars($single_enquiry['phone']); ?>">
                                        <i class="fas fa-phone-alt me-2"></i><?php echo htmlspecialchars($single_enquiry['phone']); ?>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">Email Address</div>
                                <div class="info-value">
                                    <a href="mailto:<?php echo htmlspecialchars($single_enquiry['email']); ?>">
                                        <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($single_enquiry['email']); ?>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="info-item">
                                <div class="info-label">Received On</div>
                                <div class="info-value">
                                    <span class="date-badge">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?php echo date('d M Y', strtotime($single_enquiry['created_at'])); ?>
                                    </span>
                                    <span class="date-badge" style="background: #e3f2fd; color: #1976d2;">
                                        <i class="fas fa-clock me-1"></i>
                                        <?php echo date('h:i A', strtotime($single_enquiry['created_at'])); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="message-box">
                            <div class="info-label mb-3">Message</div>
                            <p><?php echo nl2br(htmlspecialchars($single_enquiry['message'])); ?></p>
                        </div>
                        
                        <hr style="margin: 30px 0; border-color: #eef2f7;">
                        
                        <div class="action-btns" style="justify-content: flex-end;">
                            <a href="mailto:<?php echo htmlspecialchars($single_enquiry['email']); ?>" 
                               class="admin-btn admin-btn-primary">
                                <i class="fas fa-reply"></i> Reply via Email
                            </a>
                            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $single_enquiry['phone']); ?>?text=Hello%20<?php echo urlencode($single_enquiry['name']); ?>%2C%20I%27m%20responding%20to%20your%20enquiry%20from%20SWAD%20FOODS." 
                               class="admin-btn admin-btn-success" 
                               target="_blank">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                            <a href="?delete=<?php echo $single_enquiry['id']; ?>" 
                               class="admin-btn admin-btn-danger delete-btn"
                               onclick="return confirm('Are you sure you want to delete this enquiry?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- All Enquiries Table -->
                <div class="admin-card">
                    <div class="admin-card-header">
                        <h5><i class="fas fa-envelope"></i> All Enquiries</h5>
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Search enquiries...">
                        </div>
                    </div>
                    <div class="admin-card-body">
                        <div class="table-responsive">
                            <table class="admin-table" id="enquiriesTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($enquiries) > 0): ?>
                                        <?php 
                                        mysqli_data_seek($enquiries, 0);
                                        while($row = mysqli_fetch_assoc($enquiries)): 
                                        ?>
                                        <tr>
                                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                                            <td>
                                                <?php echo htmlspecialchars($row['name']); ?>
                                                <?php if (date('Y-m-d', strtotime($row['created_at'])) == date('Y-m-d')): ?>
                                                    <span class="badge-new">New</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="tel:<?php echo htmlspecialchars($row['phone']); ?>" style="color: #4a5568; text-decoration: none;">
                                                    <?php echo htmlspecialchars($row['phone']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <a href="mailto:<?php echo htmlspecialchars($row['email']); ?>" style="color: #4a5568; text-decoration: none;">
                                                    <?php echo htmlspecialchars($row['email']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo substr(htmlspecialchars($row['message']), 0, 50); ?>...</td>
                                            <td>
                                                <span class="date-badge">
                                                    <?php echo date('d M Y', strtotime($row['created_at'])); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-btns">
                                                    <a href="?id=<?php echo $row['id']; ?>" 
                                                       class="admin-btn admin-btn-sm admin-btn-info"
                                                       title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $row['id']; ?>" 
                                                       class="admin-btn admin-btn-sm admin-btn-danger delete-btn"
                                                       title="Delete"
                                                       onclick="return confirm('Are you sure you want to delete this enquiry?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">
                                                <div class="empty-state">
                                                    <i class="fas fa-inbox"></i>
                                                    <p>No enquiries yet</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Search functionality
        $("#searchInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#enquiriesTable tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
</body>
</html>