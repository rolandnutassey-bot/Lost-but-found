<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

$item = isset($_GET['item']) ? (int)$_GET['item'] : 0;

if ($item <= 0) {
    http_response_code(400);
    exit;
}

$sql = "SELECT * FROM messages WHERE item_id = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<p>" . htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8') . "</p>";
}

$stmt->close();
?>
