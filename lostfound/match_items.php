<?php
include "db.php";

$sql="SELECT * FROM reports WHERE status='lost'";
$lost=$conn->query($sql);

while($l=$lost->fetch_assoc()){

$item=$l['item_name'];

$sql2="SELECT * FROM reports 
WHERE status='found'
AND item_name LIKE '%$item%'";

$found=$conn->query($sql2);

while($f=$found->fetch_assoc()){

echo "Possible match: ".$l['item_name']." and ".$f['item_name']."<br>";

}

}
?>