
<?php
include '../config/databaseconnect.php';
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sql = "delete from 'contactus' where 'id'= $id";
        $result = $con->query($sql);

        if($result == true){
            echo "Item Deleted successfully";
            header('Location:contactuslist.php');
        }else{
            echo "something went wrong";
        }
    }
?>