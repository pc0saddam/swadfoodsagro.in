<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="SWAD FOODS AGRO PRODUCTS - Leading Manufacturer & Supplier of high-quality food powders including Moringa, Onion, Tomato, Curry Leaves, Green Chilli, and Banana Powder in Pune, Maharashtra.">
    <meta name="keywords" content="food powders, moringa powder, onion powder, tomato powder, curry leaves powder, green chilli powder, banana powder, food manufacturer, food supplier Pune">
    <meta name="author" content="SWAD FOODS AGRO PRODUCTS">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="<?php echo SITE_NAME; ?>">
    <meta property="og:description" content="Premium Quality Food Powders Manufacturer & Supplier">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo BASE_URL; ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo SITE_NAME; ?>">
    <meta name="twitter:description" content="Premium Quality Food Powders Manufacturer & Supplier">
    
    <!-- Favicon -->
   <link rel="icon" type="image/png" href="<?php echo BASE_URL; ?>favicon.ico.png?v=<?php echo time(); ?>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/css/style.css">
    
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' . SITE_NAME : SITE_NAME; ?></title>
</head>
<body>
    <!-- Page Loader -->
    <div class="page-loader">
        <div class="loader"></div>
    </div>
    
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/918482829589?text=Hello%20SWAD%20FOODS%2C%20I%27m%20interested%20in%20your%20products." 
       class="whatsapp-float" 
       target="_blank" 
       data-bs-toggle="tooltip" 
       title="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <!-- Back to Top Button -->
    <a href="#" id="back-to-top" class="btn btn-primary back-to-top" style="display: none; position: fixed; bottom: 100px; right: 30px; z-index: 99;">
        <i class="fas fa-arrow-up"></i>
    </a>