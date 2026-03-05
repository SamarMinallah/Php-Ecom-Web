<?php
include 'sidebar.php';
include '../Auth/connection.php';
$categ=mysqli_query($connection,"select * from category");
?>


 <div class="container">
    <div class="row">
        <div class="col-md-6 offset-3 text-center">
            <h1 class="mt-5">Add Product</h1>
            <form action="addproduct.php" method="Post" enctype="multipart/form-data">
            <input type="text"name="product" class="form-control mt-4" placeholder="Add Product Name">
            <input type="number"name="price" class="form-control mt-4" placeholder="Add Price">
            <input type="number"name="stock" class="form-control mt-4" placeholder="Add Stock">
            <textarea type="text"name="description" class="form-control mt-4" placeholder="Add Description"></textarea>
            <input type="file" name="image"  class="form-control mt-4">
                        <select name="categoryid" class="form-select mt-4" >
                <option>Select any Category</option>
                <?php
                foreach($categ as $category){
                    echo"
                    <option value='{$category['id']}'>{$category['name']}</option>";

                }
                ?>
            </select>
            <button type="submit" name="add" class="btn btn-outline-primary mt-4">Add</button>
            </form>
        </div>
    </div>
 </div>



<?php
include 'foot.php';
?>