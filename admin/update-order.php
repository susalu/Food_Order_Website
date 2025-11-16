<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Order</h1>
        <br><br>

        <?php
        // Check if order ID is set
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            
            // Get order details
            $sql = "SELECT * FROM tb_order WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $res = $stmt->get_result();
            
            if ($res->num_rows == 1) {
                $row = $res->fetch_assoc();
                $food = htmlspecialchars($row['food']);
                $price = htmlspecialchars($row['price']);
                $qty = htmlspecialchars($row['qty']);
                $status = htmlspecialchars($row['status']);
                $customer_name = htmlspecialchars($row['customer_name']);
                $customer_contact = htmlspecialchars($row['customer_contact']);
                $customer_email = htmlspecialchars($row['customer_email']);
                $customer_address = htmlspecialchars($row['customer_address']);
            } else {
                // No order found
                $_SESSION['update'] = "<div class='error'>Order not found.</div>";
                header('location:'.SITEURL.'admin/manage-order.php');
                exit();
            }
        } else {
            // Redirect if no ID
            header('location:'.SITEURL.'admin/manage-order.php');
            exit();
        }
        ?>
        
        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Food Name</td>
                    <td><b><?php echo $food; ?></b></td>
                </tr>
                <tr>
                    <td>Price</td>
                    <td>$<?php echo $price; ?></td>
                </tr>
                <tr>
                    <td>Quantity</td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty; ?>" min="1" required>
                    </td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status" required>
                            <option value="Ordered" <?php echo ($status == "Ordered") ? "selected" : ""; ?>>Ordered</option>
                            <option value="On Delivery" <?php echo ($status == "On Delivery") ? "selected" : ""; ?>>On Delivery</option>
                            <option value="Delivered" <?php echo ($status == "Delivered") ? "selected" : ""; ?>>Delivered</option>
                            <option value="Cancelled" <?php echo ($status == "Cancelled") ? "selected" : ""; ?>>Cancelled</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Customer Name</td>
                    <td>
                        <input type="text" name="customer_name" value="<?php echo $customer_name; ?>" required>
                    </td>
                </tr>
                <tr>
                    <td>Customer Contact</td>
                    <td>
                        <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>" required>
                    </td>
                </tr>
                <tr>
                    <td>Customer Email</td>
                    <td>
                        <input type="email" name="customer_email" value="<?php echo $customer_email; ?>" required>
                    </td>
                </tr>
                <tr>
                    <td>Customer Address</td>
                    <td>
                        <textarea name="customer_address" cols="30" rows="5" required><?php echo $customer_address; ?></textarea>

</td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="price" value="<?php echo $price; ?>">
                        <input type="submit" name="submit" value="Update Order" class="btn-secondary">
                        <a href="<?php echo SITEURL; ?>admin/manage-order.php" class="btn-danger">Cancel</a>
                    </td>
                </tr>
            </table>
        </form>

        <?php
        // Process form submission
        if (isset($_POST['submit'])) {
            // Get form data
            $id = $_POST['id'];
            $price = $_POST['price'];
            $qty = $_POST['qty'];
            $total = $price * $qty;
            $status = $_POST['status'];
            $customer_name = $_POST['customer_name'];
            $customer_contact = $_POST['customer_contact'];
            $customer_email = $_POST['customer_email'];
            $customer_address = $_POST['customer_address'];

            // Prepare update statement
            $sql = "UPDATE tb_order SET 
                    qty = ?,
                    total = ?,
                    status = ?,
                    customer_name = ?,
                    customer_contact = ?,
                    customer_email = ?,
                    customer_address = ?
                    WHERE id = ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ddsssssi", $qty, $total, $status, $customer_name, $customer_contact, $customer_email, $customer_address, $id);
            
            if ($stmt->execute()) {
                // Update successful
                $_SESSION['update'] = "<div class='success'>Order updated successfully.</div>";
                header('location:'.SITEURL.'admin/manage-order.php');
                exit();
            } else {
                // Update failed
                $_SESSION['update'] = "<div class='error'>Failed to update order.</div>";
                header('location:'.SITEURL.'admin/manage-order.php');
                exit();
            }
        }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>