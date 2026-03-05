<?php
include '../Auth/connection.php';
$id=$_GET['id'];
$query="delete from products where id=$id";
$result=mysqli_query($connection,$query);
if($result){
    header("Location:../Admin/productfetch.php");
}
else{
     header("Location:../Admin/productfetch.php");
}
?>