
<?php

require_once "./config.php";

 if ($_SESSION['user_role'] == '0') {
     header("Location: ./post.php");
        
    }
    
if (isset($_GET['id'])) {
   $userid = (int) $_GET['id'];
   $sql = "DELETE FROM user WHERE user_id = $userid";
   $res = mysqli_query($conn, $sql);

   if ($res) {
      header("Location: users.php");
      die();
   } else {
      echo "<script>alert('Can\'t Delete the user Record.')</script>";
   }
}


mysqli_close($conn);
