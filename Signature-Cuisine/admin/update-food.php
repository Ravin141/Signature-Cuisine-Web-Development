<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>

        <?php
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            if (isset($_POST['submit'])) {
                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];
                $category_id = $_POST['category'];

                if (isset($_FILES['new_image']['name']) && !empty($_FILES['new_image']['name'])) {
                    $image_name = $_FILES['new_image']['name'];
                    $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                    $image_name = "Food-Name-" . rand(0000, 9999) . "." . $ext;
                    $src = $_FILES['new_image']['tmp_name'];
                    $dst = "../images/food/" . $image_name;
                    $upload = move_uploaded_file($src, $dst);

                    if ($upload == false) {
                        $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                        header('location:' . SITEURL . 'admin/manage-food.php');
                        die();
                    }
                } else {
                    $image_name = "";
                }

                $sql = "UPDATE tbl_food SET
                        title = '$title',
                        description = '$description',
                        price = $price,
                        image_name = '$image_name',
                        featured = '$featured',
                        active = '$active',
                        category_id = '$category_id'
                        WHERE id = $id";

                $res = mysqli_query($conn, $sql);

                if ($res == true) {
                    $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
                    header('location:' . SITEURL . 'admin/manage-food.php');
                } else {
                    $_SESSION['update'] = "<div class='error'>Failed to Update Food.</div>";
                    header('location:' . SITEURL . 'admin/manage-food.php');
                }
            }

            $sql = "SELECT * FROM tbl_food WHERE id = $id";
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);

            if ($count == 1) {
                $row = mysqli_fetch_assoc($res);
                $title = $row['title'];
                $description = $row['description'];
                $price = $row['price'];
                $featured = $row['featured'];
                $active = $row['active'];
                $category_id = $row['category_id'];
            } else {
                $_SESSION['no-food-found'] = "<div class='error'>Food not found.</div>";
                header('location:' . SITEURL . 'admin/manage-food.php');
            }
        } else {
            $_SESSION['food-not-found'] = "<div class='error'>Food ID not set.</div>";
            header('location:' . SITEURL . 'admin/manage-food.php');
        }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" value="<?php echo $title; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Description: </td>
                    <td>
                        <textarea name="description" cols="30" rows="5"><?php echo $description; ?></textarea>
                    </td>
                </tr>
                <tr>
                    <td>Price: </td>
                    <td>
                        <input type="number" name="price" value="<?php echo $price; ?>">
                    </td>
                </tr>
                <tr>
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes" <?php if ($featured == 'Yes') echo "checked"; ?>> Yes
                        <input type="radio" name="featured" value="No" <?php if ($featured == 'No') echo "checked"; ?>> No
                    </td>
                </tr>
                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes" <?php if ($active == 'Yes') echo "checked"; ?>> Yes
                        <input type="radio" name="active" value="No" <?php if ($active == 'No') echo "checked"; ?>> No
                    </td>
                </tr>
                <tr>
                    <td>Category: </td>
                    <td>
                        <select name="category">
                            <?php
                            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                            $res = mysqli_query($conn, $sql);
                            $count = mysqli_num_rows($res);

                            if ($count > 0) {
                                while ($row = mysqli_fetch_assoc($res)) {
                                    $cat_id = $row['id'];
                                    $cat_title = $row['title'];
                                    ?>
                                    <option value="<?php echo $cat_id; ?>" <?php if ($category_id == $cat_id) echo "selected"; ?>>
                                        <?php echo $cat_title; ?>
                                    </option>
                                <?php
                                }
                            } else {
                                echo '<option value="0">No Category Found</option>';
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>New Image: </td>
                    <td>
                        <input type="file" name="new_image">
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php include('partials/footer.php'); ?>
