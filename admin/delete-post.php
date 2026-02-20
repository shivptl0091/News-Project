<?php
require_once "./config.php";

if (isset($_GET['id'])) {
    $post_id = (int) $_GET['id'];   
    $cat_id = (int) $_GET['catid'];

    // Get post image path
    $sql1 = "SELECT * FROM post WHERE post_id = {$post_id}";
    $res = mysqli_query($conn, $sql1);
    $row = mysqli_fetch_assoc($res);

    if ($row && !empty($row['post_img'])) {
        $file_path = "upload/" . $row['post_img'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Run delete + update together
    $sql  = "DELETE FROM post WHERE post_id = {$post_id};";
    $sql .= "UPDATE category SET post = post - 1 WHERE category_id = {$cat_id}";

    $res = mysqli_multi_query($conn, $sql);

    if ($res) {
        header("Location: post.php");   
        exit;
    } else {
        echo "<script>alert('Can't delete the post record.')</script>";
    }
}

mysqli_close($conn);
?>