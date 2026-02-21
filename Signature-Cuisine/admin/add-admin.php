<?php include('partials/menu.php'); ?>



<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>

        <br><br><br>

        <?php
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];//Displaying session message
                    unset($_SESSION['add']);//Removing session message
                }
            ?>


        <form action="" method="POST">

            <table class="tbl-30">
                <tr>
                    <td>Full Name:<t/d>
                    <td>
                    <input type="text" name="full_name" placeholder="Enter Your Name">
                    </td>
                </tr>

                <tr>
                    <td>Username:<t/d>
                    <td>
                    <input type="text" name="username" placeholder="Enter Your User Name">
                    </td>
                </tr>

                <tr>
                    <td>Password:<t/d>
                    <td>
                    <input type="password" name="password" placeholder="Enter Your Password">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                         <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>




<?php include('partials/footer.php') ?>


<?php
    //process the value from the form and save it in Database

    //Check whether the submit button is clicked

    if(isset($_POST['submit']))
    {
        //Button Clicked
        //echo "Button Clicked";
   
        //1. Get the data from form
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $password = $_POST['password']; //password encrypted with md5

        //2. SQL quary to save date in database
        $sql = "INSERT INTO tbl_admin SET
            full_name='$full_name',
            username='$username',
            password='$password'

        ";
        //3. Executing query and saving data into database
        $res = mysqli_query($conn, $sql) or die(mysqli_error());

        if($res==TRUE)
        {
            //Data inserted
            //echo "Data inserted";
            //create a session variable to display message
            $_SESSION['add'] = "Admin Added Successfully";
            //Redirect page
            header("location:".SITEURL.'admin/manage-admin.php');
        }

        else
        {
            //Failed to insert data
            //echo "Failed to insert data";
             //create a session variable to display message
             $_SESSION['add'] = "Failed to Add Admin";
             //Redirect page
             header("location:".SITEURL.'add/manage-admin.php');
        }


    }

?>