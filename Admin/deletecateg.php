<?php
include '../Auth/connection.php';
$id=$_GET['id'];
$query="delete from category where id=$id";
$result=mysqli_query($connection,$query);
if($result){
    header("Location:../Admin/fetchcateg.php");
}
else{
     header("Location:../Admin/fetchcateg.php");
}
?>