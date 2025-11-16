<?php include('partials/menu.php');?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>
        <br><br>
        <?php 
        if(isset($_SESSION['add']))//Checking Wheather the session Messesion is  set or not
        {
            echo $_SESSION['add'];//Displaying Session Message
            unset($_SESSION['add']);//Removing Session Messege
        }
        ?>
        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name:</td>
                    <td><input type="text" name="full_name" placeholder="Enter Your Name"></td>
                   
                </tr>
                <tr>
                    <td>Username:</td>
                    <td><input type="text" name="username" placeholder="your username"></td>
                </tr>
                <tr>
                    <td>password:</td>
                    <td><input type="password" name="password" placeholder="your pasword"></td>
                </tr>
                <tr>
                    <td cospan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php include('partials/footer.php');?>

<?php
// process the value from forms and save it in data base
// check whether the submit button is clicked or not
if(isset($_POST['submit']))
{
    //Button Clicked
    $full_name=$_POST['full_name'];
    $username=$_POST['username'];
    $password=md5($_POST['password']); //password Encryption With MDS
    // 2.sql query to save the data into database
    $sql="INSERT INTO tbl_admin values
    full_name='$full_name';
    username='$username';
    password='$password'
    ";
    $sql="INSERT INTO `tbl_admin`( `full_name`, `username`, `password`) VALUES ('$full_name','$username', '$password');";
    //3.eXECUTING QUERY and saving data into data base
    // echo $sql;
    $res = mysqli_query($conn,$sql) or die(mysqli_error());
    // 4.check whether the query and saving Data in to DAta base
    if($res==TRUE)
    {
        // Data Inserted 
        // echo "Data Inserted";
        $_SESSION['add']="Admin Added Succesfully";
        //Redirect  page to manage admin
        header("location:".SITEURL.'admin/manage-admin.php');
    }
    else{
        // Failed to Insert Data
        // echo "failed inserted to data";
        $_SESSION['add']="failed to Add Admin";
        //Redirect  page to Add admin
        header("location:".SITEURL.'admin/add-admin.php');
    }

}
// else{
//     //Button not clicked 
// }
?>