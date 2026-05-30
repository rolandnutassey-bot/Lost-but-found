<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['item']) || !is_numeric($_GET['item'])) {
    error_log("chat.php: Invalid or missing item ID from user " . $_SESSION['user_id']);
    echo "<p>Error: Invalid item ID.</p>";
    exit;
}

if (!isset($_GET['user']) || !is_numeric($_GET['user'])) {
    error_log("chat.php: Invalid or missing user ID from user " . $_SESSION['user_id']);
    echo "<p>Error: Invalid user ID.</p>";
    exit;
}

$item_id = (int) $_GET['item'];
$receiver = (int) $_GET['user'];

$item_check = "SELECT id FROM reports WHERE id = ?";
$stmt = $conn->prepare($item_check);
if ($stmt === false) {
    error_log("chat.php: Failed to prepare item check query: " . $conn->error);
    echo "<p>Server error. Please try again later.</p>";
    exit;
}
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item_result = $stmt->get_result();
if ($item_result->num_rows === 0) {
    error_log("chat.php: Item ID $item_id not found, requested by user " . $_SESSION['user_id']);
    echo "<p>Error: Item not found.</p>";
    $stmt->close();
    exit;
}
$stmt->close();

?>

<h2>Item Chat</h2>

<div id="chat-box"></div>

<form id="chat-form">
<input type="hidden" id="receiver" value="<?php echo htmlspecialchars((string) $receiver, ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" id="item" value="<?php echo htmlspecialchars((string) $item_id, ENT_QUOTES, 'UTF-8'); ?>">
<input type="text" id="message" placeholder="Type message" maxlength="1000" required>
<button type="submit">Send</button>
</form>

<script src="js/chat.js"></script>
