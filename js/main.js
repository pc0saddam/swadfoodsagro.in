// Wait for DOM to load
$(document).ready(function() {
    
    // Page Loader Animation
    $('.page-loader').fadeOut(500);
    
    // Initialize AOS Animation
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    // Sticky Navbar Smooth Scroll
    $('.navbar-nav a').on('click', function(e) {
        if (this.hash !== '') {
            e.preventDefault();
            const hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 76
            }, 800);
        }
    });
    
    // Active Navigation Link
    const currentLocation = window.location.pathname;
    $('.navbar-nav .nav-link').each(function() {
        const linkLocation = $(this).attr('href');
        if (currentLocation.includes(linkLocation)) {
            $(this).addClass('active');
        }
    });
    
    // Contact Form Submission with AJAX
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: 'contact.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            beforeSend: function() {
                $('#submitBtn').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...');
                $('#submitBtn').prop('disabled', true);
            },
            success: function(response) {
                if (response.status === 'success') {
                    $('#contactForm')[0].reset();
                    $('#responseMessage').html('<div class="alert alert-success">' + response.message + '</div>');
                } else {
                    $('#responseMessage').html('<div class="alert alert-danger">' + response.message + '</div>');
                }
            },
            error: function() {
                $('#responseMessage').html('<div class="alert alert-danger">Something went wrong. Please try again.</div>');
            },
            complete: function() {
                $('#submitBtn').html('Send Message');
                $('#submitBtn').prop('disabled', false);
                setTimeout(function() {
                    $('#responseMessage').html('');
                }, 5000);
            }
        });
    });
    
    // Product Image Preview in Admin
    $('#productImage').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result).show();
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Delete Confirmation
    $('.delete-btn').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });
    
    // Tooltip Initialization
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Smooth Scroll for Anchor Links
    $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').click(function(event) {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            if (target.length) {
                event.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 76
                }, 1000);
            }
        }
    });
    
    // Counter Animation for Stats
    $('.counter').each(function() {
        $(this).prop('Counter', 0).animate({
            Counter: $(this).text()
        }, {
            duration: 4000,
            easing: 'swing',
            step: function(now) {
                $(this).text(Math.ceil(now));
            }
        });
    });
    
    // Back to Top Button
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            $('#back-to-top').fadeIn();
        } else {
            $('#back-to-top').fadeOut();
        }
    });
    
    $('#back-to-top').click(function() {
        $('html, body').animate({
            scrollTop: 0
        }, 600);
        return false;
    });
});