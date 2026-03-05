<?php
include '../Auth/connection.php';
if(isset($_POST['update'])){
    $id=$_POST['id'];
    $name=$_POST['name'];
    $mail=$_POST['email'];
    $password=$_POST['password'];
    $role=$_POST['role'];
    $query="update users set name='$name',email='$mail',password='$password',role='$role' where id='$id'";
    $result=mysqli_query($connection,$query);
    if($result){
        header("Location:../Admin/fetchuser.php");
    }
else{
     header("Location:../Admin/fetchuser.php");
}
}
?>