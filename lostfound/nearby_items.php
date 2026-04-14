<?php
include "db.php";

$user_lat=$_GET['lat'];
$user_lng=$_GET['lng'];

$sql="SELECT *,
( 6371 *
acos(
cos(radians($user_lat)) *
cos(radians(latitude)) *
cos(radians(longitude) -
radians($user_lng)) +
sin(radians($user_lat)) *
sin(radians(latitude))
)
) AS distance
FROM reports
HAVING distance < 5
ORDER BY distance";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<div>";

echo "<img src='uploads/".$row['image']."' width='120'>";

echo "<h3>".$row['item_name']."</h3>";

echo "<p>".$row['location']."</p>";

echo "<p>".$row['distance']." km away</p>";

echo "</div>";

}
?>