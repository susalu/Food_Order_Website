<?php include('partials/menu.php'); ?>

<!-- Main Content Section Starts -->
<div class="main-content">
    <div class="wrapper">
        <h1>Manage Admin</h1>
        <br><br>
        <?php
        if (isset($_SESSION['add'])) {
            echo $_SESSION['add'];//Displaying Session Message
            unset($_SESSION['add']);//Removing Session Messege
        
        }
        if (isset($_SESSION['delete'])) {
            echo $_SESSION['delete'];//Displaying Session Message
            unset($_SESSION['delete']);//Removing Session Messege
        
        }
        if (isset($_SESSION['update'])) {
            echo $_SESSION['update'];//Displaying Session Message
            unset($_SESSION['update']);//Removing Session Messege
        
        }
        if (isset($_SESSION['user-not-found'])) {
            echo $_SESSION['user-not-found'];//Displaying Session Message
            unset($_SESSION['user-not-found']);//Removing Session Messege
        
        }
        if (isset($_SESSION['pwd-not-match'])) {
            echo $_SESSION['pwd-not-match'];//Displaying Session Message
            unset($_SESSION['pwd-not-match']);//Removing Session Messege
        
        }
        if (isset($_SESSION['change-pwd'])) {
            echo $_SESSION['change-pwd'];//Displaying Session Message
            unset($_SESSION['change-pwd']);//Removing Session Messege
        
        }
        ?>
        <br><br><br>
        <!-- Button to Add Admin -->
        <a href="add-admin.php" class="btn-primary">Add Admin</a>
        <br><br><br>


        <table class="tbl-full">
            <tr>
                <th>S.N</th>
                <th>Full NAme</th>
                <th>User Name</th>
                <th>Actions</th>
            </tr>

            <?php
            //Query to Get all admin 
            $sql = "SELECT* FROM tbl_admin";
            //Execute the Query 
            $res = mysqli_query($conn, $sql);
            //check whether the Query is executed or not 
            if ($res == TRUE) {
                //Count Rows to Check whether we have data in database or not 
                $count = mysqli_num_rows($res);
                $sn = 1;//create a variable and Assign the value 
                //check the num of rows
                if ($count > 0) {


                    //We have data in database
                    while ($rows = mysqli_fetch_assoc($res)) {

                        //using while loop to get all the data from database
//And while loop will run as long as we have data in database
            
                        //Get individual Data
                        $id = $rows['id'];
                        $full_name = $rows['full_name'];
                        $username = $rows['username'];
                        //Display the values in our Table
                        ?>
                        <tr>
                            <td><?php echo $sn++; ?></td>
                            <td><?php echo $full_name; ?> </td>
                            <td><?php echo $username; ?> </td>
                            <td>
                                <a href="<?php echo SITEURL; ?>admin/update-password.php?id=<?php echo $id; ?>" class="btn-primary">Chenge password</a>
                                <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>"class="btn-secondary">Update admin</a>      
                                <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>"class="btn-danger">Delate admin</a>
                                 
                            </td>
                        </tr>
                        <?php
                    }

                } else {
                    //we Do not have data in database
                }
            }

            ?>

        </table>

    </div>

</div>
<!-- Main content Section Ends -->
<?php include('partials/footer.php'); ?>