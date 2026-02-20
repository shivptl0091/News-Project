<?php include "header.php"; ?>
<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Posts</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-post.php">add post</a>
            </div>
            <div class="col-md-12">
                <?php
                require_once "config.php";

                $limit = 3;
                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                } else {
                    $page = 1;
                }

                $offset = ($page - 1) * $limit;

               $sql = "SELECT post.post_id,
               post.title,
               post.description,
               post.post_date,
               category.category_name,
               user.username,
               post.category,
               post.post_img   
        FROM post
        LEFT JOIN category ON post.category = category.category_id
        LEFT JOIN user ON post.author = user.user_id
        ORDER BY post.post_id DESC LIMIT {$offset}, {$limit}";
                $res = mysqli_query($conn, $sql);
                // die("query faild");

                if (mysqli_num_rows($res) > 0) {

                ?>


                    <table class="content-table">
                        <thead>
                            <th>S.No.</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Author</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($res)) {

                            ?>
                                <tr>

                                    <td class='id'><?php echo $row['post_id']; ?></td>
                                    <td><img src="upload/<?php echo $row['post_img']; ?>" height="50px"></td>
                                    <td><?php echo $row['title']; ?></td>
                                    <td><?php echo $row['category_name']; ?> </td>
                                    <td><?php echo $row['post_date']; ?> </td>
                                    <td><?php echo $row['username']; ?> </td>
                                    <td class='edit'><a href='update-post.php?id=<?php echo $row["post_id"]; ?>'><i class='fa fa-edit'></i></a></td>
                                    <td class='delete'> <a href='delete-post.php?id=<?php echo $row["post_id"]; ?>&catid=<?php echo $row["category"]; ?>'> <i class='fa fa-trash-o'></i></a></td>
                                </tr>
                            <?php } ?>
                            <!-- <tr>
                            <td class='id'>1</td>
                            <td>Lorem ipsum dolor sit amet</td>
                            <td>Html</td>
                            <td>01 Nov, 2019</td>
                            <td>Admin</td>
                            <td class='edit'><a href='update-post.php'><i class='fa fa-edit'></i></a></td>
                            <td class='delete'><a href='delete-post.php'><i class='fa fa-trash-o'></i></a></td>
                        </tr> -->

                        </tbody>
                    </table>
                <?php }

                $sql1 = "SELECT * FROM post";
                $res1 = mysqli_query($conn, $sql1);

                if (mysqli_num_rows($res1)) {
                    $total_records = mysqli_num_rows($res1);

                    $total_page = ceil($total_records / $limit);


                    echo '<ul class="pagination admin-pagination">';
                    if ($page > 1) {
                        echo  '<li><a href="post.php?page=' . ($page - 1) . '">prev</a></li>';
                    }
                    for ($i = 1; $i <= $total_page; $i++) {

                        if ($i == $page) {
                            $active = "active";
                        } else {
                            $active = "";
                        }

                        echo '<li class="' . $active . '"><a href="post.php?page=' . $i . '">' . $i . '</a></li>';
                    }
                    if ($total_page > $page) {
                        echo  '<li><a href="post.php?page=' . ($page + 1) . '">Next</a></li>';
                    }
                    echo '</ul>';
                }

                ?>
                <!-- <ul class='pagination admin-pagination'> -->

            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>