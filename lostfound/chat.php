<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}

$item_id=$_GET['item'];
$receiver=$_GET['user'];

?>

<h2>Item Chat</h2>

<div id="chat-box"></div>

<form id="chat-form">
<input type="hidden" id="receiver" value="<?php echo $receiver; ?>">
<input type="hidden" id="item" value="<?php echo $item_id; ?>">
<input type="text" id="message" placeholder="Type message">
<button type="submit">Send</button>
</form>

<script src="js/chat.js"></script>