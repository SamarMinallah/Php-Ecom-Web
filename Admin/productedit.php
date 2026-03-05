<?php
include '../Auth/connection.php';
include 'sidebar.php';
$id=$_GET['id'];
$categ=mysqli_query($connection,"select * from category");
$data=mysqli_query($connection,"select * from products where id=$id");
$product=mysqli_fetch_assoc($data);

?>


 <div class="container">
    <div class="row">
        <div class="col-md-6 offset-3 text-center">
            <h1 class="mt-5">Update Product</h1>
            <form action="updateproduct.php" method="Post"  enctype="multipart/form-data">
                <input type="hidden" class="form-control mt-4" name="id" value="<?php echo"{$product['id']}"?>">
            <input type="text "name="name" class="form-control mt-4" value="<?php echo"{$product['name']}"?>">
             <input type="number"name="price" class="form-control mt-4" value="<?php echo"{$product['price']}"?>">
             <input type="number"name="stock" class="form-control mt-4" value="<?php echo"{$product['stock']}"?>">
    <textarea type="text" name="description" class="form-control mt-4" placeholder="Add Description"><?php echo"{$product['description']}"?></textarea>
                 <input type="file" name="image"  class="form-control mt-4">
                 <img src="../Productimages/<?php echo $product['image']?>" width='40' alt="">
                  <select name="categoryid" class="form-select mt-4">
                <option>Select any Category</option>
                <?php
                foreach($categ as $data){
                    $categ=($data['id']==$product['categ_id'])?"selected":"";
                    echo"
                    <option value='{$data['id']}'$categ>{$data['name']}</option>";
                }
                ?>
            </select>
            <button type="submit" class="btn btn-outline-primary mt-2" name="update">Update Product</button>
            </form>
        </div>
    </div>
 </div>


















