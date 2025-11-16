<?php include('partials-front/menu.php'); ?>
<?php
if (isset($_GET['food_id'])) {
    $food_id = $_GET['food_id'];
    
    // Using prepared statement
    $stmt = $conn->prepare("SELECT * FROM tbl_food WHERE id=?");
    $stmt->bind_param("i", $food_id);
    $stmt->execute();
    $res = $stmt->get_result();
    
    $count = $res->num_rows;
    
    if ($count == 1) {
        $row = $res->fetch_assoc();
        $title = htmlspecialchars($row['title']);
        $price = htmlspecialchars($row['price']);
        $image_name = $row['image_name'];
    } else {
        header('location:' . SITEURL);
        exit();
    }
} else {
    header('location:' . SITEURL);
    exit();
} 
?>

<section class="food-search">
    <div class="container">
        <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

        <form action="" method="POST" class="order">
            <fieldset>
                <legend>Selected Food</legend>

                <div class="food-menu-img">
                    <?php
                    if ($image_name == "") {
                        echo "<div class='error'>Image not available</div>";
                    } else {
                        $image_path = "images/food/" . $image_name;
                        if (file_exists($image_path)) {
                            ?>
                            <img src="<?php echo SITEURL . $image_path; ?>" alt="<?php echo $title; ?>"
                                class="img-responsive img-curve">
                            <?php
                        } else {
                            echo "<div class='error'>Image not found</div>";
                        }
                    }
                    ?>
                </div>
                <div class="food-menu-desc">
                    <h3><?php echo $title; ?></h3>
                    <input type="hidden" name="food" value="<?php echo $title; ?>">
                    <p class="food-price">$<?php echo $price; ?></p>
                    <input type="hidden" name="price" value="<?php echo $price; ?>">
                    <div class="order-label">Quantity</div>
                    <input type="number" name="qty" class="input-responsive" value="1" required min="1" max="99">
                </div>
            </fieldset>

            <fieldset>
                <legend>Delivery Details</legend>
                <div class="order-label">Full Name</div>
                <input type="text" name="full-name" placeholder="E.g. John Doe" class="input-responsive" required maxlength="50">

                <div class="order-label">Phone Number</div>
                <input type="tel" name="contact" placeholder="E.g. 9843xxxxxx" class="input-responsive" required maxlength="15">

                <div class="order-label">Email</div>
                <input type="email" name="email" placeholder="E.g. example@gmail.com" class="input-responsive" required maxlength="50">

                <div class="order-label">Address</div>
                <textarea name="address" rows="5" placeholder="E.g. Street, City, Country" class="input-responsive" required maxlength="200"></textarea>

                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
            </fieldset>
        </form>

        <?php
        if (isset($_POST['submit'])) {
            // Sanitize and validate input
            $food = htmlspecialchars($_POST['food']);
            $price = floatval($_POST['price']);
            $qty = intval($_POST['qty']);
            $total = $price * $qty;
            $order_date = date("Y-m-d H:i:s");
            $status = "Ordered";
            $customer_name = htmlspecialchars($_POST['full-name']);
            $customer_contact = htmlspecialchars($_POST['contact']);
            $customer_email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

$customer_address = htmlspecialchars($_POST['address']);
            
            // Validate inputs
            if ($qty < 1 || $qty > 99) {
                $_SESSION['order'] = "<div class='error text-center'>Invalid quantity</div>";
                header('location:'.SITEURL.'order.php?food_id='.$food_id);
                exit();
            }

            if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['order'] = "<div class='error text-center'>Invalid email address</div>";
                header('location:'.SITEURL.'order.php?food_id='.$food_id);
                exit();
            }

            // Using prepared statement
            $stmt = $conn->prepare("INSERT INTO tb_order (food, price, qty, total, order_date, status, customer_name, customer_contact, customer_email, customer_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdssssssss", $food, $price, $qty, $total, $order_date, $status, $customer_name, $customer_contact, $customer_email, $customer_address);

            if ($stmt->execute()) {
                $_SESSION['order'] = "<div class='success text-center'>Food ordered successfully</div>";
                header('location:'.SITEURL);
                exit();
            } else {
                $_SESSION['order'] = "<div class='error text-center'>Failed to order food. Error: ".$conn->error."</div>";
                header('location:'.SITEURL.'order.php?food_id='.$food_id);
                exit();
            }
        }
        ?>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>