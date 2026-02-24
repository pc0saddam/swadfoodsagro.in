<?php
require_once 'admin-auth.php';
$pageTitle = 'Dashboard';

// Get statistics
$stats = [
    'products' => 0,
    'categories' => 0,
    'enquiries' => 0,
    'new_enquiries' => 0
];

// Get products count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
if ($result) {
    $stats['products'] = mysqli_fetch_assoc($result)['count'];
}

// Get categories count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM categories");
if ($result) {
    $stats['categories'] = mysqli_fetch_assoc($result)['count'];
}

// Get enquiries count
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM enquiries");
if ($result) {
    $stats['enquiries'] = mysqli_fetch_assoc($result)['count'];
}

// Get new enquiries today
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM enquiries WHERE DATE(created_at) = CURDATE()");
if ($result) {
    $stats['new_enquiries'] = mysqli_fetch_assoc($result)['count'];
}

// Get recent enquiries
$recent_enquiries = mysqli_query($conn, "SELECT * FROM enquiries ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SWAD FOODS Admin</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/style.css">
    
    <style>
        /* Quick Admin Styles */
        :root {
            --admin-primary: #1E3A8A;
            --admin-secondary: #C62828;
            --admin-success: #2E7D32;
            --admin-bg-light: #f4f6f9;
            --admin-border: #e9ecef;
            --admin-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        body {
            background: var(--admin-bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Admin Wrapper */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background: linear-gradient(180deg, var(--admin-primary) 0%, #0f2b5e 100%);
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
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-logo {
            font-size: 1.8rem;
            font-weight: bold;
        }
        
        .sidebar-logo i {
            color: var(--admin-success);
            margin-right: 10px;
        }
        
        .sidebar-subtitle {
            font-size: 0.85rem;
            opacity: 0.8;
        }
        
        .sidebar-user {
            padding: 20px;
            background: rgba(0,0,0,0.2);
            margin: 20px 0;
        }
        
        .sidebar-nav {
            padding: 0 15px;
        }
        
        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-bottom: 5px;
        }
        
        .sidebar-nav .nav-link i {
            width: 25px;
            font-size: 1.2rem;
            margin-right: 10px;
        }
        
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,0.2);
            border-left: 3px solid var(--admin-success);
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }
        
        /* Top Bar */
        .admin-topbar {
            background: white;
            padding: 15px 30px;
            border-radius: 12px;
            box-shadow: var(--admin-shadow);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--admin-primary);
            margin: 0;
        }
        
        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .profile-avatar {
            width: 45px;
            height: 45px;
            background: var(--admin-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .profile-info {
            line-height: 1.4;
        }
        
        .profile-name {
            font-weight: 600;
            color: #333;
        }
        
        .profile-role {
            font-size: 0.85rem;
            color: #666;
        }
        
        .logout-btn {
            padding: 8px 20px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #bb2d3b;
            color: white;
        }
        
        /* Stats Cards */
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
            box-shadow: var(--admin-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .stat-info h3 {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin: 0 0 5px 0;
        }
        
        .stat-info p {
            color: #666;
            margin: 0;
            font-size: 0.9rem;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: rgba(30, 58, 138, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--admin-primary);
        }
        
        /* Admin Card */
        .admin-card {
            background: white;
            border-radius: 12px;
            box-shadow: var(--admin-shadow);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .admin-card-header {
            padding: 20px 25px;
            background: white;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .admin-card-header h5 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
        }
        
        .admin-card-body {
            padding: 25px;
        }
        
        /* Table */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th {
            background: var(--admin-bg-light);
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--admin-border);
        }
        
        .admin-table td {
            padding: 15px;
            border-bottom: 1px solid var(--admin-border);
            vertical-align: middle;
        }
        
        .admin-table tbody tr:hover {
            background: rgba(30, 58, 138, 0.02);
        }
        
        /* Buttons */
        .admin-btn {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .admin-btn-primary {
            background: var(--admin-primary);
            color: white;
        }
        
        .admin-btn-primary:hover {
            background: #0f2b5e;
            color: white;
        }
        
        .admin-btn-outline {
            background: transparent;
            border: 2px solid var(--admin-primary);
            color: var(--admin-primary);
        }
        
        .admin-btn-outline:hover {
            background: var(--admin-primary);
            color: white;
        }
        
        .admin-btn-sm {
            padding: 5px 15px;
            font-size: 0.85rem;
        }
        
        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 5px;
        }
        
        .action-btns .admin-btn {
            width: 35px;
            height: 35px;
            padding: 0;
            justify-content: center;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .admin-topbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .admin-profile {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-leaf"></i> SWAD
                </div>
                <div class="sidebar-subtitle">FOODS AGRO PRODUCTS</div>
            </div>
            
            <div class="sidebar-user">
                <div style="opacity: 0.8; font-size: 0.9rem;">Welcome back,</div>
                <div style="font-weight: 600; font-size: 1.2rem;"><?php echo htmlspecialchars($admin['username']); ?></div>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <div style="margin: 20px 0 10px; opacity: 0.5; font-size: 0.8rem; padding-left: 15px;">PRODUCTS</div>
                
                <a href="manage-products.php" class="nav-link">
                    <i class="fas fa-box"></i>
                    <span>All Products</span>
                </a>
                
                <a href="add-product.php" class="nav-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Product</span>
                </a>
                
                <div style="margin: 20px 0 10px; opacity: 0.5; font-size: 0.8rem; padding-left: 15px;">CATEGORIES</div>
                
                <a href="manage-categories.php" class="nav-link">
                    <i class="fas fa-tags"></i>
                    <span>All Categories</span>
                </a>
                
                <a href="add-category.php" class="nav-link">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add Category</span>
                </a>
                
                <div style="margin: 20px 0 10px; opacity: 0.5; font-size: 0.8rem; padding-left: 15px;">ENQUIRIES</div>
                
                <a href="view-enquiries.php" class="nav-link">
                    <i class="fas fa-envelope"></i>
                    <span>View Enquiries</span>
                </a>
                
                <div style="margin: 20px 0 10px; opacity: 0.5; font-size: 0.8rem; padding-left: 15px;">SYSTEM</div>
                
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <h1 class="page-title">Dashboard</h1>
                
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
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $stats['products']; ?></h3>
                        <p>Total Products</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $stats['categories']; ?></h3>
                        <p>Categories</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $stats['enquiries']; ?></h3>
                        <p>Total Enquiries</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-info">
                        <h3><?php echo $stats['new_enquiries']; ?></h3>
                        <p>New Today</p>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            
            <!-- Recent Enquiries -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="fas fa-clock me-2"></i>Recent Enquiries</h5>
                    <a href="view-enquiries.php" class="admin-btn admin-btn-sm admin-btn-outline">
                        View All <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="admin-card-body">
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_enquiries && mysqli_num_rows($recent_enquiries) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($recent_enquiries)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <div class="action-btns">
                                                <a href="view-enquiries.php?id=<?php echo $row['id']; ?>" 
                                                   class="admin-btn admin-btn-sm admin-btn-primary"
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x mb-3" style="color: #ccc;"></i>
                                            <p class="text-muted">No enquiries yet</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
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
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    });
    </script>
</body>
</html>