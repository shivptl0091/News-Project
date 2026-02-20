<?php include 'header.php'; ?>
<div id="main-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <!-- post-container -->
                <div class="post-container">
                    <?php
                    require_once "./config.php";

                    // Validate GET parameter
                    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
                        $post_id = (int)$_GET['id'];
                    } else {
                        die("<h1>d Post ID</h1>");
                    }

                    // Query for single post
                    $sql = "SELECT post.post_id,
               post.title,
               post.description,
               post.post_date,
               category.category_name,
               user.username,
               post.category,
               post.post_img
        FROM post
        LEFT JOIN category ON post.category = category.category_id
        LEFT JOIN user ON post.author = user.user_id
        WHERE post.post_id = {$post_id}";

                    $res = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($res) > 0) {
                        while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                            <div class="post-content single-post">
                                <h3><?php echo $row['title']; ?></h3>
                                <div class="post-information">
                                    <span>
                                        <i class="fa fa-tags" aria-hidden="true"></i>
                                        <a href="category.php?cid=<?php echo $row['category']; ?>">
                                            <?php echo $row['category_name']; ?>
                                        </a>
                                    </span>
                                    <span>
                                        <i class="fa fa-user" aria-hidden="true"></i>

                                        <!-- <a href="author.php?aid=<?php echo $row['author']; ?>"> -->
                                        <?php echo $row['username']; ?>
                                        </a>
                                    </span>
                                    <span>
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        <?php echo $row['post_date']; ?>
                                    </span>
                                </div>
                                <!-- Image path corrected -->
                                <img class="single-feature-image" src="admin/upload/<?php echo $row['post_img']; ?>" alt="<?php echo $row['title']; ?>" />
                                <p class="description">
                                    <?php echo $row['description']; ?>
                                </p>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<h1>No Record Found.</h1>";
                    }
                    ?>
                </div>
                <!-- /post-container -->
            </div>
            <?php include 'sidebar.php'; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>