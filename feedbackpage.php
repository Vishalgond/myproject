
<?php
	include 'header.php'
?>
		<!------------------------enquire section start--------------------------------------->
		<section class="pt-3">
			<div class="container">
				<div class="row">
					<h2 class="text-center text-primaery pt-5">Your Valuable <b>Feedback</b>     <i class="fa fa-window-restore fs-1 fa-spin" aria-hidden="true"></i></h2>
					<p class="text-center">We would apperciates to hear your thoubhts, suggestions or problems
					<br>with anything so we can improve!
					</p>
					<div class="col-lg-6 bg-light">
						<div class="form-outer">
						<div class="form-image">
							<img src="images/feed3.png">
							</div>
						</div>
						
					</div>
					<div class="contact col-lg-6">							
							<div class="content bg-light">
								<div class="col-lg-12 pt-1">
									<p class="bg-light fs-4">Add Your Feedback</p>
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" name="name" placeholder="Enter Your Name" required>
									</div>
								</div>
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" name="email" placeholder="Email....." required>
									</div>
								</div>
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" name="number" placeholder="Mobile...." required>
									</div>
								</div>
								<div class="col-lg-12 pt-2">
									<div class="mb-1">										
										<input class="form-control" type="text" id="formFile" name="feed" placeholder="Your Feedback....." required>
									</div>
								</div>
								<div class="col-lg-12 pt-2 pb-5">
									<button class="save"><a href="#">Save</a></button>
								</div>
							</div>					
					</div>
				</div>
			</div>
		</section>
	<!------------------------enquire section end----------------------------------------->
		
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
					
					<p><a href="file:///C:/Users/acer/Desktop/bootstrap/bootstrap/myproject/aboutUs.php" class="text-white text-decoration-none"><i class="fa fa-user pe-2"> </i>About Us</a></P>
					<p class="text-white"><i class="fa fa-phone pe-2 fa-spin" aria-hidden="true"></i>Contact Us</p>
					<p><a href="file:///C:/Users/acer/Desktop/bootstrap/bootstrap/myproject/servicespage.php" class="text-white text-decoration-none"><i class="fa fa-star pe-2"> </i>Product</a></P>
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
<?php
		include 'footer.php';
		?>