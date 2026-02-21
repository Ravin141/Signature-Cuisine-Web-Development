<?php include('partials/menu.php'); ?>
    
    <!--Main content selection starts-->
    <div class="main-content">
        <div class="wrapper">

        <br/><br/>
            <h1>Manage Admin</h1>

            <br/><br/>

            <?php
                if(isset($_SESSION['add']))
                {
                    echo $_SESSION['add'];//Displaying session message
                    unset($_SESSION['add']);//Removing session message
                }

                if(isset($_SESSION['delete']))
                {
                    echo $_SESSION['delete'];
                    unset($_SESSION['delete']);
                }

                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }

                if(isset($_SESSION['user-not-found']))
                {
                    echo $_SESSION['user-not-found'];
                    unset($_SESSION['user-not-found']);
                }

                if(isset($_SESSION['pwd-not-match']))
                {
                    echo $_SESSION['pwd-not-match'];
                    unset($_SESSION['pwd-not-match']);
                }




            ?>
            <br> <br> <br>

            <!--Admin add button-->
            <a href="add-admin.php" class="btn-primary">Add Admin</a>

            <br/><br/><br/>

            <table class="tbl-full">
                <tr>
                    <th>S_No</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Actions</th>
                </tr>

                <?php
                    $sql = "SELECT * FROM tbl_admin";
                    $res = mysqli_query($conn, $sql);

                    if($res==TRUE)
                    {
                        $count = mysqli_num_rows($res);

                        $S_No=1;

                        if($count>0)
                        {
                            while($rows=mysqli_fetch_assoc($res))
                            {
                                $id=$rows['id'];
                                $full_name=$rows['full_name'];
                                $username=$rows['username'];

                                ?>

                                <tr>
                                    <td><?php echo $S_No++; ?></td>
                                    <td><?php echo $full_name; ?></td>
                                    <td><?php echo $username; ?></td>
                                    <td>
                                        <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>" class="btn-secondary">Update Admin</a>
                                        <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-dlt">Delete Admin</a>
                                    </td>
                                 </tr>

                                <?php


                            }
                        
                        }
                    else
                    {

                    }
                    }
                ?>



                



            </table>   

        </div>
    </div>
    <!--Main content selection ends-->

    <?php include('partials/footer.php') ?>