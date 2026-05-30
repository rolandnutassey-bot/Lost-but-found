<?php
include "db.php";

if (!isset($_GET['lat']) || !isset($_GET['lng'])) {
    http_response_code(400);
    error_log("nearby_items.php: Missing lat/lng parameters");
    echo "<p>Location coordinates are required.</p>";
    exit;
}

if (!is_numeric($_GET['lat']) || !is_numeric($_GET['lng'])) {
    http_response_code(400);
    error_log("nearby_items.php: Non-numeric lat/lng: lat=" . $_GET['lat'] . " lng=" . $_GET['lng']);
    echo "<p>Invalid coordinates.</p>";
    exit;
}

$user_lat = (float) $_GET['lat'];
$user_lng = (float) $_GET['lng'];

if ($user_lat < -90 || $user_lat > 90 || $user_lng < -180 || $user_lng > 180) {
    http_response_code(400);
    error_log("nearby_items.php: Coordinates out of range: lat=$user_lat lng=$user_lng");
    echo "<p>Coordinates out of valid range.</p>";
    exit;
}

$sql = "SELECT *,
    ( 6371 *
      acos(
        cos(radians(?)) *
        cos(radians(latitude)) *
        cos(radians(longitude) - radians(?)) +
        sin(radians(?)) *
        sin(radians(latitude))
      )
    ) AS distance
    FROM reports
    HAVING distance < 5
    ORDER BY distance";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    http_response_code(500);
    error_log("nearby_items.php: Failed to prepare query: " . $conn->error);
    echo "<p>Server error. Please try again later.</p>";
    exit;
}

$stmt->bind_param("ddd", $user_lat, $user_lng, $user_lat);
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    http_response_code(500);
    error_log("nearby_items.php: Query execution failed: " . $stmt->error);
    echo "<p>Failed to find nearby items.</p>";
    $stmt->close();
    exit;
}

if ($result->num_rows === 0) {
    echo "<p>No items found nearby.</p>";
    $stmt->close();
    exit;
}

while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<img src='uploads/" . htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') . "' width='120' alt='Item image'>";
    echo "<h3>" . htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<p>" . htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>" . htmlspecialchars(round($row['distance'], 2), ENT_QUOTES, 'UTF-8') . " km away</p>";
    echo "</div>";
}

$stmt->close();
$conn->close();
?>
