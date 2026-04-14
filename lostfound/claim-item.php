<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$id=$_GET['id'];

$sql="UPDATE reports SET status='claimed' WHERE id='$id'";

if($conn->query($sql)){
echo "<script>alert('Item claimed');window.location='index.php';</script>";
}

?>