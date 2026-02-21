<?php include('partials-front/menu.php'); ?>

<!-- Overview of the Restaurant -->
<section class="overview text-center">
    <div class="container">
        <h2><u>Welcome to Our Restaurant</u></h2>
        <h4>Relax in our comfortable ambiance and enjoy top-notch service from our friendly staff. We're dedicated to making your dining experience memorable.</h4>
        <br><br><br>
    </div>
</section>

<!-- fOOD SEARCH Section Starts Here -->
<section class="food-search text-center">
    <div class="container">
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search Here" required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
<!-- fOOD sEARCH Section Ends Here -->

<!-- Categories Section Starts Here -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>

        <?php
        $sql = "SELECT * FROM tbl_category WHERE active='Yes' LIMIT 4";
        $res = mysqli_query($conn, $sql);

        if ($res) {
            $count = mysqli_num_rows($res);

            if ($count > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $image_name = $row['image_name'];
                    ?>

                    <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
                        <div class="box-3 float-container">
                            <?php
                            if (empty($image_name)) {
                                echo "<div class='error'>Image Not Available</div>";
                            } else {
                                ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>"
                                     alt="<?php echo $title; ?>" height="200px" class="img-responsive img-curve">
                                <?php
                            }
                            ?>

                            <h3 class="float-text text-white"><?php echo $title; ?></h3>
                        </div>
                    </a>

                    <?php
                }
            } else {
                echo "<div class='error'>No Categories Available.</div>";
            }
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>
<!-- Categories Section Ends Here -->

<div class="location" style="background-color: #f4f4f4; padding: 20px; border-radius: 10px; text-align: center;">
    <h2 style="font-size: 24px; color: #333; text-transform: uppercase;">Locations</h2>
    <p style="font-size: 16px; color: #555;">
        <strong style="font-style: italic; text-decoration: underline;">We have three convenient locations to serve you:</strong>
    </p>
    <ul style="list-style-type: disc; padding-left: 20px;">
        <li style="font-size: 16px; color: #555; margin: 8px 0;">Colombo - No 104, Galle Road, Colombo 04.</li>
        <li style="font-size: 16px; color: #555; margin: 8px 0;">Panadura - No 25, Horana Road, Panadura.</li>
        <li style="font-size: 16px; color: #555; margin: 8px 0;">Kalutara - No 01, Galle Road, Kalutara South, Kalutara.</li>
    </ul>
</div>

<?php include('partials-front/footer.php'); ?>
