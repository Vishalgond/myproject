<?php
include '../config/databaseconnect.php';
include 'header.php';
 $sql =  "Select * from `product`";
 $result = $con->query($sql);

?>
<button><a href="addproduct.php">Add Product</a></button>
<?php 
  if($result->num_rows > 0){
     ?>
        <table border="1">
            <tr>
                <th>Id</th>
                <th>Category</th>
                <th>Product Name</th>
                <th>Model</th>
                <th>Price</th>
                <th>Size</th>
                <th>Color</th>
                <th>Description</th>
                <th>Quantity</th>
                <th>Image</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?php echo $row['pid'];?></td>
                <td><?php echo $row['category'];?></td>
                <td><?php echo $row['productname'];?></td>
                <td><?php echo $row['model'];?></td>
                <td><?php echo $row['price'];?></td>
                <td><?php echo $row['size'];?></td>
                <td><?php echo $row['color'];?></td>
                <td><?php echo $row['description'];?></td>
                <td><?php echo $row['quantity'];?></td>
                <td><img  height="50px" width="50px" src="<?php echo $row['image'];?>"/></td>
                <td><a class="btn" href="productdelete.php?id=<?php echo $row['pid'];?>">Delete</a>
                    <a class="btn" href="productedit.php?id=<?php echo $row['pid'];?>">Edit</a>
                </td>
            </tr>
            <?php } ?>
        </table>
   <?php 
  }?>