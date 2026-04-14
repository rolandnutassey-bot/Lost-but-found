<?php
include "db.php";

$item=$_GET['item'];

$sql="SELECT * FROM messages WHERE item_id='$item' ORDER BY created_at ASC";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<p>".$row['message']."</p>";

}
?>