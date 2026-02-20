<?php
require_once "./config.php";

if (isset($_POST['submit'])) {
    if (empty($_FILES['new-image']['name'])) {
        $file_name = $_POST['old_image'];
    } else {
        $errors = array();

        $file_name = $_FILES['new-image']['name'];
        $file_size = $_FILES['new-image']['size'];
        $file_tmp  = $_FILES['new-image']['tmp_name'];
        $file_type = $_FILES['new-image']['type'];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $extensions = array("jpeg","jpg","png");
        if (!in_array($file_ext, $extensions)) {
            $errors[] = "This extension file not allowed. Only jpeg, jpg, png.";
        }
        if ($file_size > 2097152) {
            $errors[] = "File size must be 2MB or lower.";
        }

        
        if (empty($errors)) {
            if (!move_uploaded_file($file_tmp, "upload/" . $file_name)) {
                $errors[] = "Failed to upload image.";
            }
        }
        if (!empty($errors)) {
            print_r($errors);
            die();
        }
    }

    
    $title       = mysqli_real_escape_string($conn, $_POST["post_title"]);
    $description = mysqli_real_escape_string($conn, $_POST["postdesc"]);
    $category    = mysqli_real_escape_string($conn, $_POST["category"]);
    $post_id     = mysqli_real_escape_string($conn, $_POST["post_id"]);

    
    $sql = "UPDATE post SET title='{$title}', description='{$description}', category='{$category}', post_img='{$file_name}' WHERE post_id='{$post_id}'";

    $res = mysqli_query($conn, $sql);

    if ($res) {
        header("Location: {$hostname}/admin/post.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>