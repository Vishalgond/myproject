
		<!-------------------collection1 section start---------------------------->
		
		<?php
    include 'header.php';
    include 'config/databaseconnect.php';

    $sql = "Select * from product";
    $result = $con->query($sql);
?>
<section class="product pt-5 pb-5">
    <div class="container">
      <div class="row">
        <h2 class="d-flex justify-content-center text-danger mb-3">Featured Products</h2>
        <?php if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){?>
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
          <div class="card">
            <img src="<?php echo 'admin/'.$row['image'];?>" height="100" width="100" class="card-img-top" alt="">
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
              <h5 class="card-title text-centerx"><?php echo $row['productname'];?></h5>
              <div class="raring d-flex">
                <span class="fa fa-star text-warning"></span>
                <span class="fa fa-star text-warning"></span>
                <span class="fa fa-star text-warning"></span>
                <span class="fa fa-star text-warning"></span>
                <span class="fa fa-star-half-o text-warning"></span>
                <p class="ms-4"><?php echo $row['price'];?></p>
              </div>
              <div class="buy d-flex align-items-center">
                <a class="mt-2" href="addtocart.php?id=<?php echo $row['pid']?>"><span class="add_card fa fa-shopping-cart text-danger fs-1"
                    title="Add to Card"></span></a>
              </div>
            </div>
          </div>
        </div>
        <?php }
    }?>
      </div>
    </div>
  </section>

				
			
			
			  
			  <!-- <div class="col-xl-3 col-lg-3 col-md-6"> 
			   <div class="card border border-primary border-2">
				<img src="images/3p.png" class="card-img-top" alt="...">
				<div class="card-body">
				     <p class="card-title mt-3">Modern Stylus Kids Boys Active Clothes Material....</p>
					Rs 255 <strike class="text-danger">Rs 280</strike> 15% off</br>
					<span class="text-success">Rs 190 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">4.5* </button>(22)
				</div>
			  </div>
			  </div>
			  <div class="col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/1s.png" class="card-img-top" alt="...">
				<div class="card-body">
				      <p class="card-title mt-3">Modern Stylus Kids Boys Active Clothes Material....</p>
					Rs 255 <strike class="text-danger">Rs 280</strike> 15% off</br>
					<span class="text-success">Rs 190 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">4.5* </button>(22)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/2r.png" class="card-img-top" alt="...">
				<div class="card-body-b">
				  <p class="card-title mt-3">Modern Stylus Kids Boys Active Clothes Material....</p>
					Rs 255 <strike class="text-danger">Rs 280</strike> 15% off</br>
					<span class="text-success">Rs 190 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">4.5* </button>(22)
				</div>
			  </div>
			  </div>
			   <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/4x.png" class="card-img-top" alt="...">
				<div class="card-body-b">
				   <p class="card-title mt-3">Modern Stylus Kids Boys Active Clothes Material....</p>
					Rs 255 <strike class="text-danger">Rs 280</strike> 15% off</br>
					<span class="text-success">Rs 190 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">4.5* </button>(22)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			   <div class="card border border-primary border-2">
				<img src="images/1x.png" class="card-img-top" alt="...">
				<div class="card-body-b">
				    <p class="card-title mt-3">Modern Stylus Kids Boys Active Clothes Material....</p>
					Rs 255 <strike class="text-danger">Rs 280</strike> 15% off</br>
					<span class="text-success">Rs 190 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">4.5* </button>(22)
				</div>
			  </div>
			  </div>
			   <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/2x.png" class="card-img-top" alt="...">
				<div class="card-body-b">
				    <p class="card-title mt-3">Modern Stylus Kids Boys Active Clothes Material....</p>
					Rs 255 <strike class="text-danger">Rs 280</strike> 15% off</br>
					<span class="text-success">Rs 190 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">4.5* </button>(22)
				</div>
			  </div>
			  </div>
			<div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/3x.png" class="card-img-top" alt="...">
				<div class="card-body">
				  <p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 135 <strike class="text-danger">Rs 150</strike> 5% off</br>
					<span class="text-success">Rs 252 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.9* </button>(13,886)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/5x.png" class="card-img-top" alt="...">
				<div class="card-body">
				  <p class="card-title mt-3">Sansational Salwar Suits & Dress Material....</p>
					<strike class="text-danger">Rs 343</strike> Rs 283</br>
					<span class="text-success">Rs 252 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.7* </button>(8,368)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			   <div class="card border border-primary border-2">
				<img src="images/2d.png" class="card-img-top" alt="...">
				<div class="card-body">
				  <p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 375 <strike class="text-danger">Rs 350</strike> 5% off</br>
					<span class="text-success">Rs 355 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.9* </button>(9,234)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/6x.png" class="card-img-top" alt="...">
				<div class="card-body">
					<p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 265 <strike class="text-danger">Rs 250</strike> 5% off</br>
					<span class="text-success">Rs 245 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.5* </button>(12,456)
				</div>
			  </div>
			  </div>
			<div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/2f.png" class="card-img-top" alt="...">
				<div class="card-body">
				 <p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 265 <strike class="text-danger">Rs 250</strike> 5% off</br>
					<span class="text-success">Rs 245 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.5* </button>(12,456)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			  <div class="card border border-primary border-2">
				<img src="images/5x.png" class="card-img-top" alt="...">
				<div class="card-body">
					<p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 265 <strike class="text-danger">Rs 250</strike> 5% off</br>
					<span class="text-success">Rs 245 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.5* </button>(12,456)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 col-xl-3 col-lg-3 col-md-6">
			   <div class="card border border-primary border-2">
				<img src="images/2d.png" class="card-img-top" alt="...">
				<div class="card-body">
				   <p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 265 <strike class="text-danger">Rs 250</strike> 5% off</br>
					<span class="text-success">Rs 245 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-success bg-success text-white">3.5* </button>(12,456)
				</div>
			  </div>
			  </div>
			  <div class="pt-2 pb-5 col-xl-3 col-lg-3 col-md-6">
			  <div class="card  border border-primary border-2">
				<img src="images/6x.png" class="card-img-top" alt="...">
				<div class="card-body">
					<p class="card-title mt-3">Classy Trendy Women Dupattas Material....</p>
					Rs 265 <strike class="text-danger">Rs 250</strike> 5% off</br>
					<span class="text-success">Rs 245 with 2 Special Offers</span></br>
				  <p class="card-text"><small class="text-muted">Free Delivery</small></p>
				  <button class="btn border border-outline-succes">3.5* </button>(12,456)
				</div>
			  </div>
			  </div>
			</div>
		</section>-->
		<!-------------------collection1 section end------------------------------>
		
		<!---------------------slider start section------------------------------------->
   <!--   <section class="slider">
		<h1>Basic Slider</h1>
		<div class="owl-carousel owl-theme">
		<div class="item"><img src="images/1q.png"></div>
		<div class="item"><img src="images/2q.png"></div>
		<div class="item"><img src="images/1w.png"></div>
		<div class="item"><img src="images/2w.png"></div>
		<div class="item"><img src="images/com2.png"></div>
		<div class="item"><img src="images/26.png"></div>
		<div class="item"><img src="images/6w.png"></div>
		<div class="item"><img src="images/9q.png"></div>
		<div class="item"><img src="images/5q.png"></div>
		<div class="item"><img src="images/7q.png"></div>
		<div class="item"><img src="images/8w.png"></div>
		<div class="item"><img src="images/4q.png"></div>
		</div>
  </section>		
		<script src="js/owl.carousel.min.js"></script>
		<script src="js/style1.js"></script>
       -->
		<!---------------------slider start section------------------------------------->
		<!----------------------Footer sec start--------------------------------->
	
<!----------------------footer sec end--------------------------------->
 
<?php
		include 'footer.php';
		?>