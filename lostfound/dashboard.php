<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$user_id=$_SESSION['user_id'];

$sql="SELECT * FROM reports WHERE user_id='$user_id'";
$result=$conn->query($sql);
?>

<h2>User Dashboard</h2>

<a href="logout.php">Logout</a>

<h3>Your Reports</h3>

<?php while($row=$result->fetch_assoc()){ ?>

<div>

<img src="uploads/<?php echo $row['image']; ?>" width="120">

<h3><?php echo $row['item_name']; ?></h3>

<p><?php echo $row['location']; ?></p>

<p><?php echo $row['date_lost']; ?></p>

</div>

<?php } ?>