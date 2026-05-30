<?php
include "db.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($q)) {
    echo "<p>Please enter a search term.</p>";
    exit;
}

$sql = "SELECT * FROM reports WHERE item_name LIKE ? OR location LIKE ?";
$stmt = $conn->prepare($sql);
$search_term = "%" . $q . "%";
$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<img src='uploads/" . htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') . "' width='100'>";
    echo "<h3>" . htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<p>" . htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') . "</p>";
    echo "</div>";
}

$stmt->close();
?>
