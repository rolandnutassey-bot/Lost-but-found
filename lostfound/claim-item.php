<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo "Invalid item.";
    exit;
}

$sql = "UPDATE reports SET status='claimed', claimed_by=? WHERE id=? AND status != 'claimed'";
$stmt = $conn->prepare($sql);
$user_id = $_SESSION['user_id'];
$stmt->bind_param("ii", $user_id, $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "<script>alert('Item claimed');window.location='index.php';</script>";
} else {
    echo "<script>alert('Item could not be claimed or was already claimed.');window.location='index.php';</script>";
}

$stmt->close();
?>
