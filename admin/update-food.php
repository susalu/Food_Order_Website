<?php include('partials/menu.php'); ?>
<?php
// Check whether id is set or not
if (isset($_GET['id'])) {
    // Get all the Details
    $id = $_GET['id'];
    // SQL query to Get the Selected Food
    $sql2 = "SELECT * FROM tbl_food WHERE id=$id";
    // Execute the query
    $res2 = mysqli_query($conn, $sql2);
    
    // Check if food exists
    if(mysqli_num_rows($res2) == 1) {
        $row2 = mysqli_fetch_assoc($res2);
        $title = $row2['title'];
        $description = $row2['description'];
        $price = $row2['price'];
        $current_image = $row2['image_name'];
        $current_category = $row2['category_id'];
        $featured = $row2['featured'];
        $active = $row2['active'];
    } else {
        // Food not found, redirect
        $_SESSION['update'] = "<div class='error'>Food not found.</div>";
        header('location:'.SITEURL.'admin/manage-food.php');
        die();
    }
} else {
    // ID not set, redirect
    header('location:'.SITEURL.'admin/manage-food.php');
    die();
}
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br><br>
        
        <?php 
        if(isset($_SESSION['upload'])) {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        if(isset($_SESSION['remove-failed'])) {
            echo $_SESSION['remove-failed'];
            unset($_SESSION['remove-failed']);
        }
        ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td>
                        <textarea name="description" cols="30" rows="5"><?php echo htmlspecialchars($description); ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td>
                        <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Current Image:</td>
                    <td>
                        <?php if($current_image != ""): ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $current_image; ?>" width="150px">
                        <?php else: ?>
                            <div class='error'>Image not Available.</div>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <td>Select New Image:</td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>
                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category">
                            <?php
                            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                            $res = mysqli_query($conn, $sql);
                            
                            if(mysqli_num_rows($res) > 0) {
                                while($row = mysqli_fetch_assoc($res)) {
                                    $selected = ($current_category == $row['id']) ? "selected" : "";
                                    echo "<option $selected value='{$row['id']}'>{$row['title']}</option>";
                                }
                            } else {
                                echo "<option value='0'>No Categories Available</option>";

}
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Featured:</td>
                    <td>
                        <input <?php echo ($featured == "Yes") ? "checked" : ""; ?> type="radio" name="featured" value="Yes"> Yes
                        <input <?php echo ($featured == "No") ? "checked" : ""; ?> type="radio" name="featured" value="No"> No
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <input <?php echo ($active == "Yes") ? "checked" : ""; ?> type="radio" name="active" value="Yes"> Yes
                        <input <?php echo ($active == "No") ? "checked" : ""; ?> type="radio" name="active" value="No"> No
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                        <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if(isset($_POST['submit'])) {
            // Get form data
            $id = $_POST['id'];
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $description = mysqli_real_escape_string($conn, $_POST['description']);
            $price = mysqli_real_escape_string($conn, $_POST['price']);
            $current_image = $_POST['current_image'];
            $category = mysqli_real_escape_string($conn, $_POST['category']);
            $featured = $_POST['featured'];
            $active = $_POST['active'];
            
            // Handle image upload
            if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                $image_name = $_FILES['image']['name'];
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                $image_name = "Food-Name-" . rand(0000, 9999) . '.' . $ext;
                $src_path = $_FILES['image']['tmp_name'];
                $dest_path = "../images/food/".$image_name;
                
                // Upload image
                $upload = move_uploaded_file($src_path, $dest_path);
                
                if(!$upload) {
                    $_SESSION['upload'] = "<div class='error'>Failed to upload image.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                    die();
                }
                
                // Remove old image if exists
                if($current_image != "") {
                    $remove_path = "../images/food/".$current_image;
                    if(file_exists($remove_path)) {
                        $remove = unlink($remove_path);
                        if(!$remove) {
                            $_SESSION['remove-failed'] = "<div class='error'>Failed to remove current image.</div>";
                            header('location:'.SITEURL.'admin/manage-food.php');
                            die();
                        }
                    }
                }
            } else {
                $image_name = $current_image;
            }
            
            // Update database
            $sql3 = "UPDATE tbl_food SET
                    title = '$title',
                    description = '$description',
                    price = $price,
                    image_name = '$image_name',
                    category_id = '$category',
                    featured = '$featured',
                    active = '$active'

                    WHERE id = $id";
            
            $res3 = mysqli_query($conn, $sql3);
            
            if($res3) {
                $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
            } else {
                $_SESSION['update'] = "<div class='error'>Failed to update food.</div>";
            }
            
            header('location:'.SITEURL.'admin/manage-food.php');
        }
        ?>
    </div>
</div>
<?php include('partials/footer.php'); ?>