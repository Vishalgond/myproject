<?php
include 'config/databaseconnect.php';
session_start();
$sql="Select count(*) from cart";
$result=$con->query($sql);
if($result->num_rows > 0){
  while($row=$result->fetch_assoc()){
    $count=$row['count(*)'];
  }
}

?>
<!DOCTYPE html>
<html lang="en">
    <head>
            <title></title>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="css/bootstrap.min.css" rel="stylesheet"/>
            <link href="css/contactus.css" rel="stylesheet">
            <link href="css/font-awesome.min.css" rel="stylesheet"/>
    </head>
    <body>
	  <!-- header start -->
	   <div class="topheader" id="topheader">
		   <div class="top col-lg-12 col-lg-12 col-md-6 d-flex align-items-center justify-content-center">
        <?php if(isset($_SESSION['name'])){?>
        <p style="color:white;">Welcome, <?php echo ucFirst($_SESSION['name']); ?></p>
        <?php }?>
		  <p> <i class="fa fa-facebook-square text-white fs-5" aria-hidden="true"></i></p>
		  <p> <i class="fa fa-instagram text-white fs-5" aria-hidden="true"></i></p>
		<p><a href="http://www.youtube.com/@aashuprajapati330"><i class="fa fa-youtube-play text-white fs-5" aria-hidden="true"></i></a></p>
		<p><i class="fa fa-twitter text-white fs-5" aria-hidden="true"></i></p>
		<p class="text-white"><i class="fa fa-envelope text-white" aria-hidden="true"></i> 
		techsima@gmail.com</p> 
		<p class="text-white">+91 7897333441</p>
   
		<ul class="d-flex">
    <?php if(!isset($_SESSION['name'])){?>
		<li class="nav-item">
                    <a class="nav-link text-white" aria-current="page" href="sign.php">Sign Up</a>
                  </li>
				  <li class="nav-item">
                    <a class="nav-link text-white" aria-current="page" href="login.php">
					<i class="fa fa-sign-in text-white" aria-hidden="true"></i> Sign In</a>
                  </li>
                  <?php }else{?>
                    <li class="nav-item">
                    <a class="nav-link text-white" aria-current="page" href="logout.php">
					<i class="fa fa-sign-out text-white" aria-hidden="true"></i>Logout</a>
                  </li>
                  <?php }?>
				 </ul>
         

        
				 </div>
	  </div>
    <header class="header header-expand-lg header-success  bg-success" id="header">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
              <p class="navbar-brand text-black fs-1" href="#"><span class="text-warning"><b>Fashion</b></span>cart</p>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                  <li class="nav-item">
                    <a class="nav-link text-black text-black fs-5" aria-current="page" href="index.php">
					<i class="fa fa-home" aria-hidden="true"></i>Home</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link text-black text-black fs-5" aria-current="page" href="aboutus.php">
					<i class="fa fa-address-card" aria-hidden="true"></i>About Us</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link text-black fs-5" aria-current="page" href="contactus1.php">
					<i class="fa fa-phone fa-spin" aria-hidden="true"></i>Contact Us</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link text-black fs-5" aria-current="page" href="feedbackpage.php">
					<i class="fa fa-window-restore" aria-hidden="true"></i>Feedback</a>
                  </li>
				  
                  <li class="nav-item text-white">
                    <a class="nav-link text-black fs-5" aria-current="page" href="myproduct.php">
					<i class="fa fa-product-hunt" aria-hidden="true"></i>Products</a>
                  </li> <li class="nav-item">
                    <a class="nav-link text-black fs-5" aria-current="page" href="gallarypage.php">
					<i class="fa fa-photo aria-hidden=true"></i>Gallery</a>
                  <li class="nav-item">
						<a class="nav-link text-white" aria-current="page" href="<?php echo isset($count) && isset($_SESSION['name']) ? 'cart.php' : 'login.php'?>">
						<button type="button" class="btn btn-primary position-relative">
							<i class="fa fa-shopping-cart"></i>
							<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
								<?php if(isset($count) && isset($_SESSION['id'])){echo $count;}else{echo 0;}?>
							</span>
						</button>
						</a>
					  </li>	
                </ul>
              </div>
            </div>
          </nav>
        </header>
        <!-- header end -->