<?php include "header.php";

if (isset($_POST['save'])) {
    require_once "./config.php";

    // Form values
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = $_POST['category'];

    $author = 1; 

    $post_img = $_FILES['post_img']['name'];
    $post_img_tmp = $_FILES['post_img']['tmp_name'];
    $target = "upload/" . basename($post_img);

    $sql = "SELECT * FROM post WHERE title = '{$title}'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res)) {
        echo "<script>alert('Already exists')</script>";
    } else {
        if (move_uploaded_file($post_img_tmp, $target)) {
            
            $sql1 = "INSERT INTO post (title, description, category, author, post_img) 
                     VALUES ('{$title}', '{$description}', '{$category}', '{$author}', '{$post_img}')";

            if (mysqli_query($conn, $sql1)) {
                header("Location: ./post.php");
                exit;
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "<script>alert('Image upload failed')</script>";
        }
    }
}
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Add New Post</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <!-- Form -->
                <form action="save-post.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="post_title">Title</label>
                        <input type="text" name="title" class="form-control" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <option disabled selected>Select Category</option>
                            <?php 
                            require_once "./config.php";
                            $sql = "SELECT * FROM category";
                            $res = mysqli_query($conn, $sql);
                            if (mysqli_num_rows($res) > 0) {
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Post image</label>
                        <input type="file" name="post_img" required>
                    </div>
                    <input type="submit" name="save" class="btn btn-primary" value="Save" />
                </form>
                <!-- /Form -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>