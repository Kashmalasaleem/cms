<?php

// session_start();
//======DATABASE HELPER FUNCTIONS ====// 

function redirect($location){
  header("Location: " . $location);
  exit;
}

function query($query){
  global $connection;
  $result =  mysqli_query($connection, $query);
   confirmQuery($result);
   return $result;
}

function fetchRecords($result){
  return mysqli_fetch_array($result);
}

function count_records($result) {
return mysqli_num_rows($result);
}


//====== END DATABASE HELPER FUNCTIONS ====// 

// ====== GENERAL HELPERS ====//
function get_user_name(){
  return isset($_SESSION['username']) ? $_SESSION['username'] : null;
}





// ====== GENERAL HELPERS ====//


//====== AUTHENTICATION HELPER FUNCTIONS ====// 

function is_admin(){

  if(isLoggedIn()){
    $result = query("SELECT user_role FROM users WHERE user_id =".$_SESSION['user_id']."");
    $row = fetchRecords($result);
    if($row['user_role'] == 'admin'){
      return true;

    }else{
      return false;
    }

  }
  return false;
 
}





//====== END AUTHENTICATION HELPER FUNCTIONS ====// 

//======  USER SPECIFIC HELPERS  ====// 
function get_all_user_posts(){
  
   return query("SELECT COUNT(*) as count FROM posts WHERE user_id =" .loggedInUserId(). "");

}

function get_all_posts_user_comments(){
  return query("SELECT COUNT(*) as count FROM posts INNER JOIN comments ON posts.post_id = comments.comment_post_id WHERE user_id=".loggedInUserId()."");
}

function get_all_user_categories(){
  return query("SELECT COUNT(*) as count FROM categories WHERE user_id =".loggedInUserId()."");

}

function get_all_user_published_posts(){
  return query("SELECT COUNT(*) as count FROM posts WHERE user_id =".loggedInUserId()." AND post_status='published'");

}

function get_all_user_draft_posts(){
  return query("SELECT COUNT(*) as count FROM posts WHERE user_id =".loggedInUserId()." AND post_status='draft'");

}

function get_all_user_approved_posts_comments(){
  return query("SELECT COUNT(*) as count FROM posts INNER JOIN comments ON posts.post_id = comments.comment_post_id
   WHERE user_id=".loggedInUserId()." AND comment_status='approved'");

}

function get_all_user_unapproved_posts_comments(){
  return query("SELECT COUNT(*) as count FROM posts INNER JOIN comments ON posts.post_id = comments.comment_post_id
   WHERE user_id=".loggedInUserId()." AND comment_status='unapproved'");

}



//====== END USER SPECIFIC HELPERS  ====// 





function escape($string){
global $connection;
  return mysqli_real_escape_string($connection , $string);


}


// MAKING HELPER FUNCTIONS

function ifItIsMethod($method=null){
  if($_SERVER['REQUEST_METHOD'] == strtoupper($method)){

    return true;
  }
return false;

}


function isLoggedIn(){

  if(isset($_SESSION['user_role'])){
    return true;
  }
  return false;
}

function loggedInUserId(){
  if(isLoggedIn()){
    $result = query("SELECT * FROM users WHERE username='" .$_SESSION['username']."'");
    $user = mysqli_fetch_array($result);
  return mysqli_num_rows($result) >= 1 ? $user['user_id'] : false;
  }
}

function userLikedThisPost($post_id = ''){
  $result = query("SELECT * FROM likes WHERE user_id=".loggedInUserId()." AND post_id=$post_id");
  confirmQuery($result);
  return mysqli_num_rows($result) >= 1 ? true : false;

}

function getPostLikes($post_id){
  $result = query("SELECT * FROM likes WHERE post_id=$post_id");
  confirmQuery($result);
  echo mysqli_num_rows($result);
}















function checkIfUserIsLoggedInAndRedirect($redirectLocation=null){

  if(isLoggedIn()){
    redirect($redirectLocation);
  }
}


// HELPER FUNCTION FINISHED




function users_online(){
  if(isset($_GET['onlineusers'])){

  

  global $connection;

  if(!$connection){
    // session_start();
    include("../includes/db.php");

    $session = session_id();
    $time = time();
    $time_out_in_seconds = 30;
    $time_out = $time - $time_out_in_seconds;
    $query = "SELECT * FROM users_online WHERE session = '$session' ";
    $send_query = mysqli_query($connection , $query);
    $count = mysqli_num_rows($send_query);
  if($count == NULL){
  
    mysqli_query($connection , "INSERT INTO users_online(session , time) VALUES('$session' , '$time')");
  }else{
  
    mysqli_query($connection , "UPDATE users_online SET time = '$time' WHERE session = '$session' ");
  
  
  }
  
  
  $users_online_query = mysqli_query($connection , "SELECT * FROM users_online WHERE time > '$time_out' ");
     $count_user = mysqli_num_rows($users_online_query);
echo $count_user;


  }

  
  }


}


users_online();



function confirmQuery($result){

  if(!$result){
  global $connection;

    die("QUERY FAILED ." . mysqli_error($connection));
  }



}




  function insert_categories(){
                        if(isset($_POST['submit'])){
                          global $connection;
                             $cat_title = $_POST['cat_title'];
                               if($cat_title == "" || empty($cat_title)){
                                echo "this field shhould not be empty";
                          }else{

                               
                               $query = "INSERT INTO categories (cat_title) VALUES ('$cat_title') " ;
                               $create_category_query = mysqli_query($connection , $query);

                                if(!$create_category_query){

                                 die('query is no more' .mysqli_error($connection));

                           }


                             }

                         }
                        }




                        function findAllCategories(){
                        $connection = mysqli_connect('localhost' , 'root' , '' , 'cms');

                          
                        //$query = "SELECT * FROM categories";
            $select_category =  mysqli_query($connection , 'SELECT * FROM categories');

            
                      while($row = mysqli_fetch_assoc($select_category)){

                          $cat_id=$row['cat_id'];
                      $cat_title = $row['cat_title'];
                      echo "<tr>";
                    echo "<td>{$cat_id}</td>";
                    echo "<td>{$cat_title}</td>";
                    echo "<td><a href='categories.php?delete={$cat_id}'>Delete</a></td>";
                    echo "<td><a href='categories.php?edit={$cat_id}'>Edit</a></td>";

                    echo "</tr>";
                    


}
                        }




                        function deleteCategories(){
                          global $connection;
                        if(isset($_GET['delete'])){

                          $the_cat_id = $_GET['delete'];
                          $query = "DELETE FROM categories WHERE cat_id = {$the_cat_id}";
                          $delete_query = mysqli_query($connection , $query);
                          header("Location: categories.php");
                        }
                      }




                      function recordCount($table){

                        global $connection;
                        $query = "SELECT * FROM $table";
                    $select_all_post = mysqli_query($connection , $query);
                        $result =  mysqli_num_rows($select_all_post);
                        confirmQuery($result);
                        return $result;
                      }


                      function checkStatus($table , $column , $status){
                        global $connection;
                        $query = "SELECT * FROM posts WHERE post_status = 'published'";
                        $result = mysqli_query($connection , $query);
                        return mysqli_num_rows($result);

                      }

                      function checkUserRole($table , $column , $role){
                        global $connection;
                        $query = "SELECT * FROM users WHERE user_role = 'subscriber'";
                        $result= mysqli_query($connection , $query);
                       return  mysqli_num_rows($result);
                      }


                       



                      //checking for a same username like 2 people can not have a same useranme


                      function username_exists($username){


                        global $connection;
                        $query = "SELECT username FROM users WHERE username = '$username' ";
                        $result = mysqli_query($connection , $query);
                        confirmQuery($result);

                        if(mysqli_num_rows($result) > 0){
                          return true;

                        }else{
                          return false;
                        }
                      }


                      //checking for a same email like 2 people can not have a same email
                      

                      function email_exists($email){


                        global $connection;
                        $query = "SELECT user_email FROM users WHERE user_email = '$email' ";
                        $result = mysqli_query($connection , $query);
                        confirmQuery($result);

                        if(mysqli_num_rows($result) > 0){
                          return true;

                        }else{
                          return false;
                        }
                      }


                      function register_user($username , $email , $password){
                        global $connection;

                    
                            $username = mysqli_real_escape_string($connection , $username);
                        $email = mysqli_real_escape_string($connection , $email);
                        $password = mysqli_real_escape_string($connection , $password);
                        $password = password_hash($password , PASSWORD_BCRYPT , array('cost'=> 12));
                    
                    //     $query = "SELECT randsalt FROM users";
                    //     $select_randsalt_query = mysqli_query($connection , $query);
                    //     if(!$select_randsalt_query){
                    //         die("query failed" . mysqli_error($connection));
                    //     }
                        
                    //  $row = mysqli_fetch_array($select_randsalt_query);
                    //         $salt = $row['randsalt'];
                           //  $password = crypt($password , $salt);
                       
                            $query = "INSERT INTO users (username , user_email , user_password , user_role) ";
                            $query .= "VALUES('{$username}' , '{$email}' , '{$password}' , 'subscriber')";
                            $register_user_query = mysqli_query($connection , $query);
                           confirmQuery($register_user_query);
                            // $message = "your registration has been submitted";
                    
                        
                    
                        }

                      




                      //CODE FOR LOGIN_USER
                    function  login_user($username , $password){

                      global $connection;
                      $username = trim($username);
                      $password = trim($password);


                   $username = mysqli_real_escape_string($connection , $username);
                   $password = mysqli_real_escape_string($connection , $password);
                   
                   $query = "SELECT * FROM users WHERE username = '$username' ";
                   $select_user_query = mysqli_query($connection , $query);
                   if(!$select_user_query){
                     die("query failed" .mysqli_error($connection));
                   
                   }
                   
                   while($row = mysqli_fetch_assoc($select_user_query)){
                     $db_user_id = $row['user_id'];
                     $db_username = $row['username'];
                     $db_user_password = $row['user_password'];
                     $db_user_firstname = $row['user_firstname'];
                     $db_user_lastname = $row['user_lastname'];
                     $db_user_role = $row['user_role'];

                     if(password_verify($password , $db_user_password)){
                   
                   
                   $_SESSION['user_id'] = $db_user_id;
                      $_SESSION['username'] = $db_username;
                    $_SESSION['firstname'] = $db_user_firstname;
                    $_SESSION['lastname'] = $db_user_lastname;
                    $_SESSION['user_role'] = $db_user_role;
 
                      // echo "perrfeccttt";
                    redirect("../admin/index.php");

                    }else{

                     return false;
 
                   }
                  
                   }
                   
                   return true;
                   
                    }
  
                         ?>


