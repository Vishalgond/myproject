<?php
session_start();
if($_SESSION['email'] != "admin@gmail.com"){
    header('Location:../index.php');
}
include 'header.php';
?>
<h1>Admin dashboard</h1>