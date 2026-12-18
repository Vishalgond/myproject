<?php
include '../config/databaseconnect.php';
if(isset($_GET ['id'])){
    $sql = "delete from product wher pid=".$_GET['id'];
    $result = $con->query($sql);

    if($result== true){
        echo"<script>alert('product delete successfully')</script>";
        header('Location:productlist.php');
    }
}
?>
