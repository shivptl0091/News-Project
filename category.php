<?php include 'header.php'; ?>
<div id="main-content">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <!-- post-container -->
        <div class="post-container">
          <?php
            require_once "./config.php";

            if (isset($_GET['cid'])) {
                $cat_id = (int)$_GET['cid'];
            } else {
                $cat_id = 0;
            }

            $sql_cat = "SELECT category_name FROM category WHERE category_id = {$cat_id}";
            $res_cat = mysqli_query($conn, $sql_cat);
            if (mysqli_num_rows($res_cat) > 0) {
                $row_cat = mysqli_fetch_assoc($res_cat);
                $category_name = $row_cat['category_name'];
            } else {
                $category_name = "Category";
            }
          ?>
          <h2 class="page-heading"><?php echo $category_name; ?></h2>
          <?php
            $limit = 3;
            if (isset($_GET['page'])) {
                $page = (int)$_GET['page'];
            } else {
                $page = 1;
            }
            $offset = ($page - 1) * $limit;

            $sql = "SELECT post.post_id, post.title, post.description, post.post_date,
                           category.category_name, user.username, post.category, post.post_img
                    FROM post
                    LEFT JOIN category ON post.category = category.category_id
                    LEFT JOIN user ON post.author = user.user_id
                    WHERE post.category = {$cat_id}
                    ORDER BY post.post_id DESC LIMIT {$offset}, {$limit}";

            $res = mysqli_query($conn, $sql);
            if (mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {
          ?>
          <div class="post-content">
            <div class="row">
              <div class="col-md-4">
                <a class="post-img" href="single.php?id=<?php echo $row['post_id']; ?>">
                  <img src="admin/upload/<?php echo $row['post_img']; ?>" alt=""/>
                </a>
              </div>
              <div class="col-md-8">
                <div class="inner-content clearfix">
                  <h3><a href='single.php?id=<?php echo $row['post_id']; ?>'><?php echo $row['title']; ?></a></h3>
                  <div class="post-information">
                    <span>
                      <i class="fa fa-tags" aria-hidden="true"></i>
                      <a href='category.php?cid=<?php echo $row['category']; ?>'><?php echo $row['category_name']; ?></a>
                    </span>
                    <span>
                      <i class="fa fa-user" aria-hidden="true"></i>
                      <a href='author.php?aid=<?php echo $row['username']; ?>'><?php echo $row['username']; ?></a>
                    </span>
                    <span>
                      <i class="fa fa-calendar" aria-hidden="true"></i>
                      <?php echo $row['post_date']; ?>
                    </span>
                  </div>
                  <p class="description">
                    <?php echo substr($row['description'], 0, 130) . "...."; ?>
                  </p>
                  <a class='read-more pull-right' href='single.php?id=<?php echo $row['post_id']; ?>'>read more</a>
                </div>
              </div>
            </div>
          </div>
          <?php
                }
            } else {
                echo "<h1>No Record Found.</h1>";
            }

            $sql1 = "SELECT COUNT(*) as total_records FROM post WHERE category = {$cat_id}";
            $res1 = mysqli_query($conn, $sql1);
            if (mysqli_num_rows($res1) > 0) {
                $row1 = mysqli_fetch_assoc($res1);
                $total_records = $row1['total_records'];
                $total_page = ceil($total_records / $limit);

                echo '<ul class="pagination admin-pagination">';
                if ($page > 1) {
                    echo '<li><a href="category.php?cid='.$cat_id.'&page='.($page - 1).'">Prev</a></li>';
                }
                for ($i = 1; $i <= $total_page; $i++) {
                    $active = ($i == $page) ? "active" : "";
                    echo '<li class="'.$active.'"><a href="category.php?cid='.$cat_id.'&page='.$i.'">'.$i.'</a></li>';
                }
                if ($total_page > $page) {
                    echo '<li><a href="category.php?cid='.$cat_id.'&page='.($page + 1).'">Next</a></li>';
                }
                echo '</ul>';
            }
          ?>
        </div><!-- /post-container -->
      </div>
      <?php include 'sidebar.php'; ?>
    </div>
  </div>
</div>
<?php include 'footer.php'; ?>