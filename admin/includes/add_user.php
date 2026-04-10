<?php 






if(isset($_POST['create_user'])){

                      $user_firstname = $_POST['user_firstname'];
                      $user_lastname = $_POST['user_lastname'];
                      $user_role = $_POST['user_role'];
                      $username = $_POST['username'] ;
                      // $post_image = $_FILES['image']['name'];
                      // $post_image_temp = $_FILES['image']['tmp_name'];



                      $user_email = $_POST['user_email'];
                      $user_password = $_POST['user_password'];

                      // $post_date = date('d-m-y'); 
                      // $post_comment_count = 4;

//                       move_uploaded_file($post_image_temp , "../images/$post_image");
$user_password = password_hash($user_password , PASSWORD_BCRYPT , array('cost'=> 10));


               $connection = mysqli_connect('localhost' , 'root' , '' , 'cms');
  $query = "INSERT INTO users (user_firstname, user_lastname, user_role, username, user_email, user_password)";
$query .= " VALUES ('$user_firstname', '$user_lastname', '$user_role', '$username', '$user_email', '$user_password')";
              

         $create_user_query = mysqli_query($connection , $query);
             

         confirmQuery($create_user_query);

         echo "User Created :" . " " . "<a href='users.php'>view users</a>";


  
 }

         


?>




<form action="" method="post" enctype="multipart/form-data">

<div class="form-group">
    <label for="title">USER firstname</label>
  <input type="text" name="user_firstname" class="form-control">

</div>


<div class="form-group">
    <label for="post_status">user Lastname</label>
  <input type="text" name="user_lastname" class="form-control">

</div>






  

<div class="form-group">
    <select name="user_role" id="">
   <option value="subscriber">Select options</option>
   <option value="admin">Admin</option>

   <option value="subscriber">subscriber</option>







    </select>

</div>







<!-- <div class="form-group">
    <label for="post_image">Post image</label>
  <input type="file" name="image" class="form-control">

</div> -->




<div class="form-group">
    <label for="post_tags">Username</label>
  <input type="text" name="username" class="form-control">

</div>



<div class="form-group">
    <label for="post_content">Email</label>
    <input type="email" name="user_email" class="form-control">

</div>

<div class="form-group">
    <label for="post_content">Password</label>
    <input type="password" name="user_password" class="form-control">

</div>




<div class="form-group">
  <input type="submit" name="create_user" value="Add user" class="btn btn-primary">
</div>






</form>