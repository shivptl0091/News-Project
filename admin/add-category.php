<?php include "header.php";

if (isset($_POST['save'])) {
    require_once "./config.php";

    $category = $_POST['category'];

    $sql = "SELECT * FROM category WHERE category_name ='{$category}'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res)  > 0) {
        echo "<script>alert('category alredy exists')</script>";
    } else {
        $sql1 = "INSERT INTO category (category_name) VALUES ('{$category}')";
        $res = mysqli_query($conn, $sql1);
        
        if ($res) {
            header("Location: ./category.php");
            exit;
        }
    }
}
?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="admin-heading">Add New Category</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">
                <!-- Form Start -->
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" autocomplete="off">
                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="category" class="form-control" placeholder="Category Name" required>
                    </div>
                    <input type="submit" name="save" class="btn btn-primary" value="Save" required />
                </form>
                <!-- /Form End -->
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>