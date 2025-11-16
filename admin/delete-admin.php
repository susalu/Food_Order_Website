<?php
// Include constants.php file here
include('../config/constants.php');

// 1. Get the ID of Admin to be deleted
$id = $_GET['id'];

// 2. Create SQL query to delete admin
$sql = "DELETE FROM tbl_admin WHERE id=$id";

// Execute the query
$res = mysqli_query($conn, $sql);

// Check whether the query executed successfully or not
if($res == true) {
    // Query Executed Successfully and Admin Deleted
    $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully</div>";
    // 3. Redirect to Manage Admin page

    header('location:'.SITEURL.'admin/manage-admin.php');

} else {
    // Failed to delete Admin
    $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin</div>";
    // 3. Redirect to Manage Admin page

    header('location:'.SITEURL.'admin/manage-admin.php');

}

?>