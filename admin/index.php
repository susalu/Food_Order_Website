<?php include('partials/menu.php'); ?>
<!-- Main Content Section Starts -->
<div class="main-content">
    <div class="wrapper">
        <h1>DASHBOARD</h1>
        <br><br>
        <?php
        if (isset($_SESSION['login'])) {
            echo $_SESSION['login'];
            unset($_SESSION['login']);
        }
        ?>
        <br><br>

        <div class="col-4 text-center">
            <?php
            // SQL Query for categories
            $sql = "SELECT * FROM tbl_category";
            // Execute query
            $res = mysqli_query($conn, $sql);
            // Count rows
            $count = mysqli_num_rows($res);
            ?>
            <h1><?php echo $count; ?></h1>
            <br>
            Categories
        </div>

        <div class="col-4 text-center">
            <?php
            // SQL Query for foods
            $sql2 = "SELECT * FROM tbl_food";  // Changed from tbl_category to tbl_food
            // Execute query
            $res2 = mysqli_query($conn, $sql2);
            // Count rows
            $count2 = mysqli_num_rows($res2);
            ?>
            <h1><?php echo $count2; ?></h1>
            <br>
            Foods
        </div>

        <div class="col-4 text-center">
            <?php
            // SQL Query for total orders
            $sql3 = "SELECT * FROM tb_order";  // Changed from tbl_category to tbl_order
            // Execute query
            $res3 = mysqli_query($conn, $sql3);
            // Count rows
            $count3 = mysqli_num_rows($res3);
            ?>
            <h1><?php echo $count3; ?></h1>
            <br>
            Total Orders
        </div>

        <div class="col-4 text-center">
            <?php 
            // SQL query to get total revenue
            $sql4 = "SELECT SUM(total) AS Total FROM tb_order WHERE status='Delivered'";  // Fixed typo in 'Delivered'
            // Execute the query
            $res4 = mysqli_query($conn, $sql4);
            // Get the value
            $row4 = mysqli_fetch_assoc($res4);
            // Get the total revenue
            $total_revenue = $row4['Total'];
            // Display 0 if no revenue
            $total_revenue = $total_revenue ? $total_revenue : 0;
            ?>
            <h1>$<?php echo number_format($total_revenue, 2); ?></h1>  <!-- Added number formatting -->
            <br>
            Revenue Generated
        </div>

        <div class="clearfix"></div>
    </div>
</div>
<!-- Main Content Section Ends -->
<?php include('partials/footer.php'); ?>