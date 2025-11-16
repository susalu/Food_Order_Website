<?php 
include('partials/menu.php');

// Check whether id is set or not
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Create SQL to get all other details
    $sql = "SELECT * FROM tbl_category WHERE id=$id";
    
    // Execute the query
    $res = mysqli_query($conn, $sql);
    
    // Count the rows to check whether the id is valid or not
    $count = mysqli_num_rows($res);
    
    if($count == 1) {
        // Get all the data
        $row = mysqli_fetch_assoc($res);
        $title = $row['title'];
        $current_image = $row['image_name'];
        $featured = $row['featured'];
        $active = $row['active'];
    } else {
        // Redirect to manage category with session message if ID is not valid
        $_SESSION['no-category-found'] = "<div class='error'>Category not found.</div>";
        header('location:'.SITEURL.'admin/manage-category.php');
        exit(); // Always exit after header redirect
    }
} else {
    // Redirect to manage category page if no ID is provided
    header('location:'.SITEURL.'admin/manage-category.php');
    exit(); // Always exit after header redirect
}
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>
        
        <br><br>
        
        <?php 
        // Display session messages for upload success/failure
        if(isset($_SESSION['upload'])) {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        // Display session messages for remove-failed (if any)
        if(isset($_SESSION['remove-failed'])) {
            echo $_SESSION['remove-failed'];
            unset($_SESSION['remove-failed']);
        }
        ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>">
                    </td>
                </tr>
                
                <tr>
                    <td>Current Image: </td>
                    <td>
                        <?php 
                        if($current_image != "") {
                            // Display the image
                            ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo htmlspecialchars($current_image); ?>" width="150px">
                            <?php
                        } else {
                            // Display message if no image
                            echo "<div class='error'>Image not added.</div>";
                        }
                        ?>
                    </td>
                </tr>
                
                <tr>
                    <td>New Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>
                
                <tr>
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes" <?php echo ($featured == 'Yes') ? 'checked' : ''; ?>> Yes
                        <input type="radio" name="featured" value="No" <?php echo ($featured == 'No') ? 'checked' : ''; ?>> No
                    </td>
                </tr>
                
                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes" <?php echo ($active == 'Yes') ? 'checked' : ''; ?>> Yes
                        <input type="radio" name="active" value="No" <?php echo ($active == 'No') ? 'checked' : ''; ?>> No
                    </td>
                </tr>
                
                <tr>

<td>
                        <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($current_image); ?>">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php 
        // Check whether the submit button is clicked or not
        if(isset($_POST['submit'])) {
            // Get all the values from form
            $id = $_POST['id']; // ID is already sanitized as an integer earlier
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $current_image = $_POST['current_image'];
            $featured = $_POST['featured']; 
            $active = $_POST['active'];     
            
            $image_name = $current_image; // Default to current image if no new one is uploaded

            // 1. Handle image upload if new image is selected
            if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                $image_name_new = $_FILES['image']['name'];
                
                // Check if file is an actual image
                $check = getimagesize($_FILES["image"]["tmp_name"]);
                if($check === false) {
                    $_SESSION['upload'] = "<div class='error'>File is not an image.</div>";
                    header('location:'.SITEURL.'admin/update-category.php?id='.$id);
                    exit();
                }

                // Get the extension of the image
                $ext_array = explode('.', $image_name_new);
                $ext = end($ext_array); // Get the actual extension
                
                // Rename the image to avoid conflicts and make it unique
                $image_name = "Food_Category_".rand(000, 999).'.'.$ext; // Use the new image name
                
                $source_path = $_FILES['image']['tmp_name'];
                $destination_path = "../images/category/".$image_name;
                
                // Upload the image
                $upload = move_uploaded_file($source_path, $destination_path);
                
                // Check whether image is uploaded or not
                if($upload == false) {
                    $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                    header('location:'.SITEURL.'admin/update-category.php?id='.$id);
                    exit();
                }
                
                // Remove the current image if a new one was uploaded and a current one exists
                if($current_image != "") {
                    $remove_path = "../images/category/".$current_image;
                    // Check if the file exists before attempting to unlink
                    if(file_exists($remove_path) && is_file($remove_path)) {
                        $remove = unlink($remove_path);
                        
                        // If failed to remove image
                        if($remove == false) {
                            $_SESSION['remove-failed'] = "<div class='error'>Failed to remove current image.</div>";
                            header('location:'.SITEURL.'admin/update-category.php?id='.$id);
                            exit();
                        }
                    }
                }
            } 
            // If no new image is uploaded, $image_name remains $current_image as initialized.

            // 3. Update the Database
            $sql2 = "UPDATE tbl_category SET
                        title='$title',
                        image_name='$image_name',
                        featured='$featured',
                         active='$active'
                        WHERE id=$id"; // ID is already safe to use here as it came from the GET parameter initially.
            
            // Execute the query
            $res2 = mysqli_query($conn, $sql2);
            
            // 4. Redirect to Manage category with message
            if($res2 == true) {
                // Category updated
                $_SESSION['update'] = "<div class='success'>Category updated successfully.</div>";
                header('location:'.SITEURL.'admin/manage-category.php');
                exit();
            } else {
                // Failed to update category
                $_SESSION['update'] = "<div class='error'>Failed to update category. Query failed: " . mysqli_error($conn) . "</div>"; // Added error debugging
                header('location:'.SITEURL.'admin/manage-category.php');
                exit();
            }
        }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>