<?php 
include '../config/databaseconnect.php';
include 'header.php';
if(isset($_GET['id'])){
    $sql = "Select * from product where pid=".$_GET['id'];
    $result = $con->query($sql);
    $row = $result->fetch_assoc();
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $id = isset($_POST['pid']) ? $_POST['pid'] : '';
    $category = isset($_POST['category']) ? $_POST['category'] : '';
    $productname = isset($_POST['productname']) ? $_POST['productname'] : '';
    $model = isset($_POST['model']) ? $_POST['model'] : '';
    $price = isset($_POST['price']) ? $_POST['price'] : 0;
    $size = isset($_POST['size']) ? $_POST['size'] : '';
    $color = isset($_POST['color']) ? $_POST['color'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 0;
   

    $sql1 = "Update product SET category= '$category' ,productname= '$productname' ,model= '$model'
    ,price= $price ,size= '$size',color='$color',description='$description',quantity=$quantity";
    if(isset($_FILES['image'])){
        $target_dir = "uploads/";
        if($_FILES['image']){
            $target_file = $target_dir .rand(1000,100000). basename($_FILES["image"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = ["png", "jpeg", "jpg", "gif","svg"];
            $allowed = in_array($imageFileType, $allowed_types);
            if ($allowed && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $status = 1;
            } else {
                $status = 2;
            }
        }
        $sql1 .= ",image='$target_file'";
    }
    $sql1 .= " where pid= $id ";

    $query = $con->query($sql1);
    if($query == true){
        header('Location:productlist.php');
    }else{
        echo "Something went wrong";
    }
}

?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" value="<?php echo $row['pid'];?>" name="pid">
    Category Name : <input type="text" value="<?php echo $row['category'];?>" name="category"/>
    Product Name : <input type="text" value="<?php echo $row['productname'];?>" name="productname"/>
    Product Model : <input type="text" value="<?php echo $row['model'];?>" name="model"/>
    Price : <input type="text" value="<?php echo $row['price'];?>" name="price"/>
    Size : <input type="text" value="<?php echo $row['size'];?>"  name="size"/>
    Color : <input type="text" value="<?php echo $row['color'];?>" name="color"/>
    Description : <input type="text" value="<?php echo $row['description'];?>" name="description"/>
    Quantity : <input type="text" value="<?php echo $row['Quantity'];?>" name="quantity"/>
    Image : <input type="file" max-size="2024" class="form-control-file border" name="image"/>
    <img height="30" width="30" src="<?php echo $row['image'];?>">
    <button type="submit" name="submit">Update Product</button>
</form>