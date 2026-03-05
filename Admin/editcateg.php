<?php
include '../Auth/connection.php';
include 'sidebar.php';
$uid=$_GET['id'];
$data=mysqli_query($connection,"select * from category where id= $uid");
$user=mysqli_fetch_assoc($data);
$category="select * from category";
?>


 <div class="container">
    <div class="row">
        <div class="col-md-6 offset-3 text-center">
            <h1 class="mt-5">Update category</h1>
            <form action="updatecateg.php" method="Post">
                <input type="hidden" class="form-control mt-4" name="id" value="<?php echo"{$user['id']}"?>">
            <input type="text "name="name" class="form-control mt-4" value="<?php echo"{$user['name']}"?>">
              <textarea type="text" name="description" class="form-control mt-4" placeholder="Add Description"><?php echo"{$user['description']}"?></textarea>
            <button type="submit" class="btn btn-outline-primary mt-4" name="update">Update Category</button>
            </form>
        </div>
    </div>
 </div>