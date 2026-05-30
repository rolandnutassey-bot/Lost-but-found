<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
        die("Error: No file was uploaded.");
    }
    
    if ($_FILES['image']['error'] != UPLOAD_ERR_OK) {
        die("Upload Error: " . $_FILES['image']['error']);
    }
    
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_types)) {
        die("Error: Only JPG, JPEG, PNG, GIF & WEBP files are allowed.");
    }
    
    if ($_FILES['image']['size'] > 5000000) {
        die("Error: File is too large. Max size is 5MB.");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $_FILES['image']['tmp_name']);
    finfo_close($finfo);
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime_type, $allowed_mimes)) {
        die("Error: Invalid file type.");
    }
    
    $unique_filename = time() . '_' . bin2hex(random_bytes(8)) . '.' . $file_extension;
    $target_file = $target_dir . $unique_filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        
        $item_name = isset($_POST['item_name']) ? trim($_POST['item_name']) : '';
        $category = isset($_POST['category']) ? trim($_POST['category']) : '';
        $location = isset($_POST['location']) ? trim($_POST['location']) : '';
        $date_lost = isset($_POST['date_lost']) ? trim($_POST['date_lost']) : null;
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        
        if (empty($item_name) || empty($category) || empty($location)) {
            echo "Error: Please fill in all required fields.";
        } else {
            $sql = "INSERT INTO reports (item_name, category, location, date_lost, description, image, user_id) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                error_log("Prepare failed: " . $conn->error);
                die("An error occurred. Please try again later.");
            }
            
            $user_id = $_SESSION['user_id'];
            $stmt->bind_param("ssssssi", $item_name, $category, $location, $date_lost, $description, $unique_filename, $user_id);
            
            if ($stmt->execute()) {
                echo "Report submitted successfully!<br>";
                echo '<a href="index.php#items">View Items</a>';
                header("refresh:2;url=index.php#items");
            } else {
                error_log("Database Error: " . $stmt->error);
                echo "An error occurred. Please try again later.";
            }
            
            $stmt->close();
        }
    } else {
        echo "Error uploading file.";
    }
    
    $conn->close();
} else {
    echo "No form data submitted.";
}
?>
