<?php include 'header.php';
include 'config/databaseconnect.php';
$sql = "Select * from cart JOIN product ON cart.productid=product.pid";
$result = $con->query($sql);
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $cart = "Select * from cart";
    $result1 = $con->query($cart);
    if($result1->num_rows > 0){
        while($row1 = $result1->fetch_assoc()){
            $order = "Insert into `order` (`productid`) values (".$row1['productid'].")";
            $result2 = $con->query($order);
            if($result2 == true){
                $cartdelete = "Delete from cart where cartid = ".$row1['cartid'];
                $cartresult = $con->query($cartdelete);
            }
        }
    }
    echo "<script>window.location='myproduct.php'</script>";
}
?>
<section class="h-100" style="background-color: #eee;">
  <div class="container h-100 py-5">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-10">

        <div class="d-flex justify-content-between align-items-center mb-4">
          <h3 class="fw-normal mb-0 text-black">Shopping Cart</h3>
        </div>
    <?php if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){?>
        <div class="card rounded-3 mb-4">
          <div class="card-body p-4">
            <div class="row d-flex justify-content-between align-items-center">
              <div class="col-md-2 col-lg-2 col-xl-2">
                <img
                  src="admin/product/<?php echo $row['image']?>"
                  class="img-fluid rounded-3" alt="Cotton T-shirt">
              </div>
              <div class="col-md-6 col-lg-6 col-xl-6">
                <p class="lead fw-normal mb-2"><?php echo $row['productname']?></p>
                <p><span class="text-muted">Size: </span><?php echo $row['size']?> <span class="text-muted">Color: </span><?php echo $row['color']?></p>
              </div>
              <div class="col-md-3 col-lg-2 col-xl-2 offset-lg-1">
                <h5 class="mb-0">INR <?php echo $row['price']?></h5>
              </div>
            </div>
          </div>
        </div>
        <?php }}?>
        <div class="card">
          <div class="card-body">
            <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
                <button type="submit" class="btn btn-warning btn-block btn-lg">Proceed to Pay</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>