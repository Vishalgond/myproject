 <?php
 include 'config/databaseconnect.php';
 include 'header.php';
 
 $emailerr=$passerr="";
 $email=$pass="";
 $success = '';
 if($_SERVER['REQUEST_METHOD']== 'POST'){
	if (empty($_POST['email'])){
		$emailerr="Email is requrired";
	}
	else{
		$email=inputValidate($_POST['email']);
	}
	
	if (empty($_POST['password'])){
		$passerr="Password is requrired";
	}
	else{
		$pass=inputValidate($_POST['password']);
	}


	if(!empty($email)  && !empty($pass)){
		$sql = "Select * from `user` where `email`='$email' and `password`='$pass'";
		$result = $con->query($sql);
		 if($result->num_rows > 0){
			 if($row=$result->fetch_assoc()){
				$_SESSION['id'] = $row['id'];
				$_SESSION['name'] = $row['name'];
				$_SESSION['email'] = $row['email'];
			 }else{
				 $success = "username and password is wrong";
			 }
		 }
		 
		 if(isset($_SESSION['email']) && $_SESSION['email'] == 'admin@gmail.com'){
			echo "<script>window.location='admin/dashedboard.php'</script>";
		  }else if(isset($_SESSION['email']) || isset($_SESSION['id'])){
			echo "<script>window.location='dashedboard.php'</script>";
		  }	
	}	
		
 }
 		
	
	
 function inputValidate($input){
	 $input = trim($input);
	 $input = stripslashes($input);
	 $input = htmlspecialchars($input);
	 return $input;
 }
 ?>

	<!------sign in section start---------------->
	 <section>
        <div class="container">
            <div class="row">
                <h1 class="text-center fs-4 text-uppercase"><span class="text-warning">Sign</span><span> In</span></h1>
                <div class="col-xl-1"></div>
                <div class="col-xl-5 signin-image bg-light">
                   <img src="images/sign.png" class="img-fluid p-5"> 
                </div>
                <div class="col-xl-5 signin-form bg-light">
                    <h3 class="text-center pb-4 fs-4"><span class="text-warning">Login Form</span><span class="text-white"> Form</span></h3>
                    <form class="form" action="<?php echo $_SERVER['PHP_SELF']?>" method="POST" enctype="multipart/form-data">
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon2"><i class="fa fa-envelope fa-spin"></i></span>
                            <input type="email" class="form-control" placeholder="xyz@gmail.com" aria-label="email" name="email" aria-describedby="basic-addon2">
							<p style="color:red;"><?php echo $emailerr;?></p>
                          </div>

                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon4"><i class="fa fa-key fa-spin"></i></span>
                            <input type="password" class="form-control" placeholder="password" aria-label="email" name="password" aria-describedby="basic-addon4">
							<p style="color:red;"><?php echo $passerr;?></p>
                          </div>

                          <button type="submit" class="btn btn-outline-warning text-white w-100" name="submit">Log IN</button>
                    </form>
                </div>
                <div class="col-xl-1"></div>
            </div>
        </div>
    </section>
	<!------sign in section end---------------->
	 <script src="js/bootstrap.bundle.min.js"></script>  
     </body>
</html>
<?php
		include 'footer.php';
		?>