<?php
include "db.php";

$user_lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$user_lng = isset($_GET['lng']) ? floatval($_GET['lng']) : null;

if ($user_lat === null || $user_lng === null || $user_lat < -90 || $user_lat > 90 || $user_lng < -180 || $user_lng > 180) {
    http_response_code(400);
    echo "Invalid coordinates.";
    exit;
}

$sql = "SELECT *,
( 6371 *
acos(
cos(radians(?)) *
cos(radians(latitude)) *
cos(radians(longitude) -
radians(?)) +
sin(radians(?)) *
sin(radians(latitude))
)
) AS distance
FROM reports
HAVING distance < 5
ORDER BY distance";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ddd", $user_lat, $user_lng, $user_lat);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<img src='uploads/" . htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') . "' width='120'>";
    echo "<h3>" . htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<p>" . htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>" . htmlspecialchars(round($row['distance'], 2), ENT_QUOTES, 'UTF-8') . " km away</p>";
    echo "</div>";
}

$stmt->close();
?>
