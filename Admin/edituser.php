<?php
include '../Auth/connection.php';
include 'sidebar.php';
$uid=$_GET['id'];
$data=mysqli_query($connection,"select * from users where id= $uid");
$user=mysqli_fetch_assoc($data);
$datarole=mysqli_query($connection,'select role from users');

?>


 <div class="container">
    <div class="row">
        <div class="col-md-6 offset-3 text-center">
            <h1 class="mt-5">Update User</h1>
            <form action="update.php" method="Post">
                <input type="hidden" class="form-control mt-4" value="<?php echo"{$user['id']}"?>">
            <input type="text"name="name" class="form-control mt-4" value="<?php echo"{$user['name']}"?>">
            <input type="email"name="email" class="form-control mt-4" value="<?php echo"{$user['email']}"?>">
            <input type="text"name="password" class="form-control mt-4" value="<?php echo"{$user['password']}"?>">
            <select name="role" class="form-select mt-4">
                <option value="">Select any role</option>
                <?php
                foreach($datarole as $role){
                    echo"
                    <option value='{$role['role']}'>{$role['role']}</option>
                    ";
                }
                ?>
                <option value="<?php echo"{$user['role']}"?>"></option>
            </select>
            <button type="submit" class="btn btn-outline-primary mt-4" name="update">Update User</button>
            </form>
        </div>
    </div>
 </div>