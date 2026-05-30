<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

$sender = $_SESSION['user_id'];
$receiver = isset($_POST['receiver']) ? (int)$_POST['receiver'] : 0;
$item = isset($_POST['item']) ? (int)$_POST['item'] : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($receiver <= 0 || $item <= 0 || empty($message)) {
    http_response_code(400);
    exit;
}

$sql = "INSERT INTO messages (sender_id, receiver_id, item_id, message) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiis", $sender, $receiver, $item, $message);
$stmt->execute();
$stmt->close();
?>
