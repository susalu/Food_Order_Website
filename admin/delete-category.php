<?php
//Include constants file
include('../config/constants.php');
// echo "delated";
//check whether the id and  image_name value is set or not
if(isset($_GET['id'])AND isset($_GET['image_name']))
{
    //Get the value and delate
    // echo "Get value and Delate";
    $id=$_GET['id'];
    $image_name=$_GET['image_name'];

    //Remove the physical image file is available
    if($image_name!="")
    {
        //image is Available. so remove it
        $path="../images/category/".$image_name;
        //remove the image
        $remove=unlink($path);
        //if failed to remove image then add an error message and stop the process
        if($remove==false)
        {
            //set the session message 
            $_SESSION['remove']="<div class='error' > Failed to Remove catagory Image.</div>";
            //redirect to manage catagory page
            header('location:'.SITEURL.'admin/manage-category.php');

            //stop the process
            die();
        }
    }
    //Delate data from data base
    //sql query to delate Data from data base
    $sql ="DELETE FROM tbl_category WHERE id=$id";
    //Execute the query
    $res=mysqli_query($conn,$sql);
    //check whether the data is delated from datas base or not
    if($res==true)
    {
        //set success Message and redirect 
        $_SESSION['delete']="<div class='success'>category Delated successfully.</div>";
        //Redirect to manage catagory
        header('location:'.SITEURL.'admin/manage-category.php');

    }
    else{
          //set success Message and redirect 
          $_SESSION['delete']="<div class='error'>failed to Delate catagory.</div>";
          //Redirect to manage catagory
          header('location:'.SITEURL.'admin/manage-category.php');
    }

    //Redirect to Manage catagory page with message
}
else{
    //redirect to manage catagry page
    header('location:'.SITEURL.'admin/manage-category.php');
}

?>