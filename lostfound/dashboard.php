<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$sql = "SELECT * FROM reports WHERE user_id = ?";
$stmt = $conn->prepare($sql);
if ($stmt === false) {
    error_log("dashboard.php: Failed to prepare query: " . $conn->error);
    echo "<p>Server error. Please try again later.</p>";
    exit;
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result === false) {
    error_log("dashboard.php: Query execution failed: " . $stmt->error);
    echo "<p>Failed to load your reports.</p>";
    $stmt->close();
    exit;
}
?>

<h2>User Dashboard</h2>

<a href="logout.php">Logout</a>

<h3>Your Reports</h3>

<?php if ($result->num_rows === 0): ?>
<p>You have no reports yet.</p>
<?php else: ?>
<?php while ($row = $result->fetch_assoc()) { ?>

<div>

<img src="uploads/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" width="120" alt="Item image">

<h3><?php echo htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'); ?></h3>

<p><?php echo htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8'); ?></p>

<p><?php echo htmlspecialchars($row['date_lost'], ENT_QUOTES, 'UTF-8'); ?></p>

</div>

<?php } ?>
<?php endif; ?>
<?php
$stmt->close();
$conn->close();
?>
