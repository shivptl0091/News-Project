<?php include "header.php";

if (isset($_POST['submit'])) {
    require_once "./config.php";

    $post_id    = $_POST['post_id'];
    $post_title = $_POST['post_title'];
    $postdesc   = $_POST['postdesc'];
    $category   = $_POST['category'];

    $sql = "UPDATE post 
            SET title = '{$post_title}', description = '{$postdesc}', category = '{$category}' 
            WHERE post_id = '{$post_id}'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ./post.php");
        exit;
    }
}
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Update Post</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <?php
                require_once "config.php";
                $post_id = $_GET['id'];

                $sql = "SELECT post.post_id, post.title, post.description,post.post_date,post.post_img,category.category_id,category.category_name,user.username ,post.category
                        FROM post 
                        LEFT JOIN category ON post.category = category.category_id
                        LEFT JOIN user ON post.author = user.user_id
                        WHERE post.post_id = {$post_id}";

                $res = mysqli_query($conn, $sql);

                if (mysqli_num_rows($res)) {
                    while ($row = mysqli_fetch_assoc($res)) {
                ?>
                        <!-- Form for show edit-->
                        <form action="save-update-post.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                            <div class="form-group">
                            <input type="hidden" name="post_id" value="<?php echo $row['post_id']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="post_title" class="form-control" value="<?php echo $row['title']; ?>">
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="postdesc" class="form-control" required rows="5"><?php echo $row['description']; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <select class="form-control" name="category">
                                    <option disabled>Select Category</option>
                                    <?php
                                    $sql1 = "SELECT * FROM category";
                                    $res1 = mysqli_query($conn, $sql1);
                                    if (mysqli_num_rows($res1) > 0) {
                                        while ($cat_row = mysqli_fetch_assoc($res1)) {

                                            if ($row['category'] == $cat_row['category_id']) {
                                                $selected = "selected";
                                            } else {
                                                $selected = "";
                                            }

                                            echo "<option {$selected} value='{$cat_row['category_id']}' {$selected}>{$cat_row['category_name']}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Post image</label>
                                <input type="file" name="new-image">
                                <?php echo $row['post_img']; ?>
                                <img src="upload/<?php echo $row['post_img']; ?>" height="150px">
                                <input type="hidden" name="old-image" value="<?php echo $row['post_img']; ?>">
                                

                            </div>
                            <input type="submit" name="submit" class="btn btn-primary" value="Update" />
                        </form>
                        <!-- Form End -->
                <?php }
                } else {
                    echo "Result not Found";
                } ?>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>




