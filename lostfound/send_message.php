<?php
session_start();
include "db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    error_log("send_message.php: Unauthenticated message attempt");
    echo json_encode(['error' => 'Authentication required']);
    exit;
}

$sender = (int) $_SESSION['user_id'];

if (empty($_POST['receiver']) || !is_numeric($_POST['receiver'])) {
    http_response_code(400);
    error_log("send_message.php: Invalid receiver from user $sender");
    echo json_encode(['error' => 'Invalid receiver']);
    exit;
}

if (empty($_POST['item']) || !is_numeric($_POST['item'])) {
    http_response_code(400);
    error_log("send_message.php: Invalid item ID from user $sender");
    echo json_encode(['error' => 'Invalid item ID']);
    exit;
}

if (empty($_POST['message']) || strlen(trim($_POST['message'])) === 0) {
    http_response_code(400);
    error_log("send_message.php: Empty message from user $sender");
    echo json_encode(['error' => 'Message cannot be empty']);
    exit;
}

$receiver = (int) $_POST['receiver'];
$item = (int) $_POST['item'];
$message = trim($_POST['message']);

if (strlen($message) > 1000) {
    http_response_code(400);
    error_log("send_message.php: Message too long from user $sender");
    echo json_encode(['error' => 'Message too long (max 1000 characters)']);
    exit;
}

$sql = "INSERT INTO messages (sender_id, receiver_id, item_id, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    http_response_code(500);
    error_log("send_message.php: Failed to prepare query: " . $conn->error);
    echo json_encode(['error' => 'Server error']);
    exit;
}

$stmt->bind_param("iiis", $sender, $receiver, $item, $message);

if ($stmt->execute()) {
    error_log("send_message.php: Message sent from user $sender to $receiver for item $item");
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    error_log("send_message.php: Failed to send message: " . $stmt->error);
    echo json_encode(['error' => 'Failed to send message']);
}

$stmt->close();
$conn->close();
?>
