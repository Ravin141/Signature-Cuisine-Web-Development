<?php
    // Include the necessary files
    include('../config/constants.php');
    
    // Check if the ID parameter is provided in the URL
    if (isset($_GET['id'])) {
        // Get the ID of the category to be deleted
        $id = $_GET['id'];
        
        // Create SQL query to delete the category
        $sql = "DELETE FROM tbl_category WHERE id = $id";
        
        // Execute the query
        $res = mysqli_query($conn, $sql);
        
        // Check if the category was deleted successfully
        if ($res) {
            // Category deleted successfully
            $_SESSION['delete'] = "Category Deleted Successfully";
        } else {
            // Failed to delete category
            $_SESSION['delete'] = "Failed to Delete Category. Try Again.";
        }
        
        // Redirect back to the "Manage Category" page
        header('location:'.SITEURL.'admin/manage-category.php');
    } else {
        // If the ID parameter is not provided, redirect to the "Manage Category" page
        header('location:'.SITEURL.'admin/manage-category.php');
    }
?>
