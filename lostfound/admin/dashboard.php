<?php
session_start();
include "../db.php";

if($_SESSION['role']!="admin"){
header("Location: ../login.php");
}

$sql="SELECT * FROM reports";
$result=$conn->query($sql);
?>

<h2>Admin Dashboard</h2>

<?php while($row=$result->fetch_assoc()){ ?>

<div>

<img src="../uploads/<?php echo $row['image']; ?>" width="120">

<h3><?php echo $row['item_name']; ?></h3>

<p>Status: <?php echo $row['status']; ?></p>

</div>

<?php } ?>