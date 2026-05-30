<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    error_log("submit_report.php: Unauthenticated submission attempt");
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_log("submit_report.php: Non-POST request received");
    echo "No form data submitted.";
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
    error_log("submit_report.php: No file uploaded by user " . $_SESSION['user_id']);
    die("Error: No file was uploaded.");
}

if ($_FILES['image']['error'] != UPLOAD_ERR_OK) {
    error_log("submit_report.php: Upload error code " . $_FILES['image']['error'] . " from user " . $_SESSION['user_id']);
    die("Upload Error: " . $_FILES['image']['error']);
}

$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
$allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($file_extension, $allowed_types)) {
    error_log("submit_report.php: Invalid file type '$file_extension' from user " . $_SESSION['user_id']);
    die("Error: Only JPG, JPEG, PNG, GIF & WEBP files are allowed.");
}

if ($_FILES['image']['size'] > 5000000) {
    error_log("submit_report.php: File too large (" . $_FILES['image']['size'] . " bytes) from user " . $_SESSION['user_id']);
    die("Error: File is too large. Max size is 5MB.");
}

$unique_filename = time() . '_' . uniqid() . '.' . $file_extension;
$target_file = $target_dir . $unique_filename;

if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {

    $item_name = trim($_POST['item_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $date_lost = $_POST['date_lost'] ?? null;
    $description = trim($_POST['description'] ?? '');

    if (strlen($item_name) > 255 || strlen($category) > 100 || strlen($location) > 500 || strlen($description) > 2000) {
        error_log("submit_report.php: Field length exceeded by user " . $_SESSION['user_id']);
        echo "Error: One or more fields are too long.";
        unlink($target_file);
        exit;
    }

    if ($date_lost !== null && $date_lost !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_lost)) {
        error_log("submit_report.php: Invalid date format '$date_lost' from user " . $_SESSION['user_id']);
        echo "Error: Invalid date format.";
        unlink($target_file);
        exit;
    }

    if (empty($item_name) || empty($category) || empty($location)) {
        error_log("submit_report.php: Missing required fields from user " . $_SESSION['user_id']);
        echo "Error: Please fill in all required fields.";
        unlink($target_file);
    } else {
        $sql = "INSERT INTO reports (item_name, category, location, date_lost, description, image)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            error_log("submit_report.php: Prepare failed: " . $conn->error);
            die("Server error. Please try again later.");
        }

        $stmt->bind_param("ssssss", $item_name, $category, $location, $date_lost, $description, $unique_filename);

        if ($stmt->execute()) {
            error_log("submit_report.php: Report submitted by user " . $_SESSION['user_id'] . " - item: $item_name");
            echo "Report submitted successfully!<br>";
            echo '<a href="index.php#items">View Items</a>';
            header("refresh:2;url=index.php#items");
        } else {
            error_log("submit_report.php: Execute failed: " . $stmt->error);
            echo "Database Error. Please try again later.";
        }

        $stmt->close();
    }
} else {
    error_log("submit_report.php: Failed to move uploaded file for user " . $_SESSION['user_id']);
    echo "Error uploading file.";
}

$conn->close();
?>
