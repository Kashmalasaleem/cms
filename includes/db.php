
<?php ob_start();?>
<?php 


$connection = mysqli_connect('localhost', 'root', '', 'cms');

 if(!$connection){

   echo "you are connected";
 }

//  $db['db_host'] = "localhost";
//  $db['db_user'] = "root";
//  $db['db_pass'] = "";
//  $db['db_name'] = "cms";

//  foreach($db as $key =>$value)
//  {
//    define(strtoupper($key),$value);
//  }


//  $connection = mysqli_connect($DB_HOST,$DB_USER,$DB_PASS,$DB_NAME);

//  if($connection){

//    echo "you are connected";
// }






?>