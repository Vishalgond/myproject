<?php
include '../config/databaseconnect.php';
include 'header.php';
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $category = isset($_POST['category']) ? $_POST['category'] : '';
        $productname = isset($_POST['productname']) ? $_POST['productname'] : '';
        $model = isset($_POST['model']) ? $_POST['model'] : '';
        $price = isset($_POST['price']) ? $_POST['price'] : 0;
        $size = isset($_POST['size']) ? $_POST['size'] : '';
        $color = isset($_POST['color']) ? $_POST['color'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 0;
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

        if(!empty($category) && !empty($productname) && !empty($model) && !empty($price) && !empty($quantity)){
            $sql = "Insert into `product` 
            (`category`,`productname`,`model`,`price`,`size`,`color`,`description`,`quantity`,`image`)
            values ('$category','$productname','$model','$price','$size','$color','$description','$quantity','$target_file')";
            $result = $con->query($sql);
            if($result == true){
                echo "Product Added Successfully";
                header("Location:productlist.php");
            }else{
                echo "Something Went wrong";
            }
        }
    }
?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
    Category Name : <input type="text" name="category"/>
    Product Name : <input type="text" name="productname"/>
    Product Model : <input type="text" name="model"/>
    Price : <input type="text" name="price"/>
    Discount : <input type="text" name="discount"/>
    Size : <input type="text" name="size"/>
    Color : <input type="text" name="color"/>
    Description : <input type="text" name="description"/>
    Quantity : <input type="text" name="quantity"/>
    Image : <input type="file" max-size="2024" class="form-control-file border" name="image"/>
    <button type="submit">Add Product</button>
</form>