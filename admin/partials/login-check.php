<?php 
//Authorization -Access control 
//check whether the user is loggedin or not
if(!isset($_SESSION['user']))//IF user session is not set
{
    //user is not logged in 
    //Redirect to login page with message
    $_SESSION['no-login-message']="<div class='error text-center'>please login to access Admin pannel.</div>";
    //Redirectin to log in page 
    header(header: 'location:' . SITEURL . 'admin/login.php');

}
?>