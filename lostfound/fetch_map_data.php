<?php
include "db.php";

header('Content-Type: application/json');

$sql = "SELECT id, item_name, location, latitude, longitude, status, image FROM reports";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
