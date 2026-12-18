<?php
session_start();
unset($_SESSION['id']);
unset($_SESSION['name']);
session_destroy();
header("Location:../login.php");
?>
<h2>Logout</h2>

