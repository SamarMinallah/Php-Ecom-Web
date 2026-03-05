<?php
include '../Auth/connection.php';
if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $desc=$_POST['description'];
    $query="update category set name='$name', description='$desc' where id='$id'";
    $result=mysqli_query($connection,$query);
    if($result){
        header("Location:../Admin/fetchcateg.php");
    }
else{
     header("Location:../Admin/fetchcateg.php");
}
}
?>