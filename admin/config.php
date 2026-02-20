
<?php 
     session_start();

    $conn=mysqli_connect("localhost","root","","new-site");

    if (!$conn) {
        die("connection Failed");
    }
     $hostname = "http://localhost/news-site";
?>