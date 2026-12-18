<?php
include '../config/databaseconnect.php';
include 'header.php';
$sql = "Select * from user";
$result = $con->query($sql);
?>
<table border="1">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Email</th>
        <th>Number</th>
        <th>Password</th>
    </tr>
<?php if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
    ?>
    <tr>
        <td><?php echo $row['id'];?></td>
        <td><?php echo $row['name'];?></td>
        <td><?php echo $row['email'];?></td>
        <td><?php echo $row['mobile'];?></td>
        <td><?php echo $row['password'];?></td>
    </tr>
   
<?php }
}?> 
 </table>   