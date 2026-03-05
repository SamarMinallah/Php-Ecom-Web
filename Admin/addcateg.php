<?php
include 'sidebar.php';
include '../Auth/connection.php';
if(isset($_POST['add'])){
    $name=$_POST['category'];
    $desc=$_POST['description'];
    $result=mysqli_query($connection,"insert into category(name,description) values ('$name','$desc')");
if($result){
   echo "<script>window.location.href='../Admin/fetchcateg.php'</script>";
}
else{
    echo "<script>window.location.href='../Admin/addcateg.php'</script>";
}



}

?>


 <div class="container">
    <div class="row">
        <div class="col-md-6 offset-3 text-center">
            <h1 class="mt-5">Add Category</h1>
            <form action="" method="Post">
            <input type="text"name="category" class="form-control mt-4" placeholder="Add Category">
            <textarea type="text"name="description" class="form-control mt-4" placeholder="Add Description"></textarea>
            <button type="submit" name="add" class="btn btn-outline-primary mt-4">Add</button>
            </form>
        </div>
    </div>
 </div>



<?php
include 'foot.php';
?>