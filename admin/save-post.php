<?php
require_once "./config.php";

$file_name = ""; 

if (isset($_FILES['post_img'])) {
    $error = array();
    $file_name = $_FILES['post_img']['name'];
    $file_size = $_FILES['post_img']['size'];
    $file_tmp  = $_FILES['post_img']['tmp_name'];
    $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    $extensions = array("jpeg","jpg","png");

    if (!in_array($file_ext, $extensions)) {
        $error[] = "This file type not allowed";
    }
    if ($file_size > 2097152) {
        $error[] = "File size must be 2MB or lower.";
    }
    if (empty($error)) {
        move_uploaded_file($file_tmp, "upload/" . $file_name);
    } else {
        print_r($error);
        die();
    }
}


$title = mysqli_real_escape_string($conn, $_POST['title']);
$description = mysqli_real_escape_string($conn, $_POST['description']);
$category = (int) $_POST['category'];
$date = date("d M, Y");
$author = (int) $_SESSION['user_id'];

$sql = "INSERT INTO post(title, description, category, post_date, author, post_img)
        VALUES ('$title', '$description', $category, '$date', '$author', '$file_name')";

$sql2 = "UPDATE category SET post = post + 1 WHERE category_id = {$category}";

if (mysqli_query($conn, $sql)) {
    mysqli_query($conn, $sql2);
    header("Location: ./post.php");
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
?>