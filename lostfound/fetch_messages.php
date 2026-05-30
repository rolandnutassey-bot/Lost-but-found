<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    error_log("fetch_messages.php: Unauthenticated access attempt");
    echo "<p>Authentication required.</p>";
    exit;
}

if (!isset($_GET['item']) || !is_numeric($_GET['item'])) {
    http_response_code(400);
    error_log("fetch_messages.php: Invalid or missing item ID from user " . $_SESSION['user_id']);
    echo "<p>Invalid item ID.</p>";
    exit;
}

$item = (int) $_GET['item'];

$sql = "SELECT * FROM messages WHERE item_id = ? ORDER BY created_at ASC";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    http_response_code(500);
    error_log("fetch_messages.php: Failed to prepare query: " . $conn->error);
    echo "<p>Server error.</p>";
    exit;
}

$stmt->bind_param("i", $item);
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    http_response_code(500);
    error_log("fetch_messages.php: Query execution failed: " . $stmt->error);
    echo "<p>Failed to load messages.</p>";
    $stmt->close();
    exit;
}

while ($row = $result->fetch_assoc()) {
    echo "<p>" . htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8') . "</p>";
}

$stmt->close();
$conn->close();
?>
