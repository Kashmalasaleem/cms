<?php include"../includes/db.php";?>
<?php include"../includes/header.php";?>
<?php include"functions.php";?>

<?php session_start();?>




<?php 


echo loggedInUserId();

if(userLikedThisPost(22)){
  echo "user liked it";
}else{
  echo "this post is not liked";
}
?>