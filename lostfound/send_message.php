<?php
session_start();
include "db.php";

$sender=$_SESSION['user_id'];
$receiver=$_POST['receiver'];
$item=$_POST['item'];
$message=$_POST['message'];

$sql="INSERT INTO messages(sender_id,receiver_id,item_id,message)
VALUES('$sender','$receiver','$item','$message')";

$conn->query($sql);
?>