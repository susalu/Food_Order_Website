<?php include('partials/menu.php'); ?>
<div class="main-content">
    <div class="wrapper">
        <h1>Change password</h1>
        <br><br>
        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
        }
        ?>
        <form action="" method="POST">
            <table class="tbl_30">
                <tr>
                    <td>current password: </td>
                    <td><input type="password" name="current_password" placeholder="current password"></td>
                </tr>
                <tr>
                    <td>New password: </td>
                    <td><input type="password" name="new_password" placeholder="NAme password"></td>
                </tr>
                <tr>
                    <td>confirm password: </td>
                    <td><input type="password" name="confirm_password" placeholder="confirm password"></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" placeholder="change password" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>
<?php
//check whether the submit button is clicked or Not
if (isset($_POST['submit'])) {
    //echo "clicked";
    //1.get the data from Form
    $id = $_POST['id'];
    $current_password = md5($_POST['current_password']);
    $new_password = md5($_POST['new_password']);
    $confirm_password = md5($_POST['confirm_password']);

    //2.check whethe the user with current ID and Current password Exists or not
    $sql = "SELECT *FROM tbl_admin WHERE id=$id AND password='$current_password'";
    //Execute the query 
    $res = mysqli_query($conn, $sql);
    if ($res == true) {
        //check whether data is available or not 
        $count = mysqli_num_rows($res);
        if ($count == 1) {
            //user Exusts and Password can be changed
            // echo "User found";
            //Check whether the new password and confirm mach or not
            if ($new_password == $confirm_password) {
                //update the password
                $sql2 = "UPDATE tbl_admin SET 
                password='$new_password'
                WHERE id=$id
                ";
                //Execute the query
                $res2 = mysqli_query($conn, $sql2);
                //check whether the query  executed or not
                if ($res2 == true) {
                    //Display Succes Message
                    //Redirect to Manage Admin page with success Message
                    $_SESSION['change-pwd'] = "<div class='success'>password changed successfuly.</div>";
                    //Redirect the user
                    header('location:' . SITEURL . 'admin/manage-admin.php');
                } else {
                    //Redirect to Manage Admin page with error Message

                    $_SESSION['change-pwd'] = "<div class='error'>Faied to change Password.</div>";
                    //Redirect the user
                    header('location:' . SITEURL . 'admin/manage-admin.php');
                }

            } else {
                //redirect to manage admin page with Error Message

                $_SESSION['pwd-not-match'] = "<div class='error'>password dis not mach..</div>";
                //Redirect the user
                header('location:' . SITEURL . 'admin/manage-admin.php');
            }
        } else {
            //user Does not Exists set message and Redirect
            $_SESSION['user-not-found'] = "<div class='error'>User Not Found.</div>";
            //Redirect the user
            header('location:' . SITEURL . 'admin/manage-admin.php');

        }
    }
    //3.check whwther the new password and confirm password Mach or not 
    //4. change pasword if all above is true
}

?>
<?php include('partials/footer.php'); ?>