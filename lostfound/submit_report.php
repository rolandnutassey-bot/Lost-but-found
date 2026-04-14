<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
        die("Error: No file was uploaded.");
    }
    
    if ($_FILES['image']['error'] != UPLOAD_ERR_OK) {
        die("Upload Error: " . $_FILES['image']['error']);
    }
    
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_types)) {
        die("Error: Only JPG, JPEG, PNG, GIF & WEBP files are allowed.");
    }
    
    if ($_FILES['image']['size'] > 5000000) {
        die("Error: File is too large. Max size is 5MB.");
    }
    
    $unique_filename = time() . '_' . uniqid() . '.' . $file_extension;
    $target_file = $target_dir . $unique_filename;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
        
        $item_name = $_POST['item_name'] ?? '';
        $category = $_POST['category'] ?? '';
        $location = $_POST['location'] ?? '';
        $date_lost = $_POST['date_lost'] ?? null;
        $description = $_POST['description'] ?? '';
        
        if (empty($item_name) || empty($category) || empty($location)) {
            echo "Error: Please fill in all required fields.";
        } else {
            // Query without lat and lng
            $sql = "INSERT INTO reports (item_name, category, location, date_lost, description, image) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            
            if ($stmt === false) {
                die("Prepare failed: " . $conn->error);
            }
            
            $stmt->bind_param("ssssss", $item_name, $category, $location, $date_lost, $description, $unique_filename);
            
            if ($stmt->execute()) {
                echo "✅ Report submitted successfully!<br>";
                echo '<a href="index.php#items">View Items</a>';
                header("refresh:2;url=index.php#items");
            } else {
                echo "Database Error: " . $stmt->error;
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