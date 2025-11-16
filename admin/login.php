<?php include('../config/constants.php'); ?>

<html>
    <head>
        <title>Login - Food order system</title>
        <link rel="stylesheet" href="../css/admin.css">
    </head>
    <body>
        
        <div class="login">
            <h1 class="text-center" >Login</h1>
            <br><br>
            <?php
            if(isset(($_SESSION['login'])))
            {
                echo $_SESSION['login'];
                unset ($_SESSION['login']);
            }
            if(isset( $_SESSION['no-login-message']))
            {
                echo  $_SESSION['no-login-message'];
                unset ($_SESSION['no-login-message']);
            }

            ?>
            <br><br>
            <!-- Login Form Starts Here -->
             <form action="" method="POST" class="text-center" >
                username: <br>
                <input type="text" name="username" placeholder="Enter Username">
                <br><br>
                password: <br>
                <input type="password" name="password" placeholder="Enter password"><br><br>
                <input type="submit" name="submit"  value="login" class="btn-primary" >
                <br><br>

             </form>
            <p class="text-center">Created By- <a href="www.suadfetudin.com">Suad Fetudin</a></p>
        </div>
    </body>
    
</html>
<?php 
//check whether the submit BUtton is cicked or not
if(isset($_POST['submit'])){
    //process for login
    //1.Get the Data from login form
   $username=$_POST['username'];
    $password= md5($_POST['password']);
    //2. sql to check whether the user with user name and password exists or not 
    $sql="SELECT * FROM tbl_admin WHERE username='$username' AND Password='$password'";
    //3.Execute the query
    $res= mysqli_query($conn,$sql);
   //4.count rows checks whether the user exists or not
   $count=mysqli_num_rows($res);
   if($count==1){
    $_SESSION['login']="<div class='success text-center'>Login Successful.</div>";
    $_SESSION['user']= $username;//To check whether the user is logged in or not and logout will unset it
    //Redirect to Home page/Dashboard
    header(header: 'location:' . SITEURL . 'admin/');
   }
else{
    $_SESSION['login']="<div class='error text-center' >user name or password did not match.</div>";
    //Redirect to Home page/Dashboard
    header('location:' . SITEURL . 'admin/login.php');
}
    


}

?>