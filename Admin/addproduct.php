<?php
include '../Auth/connection.php'; 
if(isset($_POST['add'])){ 
    $name=$_POST['product'];
 $price=$_POST['price'];
  $stock=$_POST['stock']; 
  $desc=$_POST['description']; 
  $category=$_POST['categoryid']; 
  $pic=$_FILES['image']; 
  $picname=$pic['name']; 
  $tmpname=$pic['tmp_name']; 
  $new_name=uniqid()."_".round(microtime(true)*1000)."_".$picname;
   $folder="../Productimages/".$new_name; 
   if(move_uploaded_file($tmpname,$folder)){ 
    $result=mysqli_query($connection,"insert into products(name,price,stock,description,image,categ_id) values ('$name',$price,$stock,'$desc','$new_name','$category')"); 
    if($result){ 
        echo "Product Inserted"; 
        } 
        else{ 
            echo "Could'nt Insert Product"; }
         } 
         } 
?>