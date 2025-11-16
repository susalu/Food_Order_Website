<?php include('partials/menu.php'); ?>
<div class="main-content">
    <div class="wrapper">
        <h1>Add Catagory</h1>
        <br><br>
        <?php
        if (isset($_SESSION['add'])) {
            echo $_SESSION['add'];
            unset($_SESSION['add']);
        }
        if (isset($_SESSION['upload'])) {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);
        }
        ?>
        <br><br>
        <!-- Add Catagory Form starts -->
        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl_30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Catagory Title">
                    </td>
                </tr>

                <tr>
                    <td>Feature: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes">Yes
                        <input type="radio" name="featured" value="No">No

                    </td>
                </tr>
                <tr>
                    <td>select image:</td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>
                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes">Yes
                        <input type="radio" name="active" value="No">No
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Catagory" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <!-- Add Catagory Form ends -->
        <?php
        //check ehether the image is selected or not and set the value for image name accordingly
        // print_r($_FILES['image']);
        // die();//Break the code Hear
        if (isset($_FILES['image']['name'])) {
            //uplode the image
            //To upload image name,source path and destination path
            $image_name = $_FILES['image']['name'];
            //uploade the image if the imae is selected 
            if ($image_name != "") 
            {


                //Auto Rename our umage
                //Get the extension of our image(jpg,png,gif,etc)e.g. "special .food1."
                $ext = end(explode('.', $image_name));
                //Rename the image
                $image_name = "Food_catagory_" . rand(000, 999) . '.' . $ext;//eg.food _catagory_834.
        
                $source_path = $_FILES['image']['tmp_name'];
                $destination_path = "../images/category/" . $image_name;
                //finaly upload the image
                $upload = move_uploaded_file($source_path, $destination_path);
                //check whether the image is upload or not 
                //and if the image is not upload then we will stop proccess and redirect with error message
                if ($upload == false) {
                    //Set message 
                    $_SESSION['upload'] = "<div class='error'>Failed to upload Image.</div>";
                    //Redirect to Add catagory page
                    header('location: ' . SITEURL . 'admin/add-category.php');
                    //stop the process
                    die();
                }
            }
        } else {
            //Don't upload Image and set the image_name value as blanck
            $image_name = "";

        }
        // 2. Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check whether the submit Button is clicked or Not 
        if (isset($_POST['submit'])) {
            // 1. Get the value from category form
            $title = mysqli_real_escape_string($conn, $_POST['title']);
            $image_name = mysqli_real_escape_string($conn, $_POST['image']);

            // For Radio input, check whether the button is selected or not 
            $featured = isset($_POST['featured']) ? mysqli_real_escape_string($conn, $_POST['featured']) : "No";
            $active = isset($_POST['active']) ? mysqli_real_escape_string($conn, $_POST['active']) : "No";

            // Create SQL query to insert category into database
            $sql = "INSERT INTO tbl_category SET
            title='$title',
            featured='$featured',
            active='$active'";

            // Execute the query
            $res = mysqli_query($conn, $sql);

            // Check whether the query executed
            if ($res) {
                $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";
                header('Location: ' . SITEURL . 'admin/manage-category.php');
                exit();
            } else {
                $_SESSION['add'] = "<div class='error'>Failed to Add Category. Error: " . mysqli_error($conn) . "</div>";
                header('Location: ' . SITEURL . 'admin/add-category.php');
                exit();
            }
        } else {
            // Form wasn't submitted - you might want to handle this case
            // For example, display the form or redirect
            echo "Please submit the form.";
        }
        ?>


    </div>
</div>
<?php include('partials/footer.php'); ?>