<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    error_log("claim-item.php: Invalid or missing item ID from user " . $_SESSION['user_id']);
    echo "<script>alert('Invalid item ID.');window.location='index.php';</script>";
    exit;
}

$id = (int) $_GET['id'];
$user_id = (int) $_SESSION['user_id'];

$check_sql = "SELECT id, status FROM reports WHERE id = ?";
$check_stmt = $conn->prepare($check_sql);
if ($check_stmt === false) {
    error_log("claim-item.php: Failed to prepare check query: " . $conn->error);
    echo "<script>alert('Server error. Please try again later.');window.location='index.php';</script>";
    exit;
}
$check_stmt->bind_param("i", $id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    error_log("claim-item.php: Item ID $id not found, requested by user $user_id");
    echo "<script>alert('Item not found.');window.location='index.php';</script>";
    $check_stmt->close();
    exit;
}

$item = $check_result->fetch_assoc();
if ($item['status'] === 'claimed') {
    error_log("claim-item.php: Item ID $id already claimed, requested by user $user_id");
    echo "<script>alert('This item has already been claimed.');window.location='index.php';</script>";
    $check_stmt->close();
    exit;
}
$check_stmt->close();

$sql = "UPDATE reports SET status='claimed' WHERE id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    error_log("claim-item.php: Failed to prepare update query: " . $conn->error);
    echo "<script>alert('Server error. Please try again later.');window.location='index.php';</script>";
    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    error_log("claim-item.php: Item ID $id claimed by user $user_id");
    echo "<script>alert('Item claimed');window.location='index.php';</script>";
} else {
    error_log("claim-item.php: Failed to claim item ID $id: " . $stmt->error);
    echo "<script>alert('Failed to claim item. Please try again.');window.location='index.php';</script>";
}

$stmt->close();
$conn->close();
?>
