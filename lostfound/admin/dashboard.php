<?php
session_start();
include "../db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT * FROM reports";
$result = $conn->query($sql);
?>

<h2>Admin Dashboard</h2>

<?php while ($row = $result->fetch_assoc()) { ?>

<div>

<img src="../uploads/<?php echo htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'); ?>" width="120">

<h3><?php echo htmlspecialchars($row['item_name'], ENT_QUOTES, 'UTF-8'); ?></h3>

<p>Status: <?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></p>

</div>

<?php } ?>
