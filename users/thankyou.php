  <?php
  include 'nav.php';
  // form
$id=$_SESSION['userid'];
  $country=$_POST['country'];
  $Fullname=$_POST['name'];
  $address=$_POST['address'];
  $state=$_POST['state'];
  $zip=$_POST['zip'];
  $email=$_POST['mail'];
  $phone=$_POST['phone'];
  $ordernotes=$_POST['order_notes'];
  $cartIds = $_POST['cart_ids'];
  $cartIdsString = implode(',', $cartIds);

  $query="insert into orders(country,name,address,state,zip,email,phone,order_notes,cart_id,cartids) values ('$country','$Fullname','$address','$state','$zip','$email','$phone','$ordernotes',3,'$cartIdsString')";
  $result=mysqli_query($connection,$query);
  
if($result){
   mysqli_query($connection, "DELETE FROM cart WHERE uid='$id'");
            header("Location: ../users/index.php");

}
else{
 echo "Order failed";
}




  ?>
        
    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0"><a href="index.html">Home</a> <span class="mx-2 mb-0">/</span> <strong
              class="text-black">Thank You</strong></div>
        </div>
      </div>
    </div>
    
    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-md-12 text-center">
            <span class="icon-check_circle display-3 text-success"></span>
            <h2 class="display-3 text-black">Thank you!</h2>
            <p class="lead mb-5">You order was successfuly completed.</p>
            <p><a href="../users/index.php" class="btn btn-md height-auto px-4 py-3 btn-primary">Back to store</a></p>
          </div>
        </div>
      </div>
    </div>
<?php

include 'foot.php';
?>

  