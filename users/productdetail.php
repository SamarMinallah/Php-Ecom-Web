<?php
include '../Auth/connection.php';
include 'nav.php';
$id=$_GET['id'];
$data=mysqli_query($connection,"select * from products where id= '$id'");
$detail=mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Pharma &mdash; Colorlib Template</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Rubik:400,700|Crimson+Text:400,400i" rel="stylesheet">
  <link rel="stylesheet" href="fonts/icomoon/style.css">

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/magnific-popup.css">
  <link rel="stylesheet" href="css/jquery-ui.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">


  <link rel="stylesheet" href="css/aos.css">

  <link rel="stylesheet" href="css/style.css">

</head>

<body>

  <div class="site-wrap">


    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0"><a href="index.html">Home</a> <span class="mx-2 mb-0">/</span> <a
              href="shop.html">Store</a> <span class="mx-2 mb-0">/</span> <strong class="text-black">Ibuprofen Tablets, 200mg</strong></div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-md-5 mr-auto">
            <div class="border text-center">
              <img src='../Productimages/<?php echo $detail['image']?>' alt="Image" class="img-fluid p-5">
            </div>
          </div>
          <div class="col-md-6">
            <h2 class="text-black"><?php echo $detail['name']?></h2>
            <p><?php echo $detail['description']?></p>
            

            <p><del>$95.00</del>  <strong class="text-primary h4"><?php echo $detail['price']?></strong></p>
            <p><strong class="text-primary h4"><?php echo $detail['stock']?></strong></p>




            <form action="cartadd.php" method="post">
            <div class="mb-5">
              <div class="input-group mb-3" style="max-width: 220px;">
                <input type="hidden" value="<?php echo $detail['id']?>" name="pid">
                <div class="input-group-prepend">
                  <button class="btn btn-outline-primary js-btn-minus" type="button">&minus;</button>
                </div>
                <input type="text" class="form-control text-center" value="1" name="quantity" placeholder=""
                  aria-label="Example text with button addon" aria-describedby="button-addon1">
                <div class="input-group-append">
                  <button class="btn btn-outline-primary js-btn-plus" type="button">&plus;</button>
                </div>
              </div>
    
            </div>
           <button type="submit" class="buy-now btn btn-sm height-auto px-4 py-3 btn-primary">
  Add To Cart
</button>
</form>

    
          </div>
        </div>
      </div>
    </div>


   <?php
   include 'foot.php';
   
   ?>