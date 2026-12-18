<?php
include 'config/databaseconnect.php';
session_start();
if(isset($_SESSION['id'])){
    $productid = $_GET['id'];
    $sql = "Insert into `cart` (productid) values ($productid)";
    $result = $con->query($sql);
    if($result == true){
        echo "Product added cart successfully";
        header("Location:myproduct.php");
    }else{
        echo "Something went wrong";
    }
}else{
    header('Location:login.php');
}
?>