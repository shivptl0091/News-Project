<?php

require_once "./config.php";
// echo "<h1>".  ."</h1>";
$page =  basename($_SERVER['PHP_SELF']);
switch ($page) {
    case 'single.php':
        if (isset($_GET['id'])) {
            $sql_title = "SELECT * FROM post WHERE post_id = {$_GET['id']}";
            $res_title = mysqli_query($conn, $sql_title);
            $row_title = mysqli_fetch_assoc($res_title);
            $page_title = $row_title['title'] . "News";
        } else {
            $page_title = "No post Found";
        }
        break;

    case 'category.php':
        if (isset($_GET['cid'])) {
            $sql_title = "SELECT * FROM category WHERE category_id = {$_GET['cid']}";
            $res_title = mysqli_query($conn, $sql_title);
            $row_title = mysqli_fetch_assoc($res_title);
            $page_title = $row_title['category_name'] . "News";
        } else {
            $page_title = "No post Found";
        }
        break;

    case 'author.php':
        if (isset($_GET['uid'])) {
            $sql_title = "SELECT * FROM user WHERE user_id = {$_GET['uid']}";
            $res_title = mysqli_query($conn, $sql_title);
            $row_title = mysqli_fetch_assoc($res_title);
            $page_title =  "News By" . $row_title['first_name'] . " "  . $row_title['last_name'];
        } else {
            $page_title = "No post Found";
        }
        break;
    case 'search.php':
        if (isset($_GET['search'])) {

            $page_title = $_GET['search'];
        } else {
            $page_title = "No search Found";
        }
        break;

    default:
        $page_title = "new site";
        break;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title><?php echo $page_title; ?></title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="css/font-awesome.css">
    <!-- Custom stlylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- HEADER -->
    <div id="header">
        <!-- container -->
        <div class="container">
            <!-- row -->
            <div class="row">
                <!-- LOGO -->
                <div class=" col-md-offset-4 col-md-4">
                    <a href="index.php" id="logo"><img src="images/news.jpg"></a>
                </div>
                <!-- /LOGO -->
            </div>
        </div>
    </div>
    <!-- /HEADER -->
    <!-- Menu Bar -->
    <div id="menu-bar">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <?php
                    require_once "./config.php";

                    if (isset($_GET['cid'])) {
                        $cat_id = $_GET['cid'];
                    }
                    $sql = "SELECT * FROM category WHERE post > 0";
                    $res = mysqli_query($conn, $sql) or die("query Faild. : category");
                    if (mysqli_num_rows($res) > 0) {
                        $active = "";


                    ?>

                        <ul class='menu'>
                            echo "<li><a href='index.php'>Home</a></li>";

                            <?php while ($row = mysqli_fetch_assoc($res)) {
                                if (isset($_GET['cid'])) {


                                    if ($row['category_id'] == $cat_id) {
                                        $active = "active";
                                    } else {
                                        $active = "";
                                    }
                                }

                                echo "<li><a class='{$active}' href='category.php?cid={$row['category_id']}'>{$row['category_name']}</a></li>";
                            } ?>
                        </ul>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
    <!-- /Menu Bar -->