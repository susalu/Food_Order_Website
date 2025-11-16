<?php include('config/constants.php')?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>

    <!-- Link our CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- Navbar Section Starts Here -->
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="#" title="Logo">
                    <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>

            <div class="menu text-right">
                <ul>
                    <li>
                        <a href="<?php echo SITEURL;?>">Home</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL;?>categories.php">Categories</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL;?>foods.php">Foods</a>
                    </li>
                    <li>
                        <a href="#">Contact</a>
                    </li>
                </ul>
            </div>

            <!-- Mobile Menu Button -->
            <div class="mobile-menu-btn">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Navbar Section Ends Here -->

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay"></div>
    
    <!-- Mobile Navigation Menu -->
    <div class="mobile-nav">
        <div class="mobile-nav-header">
            <div class="mobile-logo">
                <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
            </div>
            <button class="mobile-close-btn">&times;</button>
        </div>
        <ul class="mobile-menu-list">
            <li><a href="<?php echo SITEURL;?>">Home</a></li>
            <li><a href="<?php echo SITEURL;?>categories.php">Categories</a></li>
            <li><a href="<?php echo SITEURL;?>foods.php">Foods</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
    </div>

    <!-- Your page content goes here -->
    <div style="padding-top: 100px; text-align: center;">
        <h1>Welcome to Our Restaurant</h1>
        <!-- <p>Test the mobile menu by resizing your browser or viewing on a mobile device.</p> -->
    </div>

   <script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileNav = document.querySelector('.mobile-nav');
    const mobileOverlay = document.querySelector('.mobile-nav-overlay');
    const closeBtn = document.querySelector('.mobile-close-btn');
    
    function toggleMobileMenu() {
        mobileMenuBtn.classList.toggle('active');
        mobileNav.classList.toggle('active');
        mobileOverlay.classList.toggle('active');
        document.body.classList.toggle('no-scroll');
    }
    
    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    closeBtn.addEventListener('click', toggleMobileMenu);
    mobileOverlay.addEventListener('click', toggleMobileMenu);
    
    // Close menu when clicking on links
    const mobileLinks = document.querySelectorAll('.mobile-menu-list a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', toggleMobileMenu);
    });
});
</script>

</body>
</html>