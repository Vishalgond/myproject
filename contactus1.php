<?php
	include 'header.php';
	include 'config/databaseconnect.php';
	$nameerr = $numbererr = $emailerr = $messageerr ='';
	$name = $number = $email = $message="";
	$success = '';
	if($_SERVER['REQUEST_METHOD']=='POST'){
		if(empty($_POST['name'])){
			$nameerr="Name is required";
		}
		else{
			$name= $_POST['name'];
		}
		if(empty($_POST['email'])){
			$emailerr="Number is required";
		}
		else{
			$email= $_POST['email'];
		}
		if(empty($_POST['number'])){
			$numbererr="Email is required";
		}
		else{
			$number= $_POST['message'];
		}
		if(empty($_POST['message'])){
			$messageerr="Message is required";
		}
		else{
			$message= $_POST['message'];
		}
		if(!empty($name) && !empty($email) && !empty($number) && !empty($message)){
			$sql = "Insert into `contact` (name,mobile,email,message) values ('$name','$mobile','$email','$message')";
			$result = $con->query($sql);
			
			if($result == true){
				$success = "Data Inserted successfully";
			}else{
				$success = "Something went wrong";
			}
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
	 
		<!------------------------enquire section start--------------------------------------->
		<section class="pt-3">
			<div class="container px-4">
				<div class="row gx-5">
					<h2 class="text-center text-primaery pt-5">Contact<b>Us</b>     <i class="fa fa-phone fs-1" aria-hidden="true"></i></h2>
					<p class="text-center">You may contact us by contact number or failing in his from any time you need professional support or
					<br>have any question.
					</p>
					<div class="col-lg-6 ">
						<div class="form-outer bg-light">
						<div class="form-content">
							<h1 class="fs-4">Contact <b>Info</b></h1>
							<p class="fs-5 pb-5"><i class="fa fa-address-book fs-3" aria-hidden="true"></i>
									Office Address</p>
							<p class="fs-5 pt-2"><i class="fa fa-phone fs-3" aria-hidden="true"></i>
								Call Us</p>
							<p>+91 7897333441<br>
							+91 7709874992</p>
							<p class="fs-5"><i class="fa fa-envelope fs-3" aria-hidden="true"></i>  Mail Us</p>
							<p>anjuprajapati@gmail.com<br>
							techsima@gmail.com
							</p>
							</div>
						</div>
					</div>
					<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" style="padding:20px;">
					<span style="color:green;"><?php if($success){echo $success;}?></span>
					<div class="contact col-lg-6">							
							<div class="content bg-light">
								<div class="col-lg-12 pt-1">
									<p class="bg-light fs-5">Send Your Message</p>
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" placeholder="Name" name="name">
										<div><?php echo $nameerr;?></div>
									</div>
								</div>
								
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" placeholder="Email" name="email" >
										<div><?php echo $emailerr;?></div>
									</div>
								</div>
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" placeholder="Mobile No" name="number" >
										<div><?php echo $numbererr;?></div>
									</div>
								</div>
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" placeholder="Message" name="message" >
										
										<div><?php echo $messageerr;?></div>
									</div>
								</div>
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input type="submit" value="Save"/>
									</div>
								</div>
							</div>					
					</div>
					</form>
					
				</div>
			</div>
		</section>
	<!------------------------enquire section end----------------------------------------->
	<section class="map pt-5 pb-5">
		<p class="fs-2 text-center">Google  <b>Map</b> <i class="fa fa-map-marker fs-1" aria-hidden="true"></i></p>
		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3562.4315750241813!2d82.13727277496803!
		3d26.762509666530256!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3990a77ee23c8085%3A0xfcb76e860d3b9fb
		7!2sTechsima%20Solution%20Private%20Limited!5e0!3m2!1sen!2sin!4v1695012326271!5m2!1sen!2sin" width="100%" height="450" style="border:0;"
		allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
	</section>
			<!----------------------Footer sec start--------------------------------->
	<footer class="footer pt-5">
		<div class="container">
			<div class="row">
				<div class="col-xl-3">
					<h4 class="text-white fs-2"><span class="text-warning"><b>Fashion</span>Cart</b></h4>
					<p class="text-white">Techsima boosts your coding career by providing 
					top-notch courses in web development, web design, and app development.
					Our direct approach instils confidence in you and helps you compete with 
					the best with logical thinking and problem-solving skills. </p>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
					
					<h4 class="text-white"><span class="text-warning"><b>Social Links</b></h4>
				<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-facebook pe-2"> </i>Facebook</a></P>
				<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-instagram pe-2"> </i>Instagram</a></P>
				<p><a href="http://www.youtube.com/@aashuprajapati330" class="text-white text-decoration-none"><i class="fa fa-youtube pe-2"> </i>Youtube</a></P>
				<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-linkedin pe-2"> </i>Linkedin</a></P>
				
				</div>
				<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
				<h4 class="text-white"><span class="text-warning"><b>Quick Link</b></h4>
					
					<p><a href="aboutus.php" class="text-white text-decoration-none"><i class="fa fa-user pe-2"> </i>About Us</a></P>
					<p class="text-white"><i class="fa fa-phone pe-2 fa-spin" aria-hidden="true"></i>Contact Us</p>
					<p><a href="myproduct.php" class="text-white text-decoration-none"><i class="fa fa-star pe-2"> </i>Product</a></P>
					<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-map-marker pe-2" aria-hidden="true"></i>Site Map</a></P>
				</div>
				<div class="col-xl-3 col-lg-3 col-md-6 col-sm-12">
				<h4 class="text-white"><span class="text-warning"><b>Find Us</b></h4>
					
					<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-location-arrow pe-3"> </i>In front of Rajarshi Dashrath Rajkiya Medical College, Darshan Nagar, Kushmaha, Ayodhya, Uttar Pradesh 224135</a></P>
					<address class="text-white"><i class="fa fa-location-arrow pe-3"> </i>In front of V- Mart Gali, Near the Kali Mata Mandir, Naka Chungi, Paharganj Road, Ayodhya U.P. 224001</address>
					<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-phone pe-2 "> </i>+91-8666896667</a></P>
					<p><a href="#" class="text-white text-decoration-none"><i class="fa fa-envelope pe-2"> </i>anju@gmail.com</a></P>
				</div>
				</div>
		</div>
	</footer>

<!----------------------footer sec end--------------------------------->
          <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/jQuery.js"></script>
			<script>
				$(document).ready(function(){
					$(window).scroll(function(){
					if($(this).scrollTop()>70){
						$("#topheader,#header").addClass('sticky');
						}
						else{
							$("#topheader,#header").removeClass('sticky');
						}
					})
				})
			</script>
        </body>
</html>