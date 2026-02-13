<?php
  include('dbcon.php');
  echo"clicked";
  if(isset($_GET['id'])){
    $new_id = $_GET['id'];
  }
  
  $query = "DELETE FROM `students` WHERE `id` = '$new_id'";
  $result = mysqli_query($connection,$query);

  if(!$result){
    die("failed".mysqli_error());
  }
  else{
    header('location:index.php?delete_message=students deleted successfully');
  }








?>