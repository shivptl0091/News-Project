<?php
require_once "./config.php";

 if ($_SESSION['user_role'] == '0') {
     header("Location: ./post.php");
        
    }

if (isset($_GET['id'])) {
    $category_id = (int) $_GET['id'];   

    $sql = "DELETE FROM category WHERE category_id = {$category_id}";
    $res = mysqli_query($conn, $sql);

    if ($res) {
        header("Location: category.php");
        exit;
    } else {
        echo "<script>alert('Can't delete the category record.')</script>";
    }
}

mysqli_close($conn);
?>