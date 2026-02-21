<?php

    //include constants.php file 
    include('../config/constants.php');

    //1. get the id of admin to delete
    $id = $_GET['id'];

    //2. craete sql query to delete admin
    $sql = "DELETE FROM tbl_admin WHERE id=$id";

    //execute the query
    $res = mysqli_query($conn, $sql);

    //check whether the query executed sucessfully 
    if($res==true)
    {

        //query execited succesfully and admin deleted
        $_SESSION['delete'] = "Admin Deleted Successfully";


        header('location:'.SITEURL.'admin/manage-admin.php');
    }
    else
    {
        //Failed to delete admin


        $_SESSION['delete'] = "Failed to Delete Admin. Try Again.";
        header('location:'.SITEURL.'admin/manage-admin.php');
    }    

?>