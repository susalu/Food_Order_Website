<?php include('partials/menu.php'); ?>
<div class="main-content">
    <div class="wrapper">
        <h1>update Admin</h1>
        <br><br>
        <?php
        //1.get the Id of selected Admin
        $id = $_GET['id'];
        //crate SQL query to get the details
        $sql = "SELECT * FROM tbl_admin WHERE id=$id";
        //Execute the query
        $res = mysqli_query($conn, $sql);
        //check whether the query is executed or not 
        if ($res == true) {
            //check whether the data is available or not 
            $count = mysqli_num_rows($res);
            //check whether we have admin data or not 
            if ($count == 1) {
                //Get the details
                // echo"Admin Available ";
                $row = mysqli_fetch_assoc($res);
                $full_name = $row['full_name'];
                $username = $row["username"];


            } else {
                //redirect to manage Admin page
                header('location:' . SITEURL . 'admin/manage-admin.php');
            }
        }
        ?>
        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="full_name" value="<?php echo $full_name; ?>">
                    </td>
                </tr>
                <tr>
                    <td>username: </td>
                    <td>
                        <input type="text" name="username" value="<?php echo $username; ?>">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="update Admin" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
<?php
//check whether the submit Button is clicked or not 
if (isset($_POST['submit'])) {
    // echo "Button clicked";
    //Get all the values from to update
    $id = $_POST['id'];
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
//crate a sql Query to update Admin 
$sql="UPDATE tbl_admin SET 
full_name='$full_name',
username='$username'
WHERE id='$id'
";
//Execute the Query 
$res=mysqli_query($conn,$sql);
//check whether the query executed succesfilly or not
if($res==true)
{
    //Query Executed and Admin update
    $_SESSION['update'] = "<div class='success'>Admin Update Successfully</div>";
    // 3. Redirect to Manage Admin page

    header('location:'.SITEURL.'admin/manage-admin.php');
}
else{
     // Failed to update Admin
     $_SESSION['update'] = "<div class='error'>Failed to Update Admin</div>";
     // 3. Redirect to Manage Admin page
 
     header('location:'.SITEURL.'admin/manage-admin.php');
}
}
?>
<?php include('partials/footer.php'); ?>