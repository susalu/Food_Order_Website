<?php
include('partials-front/menu.php');

// Display order success/error message
if (isset($_SESSION['order'])) {
    echo '<div class="alert">' . htmlspecialchars($_SESSION['order']) . '</div>';
    unset($_SESSION['order']);
}
?>

<!-- Food Search Section -->
<section class="food-search text-center">
    <div class="container">
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>

<!-- Categories Section -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>
        <?php
        // Using prepared statement for categories
        $stmt = $conn->prepare("SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3");
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                $id = $row['id'];
                $title = htmlspecialchars($row['title']);
                $image_name = $row['image_name'];
                ?>
                <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php if (empty($image_name)): ?>
                            <div class='error'>Image not Available</div>
                        <?php else: ?>
                            <?php $image_path = "images/category/" . $image_name; ?>
                            <?php if (file_exists($image_path)): ?>
                                <img src="<?php echo SITEURL . $image_path; ?>" alt="<?php echo $title; ?>"
                                    class="img-responsive img-curve">
                            <?php else: ?>
                                <div class='error'>Image not found</div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <h3 class="float-text text-white"><?php echo $title; ?></h3>
                    </div>
                </a>
                <?php
            }
        } else {
            echo "<div class='error'>Category Not Added.</div>";
        }
        $stmt->close();
        ?>
        <div class="clearfix"></div>
    </div>
</section>

<!-- Food Menu Section -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Food Menu</h2>
        <?php
        // Using prepared statement for featured foods
        $stmt = $conn->prepare("SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6");
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                $id = $row['id'];
                $title = htmlspecialchars($row['title']);
                $price = htmlspecialchars($row['price']);
                $description = htmlspecialchars($row['description']);
                $image_name = $row['image_name'];
                ?>
                <div class="food-menu-box">
                    <div class="food-menu-img">
                        <?php if (empty($image_name)): ?>
                            <div class='error'>Image not Available.</div>
                        <?php else: ?>
                            <?php $image_path = "images/food/" . $image_name; ?>
                            <?php if (file_exists($image_path)): ?>
                                <img src="<?php echo SITEURL . $image_path; ?>" alt="<?php echo $title; ?>"
                                    class="img-responsive img-curve">
                            <?php else: ?>

<div class='error'>Image not found</div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="food-menu-desc">
                        <h4><?php echo $title; ?></h4>
                        <p class="food-price">$<?php echo $price; ?></p>
                        <p class="food-detail"><?php echo $description; ?></p>
                        <br>
                        <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='error'>Food not available.</div>";
        }
        $stmt->close();
        ?>
        <div class="clearfix"></div>
        <p class="text-center">
            <a href="<?php echo SITEURL; ?>foods.php">See All Foods</a>
        </p>
    </div>
</section>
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
        document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
    }
    
    mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    closeBtn.addEventListener('click', toggleMobileMenu);
    mobileOverlay.addEventListener('click', toggleMobileMenu);
    
    // Close mobile menu when clicking on links
    const mobileLinks = document.querySelectorAll('.mobile-menu-list a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', toggleMobileMenu);
    });
});
</script>

<?php include('partials-front/footer.php'); ?>