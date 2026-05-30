<?php
include "db.php";

if (!isset($_GET['q']) || strlen(trim($_GET['q'])) === 0) {
    error_log("search.php: Empty or missing search query");
    echo "<p>Please enter a search term.</p>";
    exit;
}

$q = trim($_GET['q']);

if (strlen($q) > 200) {
    error_log("search.php: Search query too long");
    echo "<p>Search query too long.</p>";
    exit;
}

$search_term = "%" . $q . "%";

$sql = "SELECT * FROM reports WHERE item_name LIKE ? OR location LIKE ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    http_response_code(500);
    error_log("search.php: Failed to prepare query: " . $conn->error);
    echo "<p>Server error. Please try again later.</p>";
    exit;
}

$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    http_response_code(500);
    error_log("search.php: Query execution failed: " . $stmt->error);
    echo "<p>Search failed. Please try again.</p>";
    $stmt->close();
    exit;
}

if ($result->num_rows === 0) {
    echo "<p>No items found matching your search.</p>";
    $stmt->close();
    exit;
}

while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<img src='uploads/" . htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8') . "' width='100' alt='Item image'>";
    echo "<h3>" . htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8') . "</h3>";
    echo "<p>" . htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8') . "</p>";
    echo "</div>";
}

$stmt->close();
$conn->close();
?>
