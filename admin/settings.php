<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
                require_once "config.php";
                $post_id = $_GET['id'];

                $sql = "SELECT * FROM settings ";
                $res = mysqli_query($conn, $sql);

                if (mysqli_num_rows($res)) {
                    while ($row = mysqli_fetch_assoc($res)) {
                ?>
                <!-- form -->
                 <form action="" method="" enctype="multipart/form-data">
                    <div class="form-grop">
                        <label for="website_name">website Name</label>
                        <input type="text" name="website_name" class="form-control">
                    </div>
                 </form>
                <!-- /form -->
                 <?php
                    }
                }
                 ?>
</body>
</html>