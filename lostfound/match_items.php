<?php
include "db.php";

$sql = "SELECT * FROM reports WHERE status='lost'";
$lost = $conn->query($sql);

if ($lost === false) {
    http_response_code(500);
    error_log("match_items.php: Failed to query lost items: " . $conn->error);
    echo "<p>Server error. Please try again later.</p>";
    exit;
}

if ($lost->num_rows === 0) {
    echo "<p>No lost items to match.</p>";
    exit;
}

$found_count = 0;

while ($l = $lost->fetch_assoc()) {
    $item = $l['item_name'];
    $search_term = "%" . $item . "%";

    $sql2 = "SELECT * FROM reports WHERE status='found' AND item_name LIKE ?";
    $stmt = $conn->prepare($sql2);
    if ($stmt === false) {
        error_log("match_items.php: Failed to prepare match query: " . $conn->error);
        continue;
    }

    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $found = $stmt->get_result();

    if ($found === false) {
        error_log("match_items.php: Match query failed for item: " . $item);
        $stmt->close();
        continue;
    }

    while ($f = $found->fetch_assoc()) {
        $found_count++;
        echo "Possible match: " . htmlspecialchars($l['item_name'], ENT_QUOTES, 'UTF-8')
            . " and " . htmlspecialchars($f['item_name'], ENT_QUOTES, 'UTF-8') . "<br>";
    }

    $stmt->close();
}

if ($found_count === 0) {
    echo "<p>No matches found at this time.</p>";
}

$conn->close();
?>
