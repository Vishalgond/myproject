<?php
include 'config/databaseconnect.php';
include 'header.php';
$nameerr = $emailerr= $numbererr= $passerr= $cpasserr= '';
$name=$email=$number=$pass=$cpass="";
$success = '';
  if($_SERVER['REQUEST_METHOD']== 'POST'){
	  if(empty($_POST['username'])){
		 $nameerr="Username is required"; 
	  }else{
		  $name= inputValidate($_POST['username']);
	  }
	  if(empty($_POST['email'])){
		 $emailerr="Email is required"; 
	  }else{
		  $email= inputValidate($_POST['email']);
	  }
	  if(empty($_POST['number'])){
		 $numbererr="Mobile Number is required"; 
	  }else{
		  $number= inputValidate($_POST['number']);
	  }
	  if(empty($_POST['password'])){
		 $passerr="Mobile Number is required"; 
	  }else{
		  $pass= inputValidate($_POST['password']);
	  }
	  if(empty($_POST['c_password'])){
		 $cpasserr="Mobile Number is required"; 
     if($_POST['password'] != $_POST['c_password']){
      $cpasserr="Password and confirm not matched";
     }
	  }else{
		  $cpass= inputValidate($_POST['c_password']);
	  }
	  
    if(!empty($name) && !empty($email) && !empty($number) && !empty($pass)){
      $sql = "Insert into `user` (`name`,`mobile`,`email`,`password`) values('$name','$number','$email','$pass')";
      $result = $con->query($sql);
      if($result == true){
        $success = "Data Inserted successfully";
      }else{
        $success = "Something went wrong";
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
 <!DOCTYPE html>
<html lang="en">
    <head>
            <title></title>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="css/bootstrap.min.css" rel="stylesheet"/>
            <link href="css/signin.css" rel="stylesheet">
            <link href="css/font-awesome.min.css" rel="stylesheet"/>
    </head>
    <body>
	<!------sign in section start---------------->
	 <section>
        <div class="container">
            <div class="row">
                <h1 class="text-center fs-4 text-uppercase"><span class="text-warning">Sign</span><span> Up</span></h1>
                <div class="col-xl-1"></div>
                <div class="col-xl-5 signin-image bg-light">
                   <img src="images/sign.png" class="img-fluid p-5"> 
                </div>
                <div class="col-xl-5 signin-form bg-light">
                    <h3 class="text-center pb-4 fs-4"><span class="text-warning">SignUp</span><span class="text-white"> Form</span></h3>
                    <span style="color:green;"><?php if($success){echo $success;}?></span>
                    <form class="form" action="<?php $_SERVER['PHP_SELF']?>" method="post" enctype="multipart/form-data">
                        <div class="input-group mb-3">
                            <span class="input-group-text text-success" id="basic-addon1">@</span>
                            <input type="text" name="username" class="form-control" placeholder="Username" aria-label="Username" aria-describedby="basic-addon1">
							<div style="color:red;"><?php echo $nameerr; ?>*</div>
						  </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon2"><i class="fa fa-envelope fa-spin"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="xyz@gmail.com" aria-label="email" aria-describedby="basic-addon2">
							<span style="color:red;"><?php echo $emailerr; ?></span>
						  </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon3"><i class="fa fa-mobile fa-spin"></i></span>
                            <input type="number"name="number" class="form-control" placeholder="ex-80909999990" aria-label="email" aria-describedby="basic-addon2">
							<span style="color:red;"><?php echo $numbererr; ?></span>
						  </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon4"><i class="fa fa-key fa-spin"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="password" aria-label="email" aria-describedby="basic-addon4">
							<span style="color:red;"><?php echo $passerr; ?></span>
						  </div>
                          <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon4"><i class="fa fa-key fa-spin"></i></span>
                            <input type="password" name="c_password" class="form-control" placeholder="confirm password"  aria-label="email" aria-describedby="basic-addon4">
							<span style="color:red;"><?php echo $cpasserr; ?></span>
						  </div>
              <a href="login.php" class="text-white">Already have an account</a>
                          <button type="submit" class="btn btn-outline-warning text-white w-100">Send</button>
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