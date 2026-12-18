<?php 
	$username = "root";
	$password = "";
	$host = "localhost";
	$dbname = "fashioncart";
	
	$con = new mysqli($host,$username,$password,$dbname);
	if($con->connect_error){
		echo("Connection failed".$con->connect_error);
	}
?>