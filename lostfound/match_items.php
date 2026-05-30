<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM reports WHERE status='lost'";
$lost = $conn->query($sql);

while ($l = $lost->fetch_assoc()) {
    $item = $l['item_name'];

    $sql2 = "SELECT * FROM reports WHERE status='found' AND item_name LIKE ?";
    $stmt = $conn->prepare($sql2);
    $search_term = "%" . $item . "%";
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $found = $stmt->get_result();

    while ($f = $found->fetch_assoc()) {
        echo "Possible match: " . htmlspecialchars($l['item_name'], ENT_QUOTES, 'UTF-8') . " and " . htmlspecialchars($f['item_name'], ENT_QUOTES, 'UTF-8') . "<br>";
    }

    $stmt->close();
}
?>
