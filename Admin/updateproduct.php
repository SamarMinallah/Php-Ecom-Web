<?php
include '../Auth/connection.php';
    $id=$_POST['id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $stock=$_POST['stock'];
    $desc=$_POST['description'];
    $category=$_POST['categoryid'];
    $pic=$_FILES['image'];


    if(!empty($pic['name'])){
        $picname=$pic['name'];
        $tempname=$pic['tmp_name'];
        $new_name=uniqid()."_".round(microtime(true)*1000)."_".$picname;
        $folder="../Productimages/$new_name";
        if(move_uploaded_file($tempname,$folder)){
$query="update products set name='$name',price='$price',stock='$stock',description='$desc',categ_id='$category',image='$new_name' where id='$id'";
        }

        else{
            $query="update products set name='$name',price='$price',stock='$stock',description='$desc',categ_id='$category' where id='$id'";
        }

    }
if(isset($query)){
    $result=mysqli_query($connection,$query);
    header("Location:../Admin/productfetch.php");
}
    else{

    }


?>