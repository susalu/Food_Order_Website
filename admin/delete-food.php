<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include constants and database connection
include('../config/constants.php');
include('../config/db_connect.php');

// Check if id and image_name are set
if(isset($_GET['id']) && isset($_GET['image_name'])) {
    // Sanitize inputs
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $image_name = mysqli_real_escape_string($conn, $_GET['image_name']);

    try {
        // 1. Remove the image file if it exists
        if($image_name != "") {
            $image_path = "../images/food/".$image_name;
            
            // Check if file exists before trying to delete
            if(file_exists($image_path)) {
                if(!unlink($image_path)) {
                    throw new Exception("Failed to delete image file.");
                }
            }
        }

        // 2. Delete from database
        $sql = "DELETE FROM tbl_food WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if(!mysqli_stmt_execute($stmt)) {
            throw new Exception("Database delete failed: ".mysqli_error($conn));
        }

        // Success
        $_SESSION['delete'] = "<div class='success'>Food deleted successfully.</div>";
        
    } catch (Exception $e) {
        // Error handling
        $_SESSION['delete'] = "<div class='error'>Failed to delete food. Error: ".$e->getMessage()."</div>";
    }
    
    // Close statement if it exists
    if(isset($stmt)) {
        mysqli_stmt_close($stmt);
    }
} else {
    // Parameters not set
    $_SESSION['delete'] = "<div class='error'>Invalid request parameters.</div>";
}

// Redirect back to manage food page
header("Location: ".SITEURL."admin/manage-food.php");
exit();
?>