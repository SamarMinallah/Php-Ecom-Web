<?php
include '../Auth/connection.php';
$id=$_GET['id'];
$query="delete from users where id=$id";
$result=mysqli_query($connection,$query);
if($result){
    header("Location:../Admin/fetchuser.php");
}
else{
     header("Location:../Admin/fetchuser.php");
}
?>