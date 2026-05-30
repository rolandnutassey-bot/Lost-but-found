<?php
include "db.php";

header('Content-Type: application/json');

$sql = "SELECT * FROM reports";
$result = $conn->query($sql);

if ($result === false) {
    http_response_code(500);
    error_log("fetch_map_data.php: Failed to query reports: " . $conn->error);
    echo json_encode(['error' => 'Server error']);
    exit;
}

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>
