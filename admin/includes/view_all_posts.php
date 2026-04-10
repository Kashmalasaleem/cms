<?php include "delete_modal.php";?>

<?php 

if(isset($_POST['checkBoxArray'])){

  foreach($_POST['checkBoxArray'] as $postValueId){

    $bulk_options = $_POST['bulk_options'];

    switch($bulk_options){

      case 'published':
        $query = "UPDATE posts SET post_status = '{$bulk_options}' WHERE post_id = $postValueId ";
        $update_to_published_status = mysqli_query($connection , $query);
        confirmQuery( $update_to_published_status);
        break;


        case 'draft':
          $query = "UPDATE posts SET post_status = '{$bulk_options}' WHERE post_id = $postValueId ";
          $update_to_draft_status = mysqli_query($connection , $query);
          confirmQuery( $update_to_draft_status);
          break;
  

          case 'delete':
            $query = "DELETE FROM posts WHERE post_id = $postValueId ";
            $update_to_delete_status = mysqli_query($connection , $query);
            confirmQuery( $update_to_delete_status);
            break;


            case 'clone':
              $query = "SELECT * FROM posts WHERE post_id = '{$postValueId}' ";
              $select_post_query = mysqli_query($connection , $query);

              while($row = mysqli_fetch_array($select_post_query)){
              $post_title = $row['post_title'];
              $post_category_id = $row['post_category_id'];
              $post_author = $row['post_author']; 

                      $post_user = $row['post_user'];
              $post_date = $row['post_date']; 

                      $post_status = $row['post_status'] ;
                      $post_image = $row['post_image'];

                      $post_tags = $row['post_tags'];
                      $post_content = $row['post_content'];
                     

              }

                $connection = mysqli_connect('localhost' , 'root' , '' , 'cms');
  $query = "INSERT INTO posts (post_category_id, post_title, post_author , post_user, post_date, post_image, post_content, post_tags, post_status)";
$query .= " VALUES ($post_category_id, '$post_title', '$post_author' , $post_user', now(), '$post_image', '$post_content', '$post_tags', '$post_status')";

  $copy_query = mysqli_query($connection , $query);

  if(!$copy_query){
  die("QUERY FAILED" . mysqli_error($connection));

    }

break;
  }
  }
}


?>

<form action="" method="post">





<table class="table table-bordered table-hover">

<div id="bulkOptionContainer" class="col-xs-4">

<select  class="form-control" name="bulk_options" id="">

<option value="">select options</option>
<option value="published">publish</option>
<option value="draft">draft</option>
<option value="delete">delete</option>


</select>


</div>
<div class="col-xs-4">

<input type="submit" name="submit" class="btn btn-success" value="Apply">
<a class="btn btn-primary" href="posts.php?source=add_post">Add New</a>

</div>










                          <thead>
                            <tr>
                              <th><input type="checkbox" id="selectAllBoxes"></th>
                              <th>id</th>
                              <th>User</th>
                              <th>title</th>
                              <th>category</th>
                              <th>status</th>
                              <th>image</th>
                              <th>tags</th>
                              <th>comments</th>
                              <th>date</th>
                              <th>View post</th>

                              <th>Edit</th>

                              <th>Delete</th>

                            </tr>
                          </thead>

                          <tbody>
</form>



                          <?php
                          $connection = mysqli_connect('localhost' , 'root' , '' , 'cms');

                          
                        //$query = "SELECT * FROM categories";
            $select_posts =  mysqli_query($connection , 'SELECT * FROM posts');
  //           $query = "SELECT posts.post_id, posts.post_author, posts.post_user,posts.post_title,posts.post_category_id,posts.post_status,posts.post_image, ";
  // $query .= "posts.post_tags, posts.post_comment_count,posts.post_date,posts.post_views_count, categories.cat_id, categories.cat_title ";
  //           $query .= "FROM posts ";
  //           $query .= "LEFT JOIN categories ON posts.post_category_id = categories.cat_id ORDER by posts.post_id DESC";
  //           $select_posts = mysqli_query($connection , $query);
                      while($row = mysqli_fetch_assoc($select_posts)){

                          $post_id=$row['post_id'];
                      $post_author = $row['post_author'];
                      $post_user = $row['post_user'];

                      $post_title = $row['post_title'];
                      $post_category_id = $row['post_category_id'];
                      $post_status = $row['post_status'] ;
                      $post_image = $row['post_image'];
                      $post_tags = $row['post_tags'];
                      $post_comment_count = $row['post_comment_count'];
                      $post_date = $row['post_date'];
                      


                      echo "<tr>";
                      ?>
                      <td><input type="checkbox" class="checkBoxes" name="checkBoxArray[]" value="<?php echo $post_id;?>"></td>
                      <?php
                      echo "<td>{$post_id}</td>";

                      if(!empty($post_author)){

                      echo "<td>{$post_author}</td>";



                      }elseif(!empty($post_user)){
                      echo "<td>{$post_user}</td>";

                      }




                      echo "<td>{$post_title}</td>";




                      $select_categories_id =  mysqli_query($connection , "SELECT * FROM categories WHERE cat_id = $post_category_id");

                while($row = mysqli_fetch_assoc($select_categories_id)){

                  $cat_id=$row['cat_id'];
              $cat_title = $row['cat_title'];



              echo "<td>{$cat_title}</td>";

                }

                      echo "<td>{$post_status}</td>";
                      echo "<td><img  class='img_responsive' width='100' src='../images/$post_image' alt='image'></td>";
                      echo "<td>{$post_tags}</td>";

                      $query = "SELECT * FROM comments WHERE comment_post_id = $post_id";
                      $send_comment_query = mysqli_query($connection , $query);
                      $row = mysqli_fetch_array($send_comment_query);
                        // $comment_id = $row['comment_id'];
                      $count_comments = mysqli_num_rows($send_comment_query);


                      echo "<td><a href='post_comments.php?id=$post_id'>$count_comments</a></td>";
                      echo "<td>{$post_date}</td>";
                      echo "<td><a class='btn btn-primary' href='../post.php?p_id={$post_id}'>View Post</a></td>";

                      echo "<td><a class='btn btn-info' href='posts.php?source=edit_post&p_id={$post_id}'>Edit</a></td>";


                      ?>
                      <form method="post">

                      <input type="hidden" name="post_id" value="<?php echo $post_id;?>">

                      <?php
                    echo  "<td><input class='btn btn-danger' type='submit' name='delete' value='Delete'></td>";
                     ?>
                      </form>





<?php
                      // echo "<td><a rel='$post_id' href='javascript:void(0)' class='delete_link'>Delete</a></td>";

                      // echo "<td><a OnClick=\"javascript: return confirm('Are you sure you want to delete');\"  href='posts.php?delete={$post_id}'>Delete</a></td>";


                      echo "</tr>";




                      }

                      ?>
                            
                          </tbody>





                        </table>

                        <?php 

                        if(isset($_POST['delete'])){

                          $the_post_id = escape($_POST['post_id']);
                          $query = "DELETE FROM posts WHERE post_id = {$the_post_id}";
                          $delete_query = mysqli_query($connection , $query);

                          header("Location: posts.php");
                        }
                        
                        
                        ?>

                        <script>

                          $(document).ready(function(){


                            $(".delete_link").on('click' , function(){

                              var id = $(this) . attr("rel");
                              var delete_url = "posts.php?delete="+ id +" ";
                              $(".modal_delete_link").attr("href" , delete_url);
                              $("#myModal").modal('show');


                            });


                          });

                        </script>

