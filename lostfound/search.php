<?php
include "db.php";

$q=$_GET['q'];

$sql="SELECT * FROM reports 
WHERE item_name LIKE '%$q%' 
OR location LIKE '%$q%'";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<div>";

echo "<img src='uploads/".$row['image']."' width='100'>";

echo "<h3>".$row['item_name']."</h3>";

echo "<p>".$row['location']."</p>";

echo "</div>";

}
?>