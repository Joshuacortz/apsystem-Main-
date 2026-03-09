<?php
session_start();
include 'config/db.php';

if(isset($_GET['id'])){

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM households WHERE id='$id'");

header("Location: households.php");
exit();

}else{

header("Location: households.php");
exit();

}
?>