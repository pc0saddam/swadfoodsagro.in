<?php
// Get unread enquiries count for notification
$enquiry_query = "SELECT COUNT(*) as count FROM enquiries WHERE DATE(created_at) = CURDATE()";
$enquiry_result = mysqli_query($conn, $enquiry_query);
$new_enquiries = mysqli_fetch_assoc($enquiry_result)['count'];
?>

<!-- Admin Top Navbar -->
<nav class="admin-topbar">
    <div class="admin-topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h1 class="page-title"><?php echo isset($pageTitle) ? $pageTitle : 'Dashboard'; ?></h1>
    </div>
    
    <div class="admin-topbar-right">
        <div class="admin-notifications">
            <i class="fas fa-bell"></i>
            <?php if($new_enquiries > 0): ?>
            <span class="notification-badge"><?php echo $new_enquiries; ?></span>
            <?php endif; ?>
        </div>
        
        <div class="admin-profile">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($admin['username'], 0, 1)); ?>
            </div>
            <div class="profile-info">
                <div class="profile-name"><?php echo htmlspecialchars($admin['username']); ?></div>
                <div class="profile-role">Administrator</div>
            </div>
            <i class="fas fa-chevron-down" style="font-size: 0.8rem;"></i>
            
            <div class="profile-dropdown">
                <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
                <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                <hr style="margin: 5px 0;">
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>
</nav>