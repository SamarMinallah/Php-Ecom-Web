<?php
include '../Auth/connection.php';
$id=$_GET['id'];
$query= "delete from cart where id = $id ";
$result=mysqli_query($connection,$query);
if($result){
    header("Location:../users/cartfetch.php");
}
else{
  header("Location:../users/cartfetch.php");  
}

?>