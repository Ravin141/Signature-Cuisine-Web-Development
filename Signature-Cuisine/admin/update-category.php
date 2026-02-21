<?php
include('partials/menu.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Get the category information from the database
    $sql = "SELECT * FROM tbl_category WHERE id = $id";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    if ($count == 1) {
        $row = mysqli_fetch_assoc($res);
        $title = $row['title'];
        $image_name = $row['image_name'];
        $featured = $row['featured'];
        $active = $row['active'];
    } else {
        // Redirect to manage category page with an error message
        $_SESSION['no-category-found'] = "<div class='error'>Category not found.</div>";
        header('location:' . SITEURL . 'admin/manage-category.php');
    }
} else {
    // Redirect to manage category page
    header('location:' . SITEURL . 'admin/manage-category.php');
}
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>
        <br /><br /><br />

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" value="<?php echo $title; ?>" />
                    </td>
                </tr>

                <tr>
                    <td>Current Image: </td>
                    <td>
                        <?php
                        if ($image_name != "") {
                            ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" width="100px" />
                            <br />
                            <input type="hidden" name="current_image" value="<?php echo $image_name; ?>" />
                            <?php
                        } else {
                            echo "<div class='error'>Image not Added.</div>";
                        }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>New Image: </td>
                    <td>
                        <input type="file" name="image" />
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input <?php if ($featured == "Yes") { echo "checked"; } ?> type="radio" name="featured" value="Yes" /> Yes
                        <input <?php if ($featured == "No") { echo "checked"; } ?> type="radio" name="featured" value="No" /> No
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input <?php if ($active == "Yes") { echo "checked"; } ?> type="radio" name="active" value="Yes" /> Yes
                        <input <?php if ($active == "No") { echo "checked"; } ?> type="radio" name="active" value="No" /> No
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>" />
                        <input type="hidden" name="current_image" value="<?php echo $image_name; ?>" />
                        <input type="submit" name="submit" value="Update Category" class="btn-secondary" />
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php
include('partials/footer.php');

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $featured = $_POST['featured'];
    $active = $_POST['active'];
    $current_image = $_POST['current_image'];

    if (isset($_FILES['image']['name'])) {
        // New image was selected
        $image_name = $_FILES['image']['name'];
        if ($image_name != "") {
            // Upload the new image
            $source_path = $_FILES['image']['tmp_name'];
            $destination_path = "../images/category/" . $image_name;
            $upload = move_uploaded_file($source_path, $destination_path);

            if (!$upload) {
                $_SESSION['upload'] = "<div class='error'>Failed to upload the image.</div>";
                header('location:' . SITEURL . 'admin/manage-category.php');
                exit();
            }

            // Remove the old image if a new one was uploaded
            if ($current_image != "") {
                $remove_path = "../images/category/" . $current_image;
                $remove = unlink($remove_path);

                if (!$remove) {
                    $_SESSION['remove-failed'] = "<div class='error'>Failed to remove the old image.</div>";
                    header('location:' . SITEURL . 'admin/manage-category.php');
                    exit();
                }
            }
        } else {
            // No new image was selected
            $image_name = $current_image;
        }
    } else {
        // No new image was selected, keep the current image
        $image_name = $current_image;
    }

    // Update the category in the database
    $sql = "UPDATE tbl_category SET
            title = '$title',
            image_name = '$image_name',
            featured = '$featured',
            active = '$active'
            WHERE id = $id";

    $res = mysqli_query($conn, $sql);

    if ($res) {
        $_SESSION['update'] = "<div class='success'>Category updated successfully.</div>";
        header('location:' . SITEURL . 'admin/manage-category.php');
    } else {
        $_SESSION['update'] = "<div class='error'>Failed to update category.</div>";
        header('location:' . SITEURL . 'admin/manage-category.php');
    }
}
?>
