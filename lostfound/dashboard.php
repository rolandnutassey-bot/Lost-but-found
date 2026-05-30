<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM reports WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>User Dashboard</h2>

<a href="logout.php">Logout</a>

<h3>Your Reports</h3>

<?php while ($row = $result->fetch_assoc()) { ?>

<div>

<img src="uploads/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" width="120">

<h3><?php echo htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'); ?></h3>

<p><?php echo htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8'); ?></p>

<p><?php echo htmlspecialchars($row['date_lost'], ENT_QUOTES, 'UTF-8'); ?></p>

</div>

<?php } ?>
<?php $stmt->close(); ?>
