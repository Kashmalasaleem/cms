<?php 

if(isset($_POST['create_post'])){

                      $post_title = $_POST['title'];
                      $post_user = $_POST['post_user'];
                      $post_category_id = $_POST['post_category_id'];
                      $post_status = $_POST['post_status'] ;
                      $post_image = $_FILES['image']['name'];
                      $post_image_temp = $_FILES['image']['tmp_name'];



                      $post_tags = $_POST['post_tags'];
                      $post_content = $_POST['post_content'];

                      $post_date = date('d-m-y'); 
                      // $post_comment_count = 4;

                      move_uploaded_file($post_image_temp , "../images/$post_image");

               $connection = mysqli_connect('localhost' , 'root' , '' , 'cms');
  $query = "INSERT INTO posts (post_category_id, post_title, post_user, post_date, post_image, post_content, post_tags, post_status)";
$query .= " VALUES ($post_category_id, '$post_title', '$post_user', now(), '$post_image', '$post_content', '$post_tags', '$post_status')";
              

         $create_post_query = mysqli_query($connection , $query);
             

         confirmQuery($create_post_query);
         $the_post_id = mysqli_insert_id($connection);

         echo "<p class='bg-success'>post created . <a href='../post.php?p_id=$the_post_id'>view post</a> or <a href='posts.php'>create more posts</a></p>";



  
}

         


?>




<form action="" method="post" enctype="multipart/form-data">
  <div class="form-group">
    <label for="title">Post title</label>
  <input type="text" name="title" class="form-control">

</div>

<div class="form-group">
  <label for="category">Category</label>
    <select name="post_category_id" id="post_category">
    <?php 
    $select_categories =  mysqli_query($connection , "SELECT * FROM categories");
    confirmQuery($select_categories);

    while($row = mysqli_fetch_assoc($select_categories)){

      $cat_id=$row['cat_id'];
  $cat_title = $row['cat_title'];

       echo "<option value='{$cat_id}'>{$cat_title}</option>";


    }
    
    
    
    ?>









    </select>

</div>




<div class="form-group">
  <label for="users">Users</label>
    <select name="post_user">
    <?php 
    $select_users =  mysqli_query($connection , "SELECT * FROM users");
    confirmQuery($select_users);

    while($row = mysqli_fetch_assoc($select_users)){

      $user_id=$row['user_id'];
  $username = $row['username'];

       echo "<option value='{$username}'>{$username}</option>";


    }
    
    
    
    ?>









    </select>

</div>

















<!-- <div class="form-group">
    <label for="title">Post author</label>
  <input type="text" name="author" class="form-control">

</div> -->


<div class="form-group">
    <select name="post_status" id="">

    <option value="draft">post status</option>
    <option value="published">published</option>
    <option value="draft">Draft</option>  
    </select>

</div>



<div class="form-group">
    <label for="post_image">Post image</label>
  <input type="file" name="image" class="form-control">

</div>




<div class="form-group">
    <label for="post_tags">Post tags</label>
  <input type="text" name="post_tags" class="form-control">

</div>



<div class="form-group">
    <label for="summernote">Post content</label>
  <textarea name="post_content" class="form-control" id="summernote" cols="30" rows="10"></textarea>

</div>


<div class="form-group">
  <input type="submit" name="create_post" value="publish_post" class="btn btn-primary">
</div>






</form>