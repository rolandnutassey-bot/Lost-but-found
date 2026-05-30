<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$item_id = isset($_GET['item']) ? (int)$_GET['item'] : 0;
$receiver = isset($_GET['user']) ? (int)$_GET['user'] : 0;

if ($item_id <= 0 || $receiver <= 0) {
    http_response_code(400);
    echo "Invalid parameters.";
    exit;
}

?>

<h2>Item Chat</h2>

<div id="chat-box"></div>

<form id="chat-form">
<input type="hidden" id="receiver" value="<?php echo (int)$receiver; ?>">
<input type="hidden" id="item" value="<?php echo (int)$item_id; ?>">
<input type="text" id="message" placeholder="Type message">
<button type="submit">Send</button>
</form>

<script src="js/chat.js"></script>
