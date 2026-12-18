<?php 
include '../config/databaseconnect.php'; 
$sql = "Select * from `contact` ";
$result = $con->query($sql);
?>
<!doctype html>
<html lang="en">
	<head>
		<title>Button Classes</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link href="css/bootstrap.min.css" rel="stylesheet">
		<link href="css/font-awesome.min.css" rel="stylesheet">
		<link href="css/style.css" rel="stylesheet">
	</head>
  <body>
    <section>
        <table class="table">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Number</th>
                <th scope="col">Message</th>
                <th scope="col">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
               if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
              ?>
              <tr>
                <th scope="row"><?php echo $row['id']?></th>
                <td><?php echo $row['name']?></td>
                <td><?php echo $row['mobile']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['message']?></td>
                <td><button class="btn btn-outline-success">save</button>
                <i class="fa ps-4 fa fa-edit"></i>
                <a href="deletecontactus.php?id=<?php echo $row['id'];?>"><i class="fa ps-4 fa-trash"></i></a></td>
              </tr>
              <?php  }
               }?>
            </tbody>
          </table>
    </section>
  </body>
</html>
