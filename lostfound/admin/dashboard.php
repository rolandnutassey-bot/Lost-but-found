<?php
session_start();
include "../db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    error_log("admin/dashboard.php: Unauthorized access attempt by user " . ($_SESSION['user_id'] ?? 'unknown'));
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT * FROM reports";
$result = $conn->query($sql);

if ($result === false) {
    error_log("admin/dashboard.php: Failed to query reports: " . $conn->error);
    echo "<p>Server error. Please try again later.</p>";
    exit;
}
?>

<h2>Admin Dashboard</h2>

<?php if ($result->num_rows === 0): ?>
<p>No reports found.</p>
<?php else: ?>
<?php while ($row = $result->fetch_assoc()) { ?>

<div>

<img src="../uploads/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" width="120" alt="Item image">

<h3><?php echo htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'); ?></h3>

<p>Status: <?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></p>

</div>

<?php } ?>
<?php endif; ?>
<?php $conn->close(); ?>
