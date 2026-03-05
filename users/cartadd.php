<?php
session_start();
include '../Auth/connection.php';
$quantity=$_POST['quantity'];
$pid=$_POST['pid'];
$uid=$_SESSION['userid'];
$result=mysqli_query($connection,"insert into cart(pid,uid,quantity)values('$pid','$uid','$quantity')");
if($result){
    header("Location: ../users/index.php");
}
?>