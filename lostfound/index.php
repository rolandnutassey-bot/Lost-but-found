<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lost & Found</title>

<!-- Main CSS -->
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
</head>
<body>

<header>
<nav class="navbar">
<h2 class="logo">Lost&Found</h2>
<ul class="nav-links">

<li><a href="#home">Home</a></li>
<li><a href="#how-it-works">How It Works</a></li>
<li><a href="#report">Report</a></li>
<li><a href="#items">Items</a></li>
<li><a href="#map-section">Map</a></li>
<li><a href="#stories">Stories</a></li>
<li><a href="#faq">FAQ</a></li>
<li><a href="#contact">Contact</a></li>

<?php if(isset($_SESSION['user_id'])) { ?>

<li><a href="dashboard.php">Dashboard</a></li>

<?php if(isset($_SESSION['role']) && $_SESSION['role']=="admin"){ ?>
<li><a href="admin/dashboard.php">Admin</a></li>
<?php } ?>

<li><a href="logout.php">Logout</a></li>

<?php } else { ?>

<li><a href="login.php">Login</a></li>
<li><a href="register.php">Register</a></li>

<?php } ?>

</ul>
</nav>
</header>

<!-- HERO -->
<section id="home" class="hero">
<h1>Recover Lost Items Faster</h1>
<p>Report lost or found items and reconnect them with their owners.</p>


<div class="search-bar">
<input type="text" id="searchInput" placeholder="Search for item or location"><button onclick="findNearby()">Find Nearby Lost Items</button>
</div>
<div id="searchResults"></div>
<div class="hero-buttons">
<a href="#report" class="btn">Report Lost</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<a href="#report" class="btn-outline">Report Found</a>
</div>

</section>

<!-- HOW IT WORKS -->
<section id="how-it-works">
<h2 class="section-title">How It Works</h2>
<div class="steps-container">
<!-- Step 1 -->
<div class="step-card">
<div class="icon">
<i class="fas fa-clipboard-list"></i>
</div>
<div class="step-number">1</div>
<h3>Report an Item</h3>
<p>Submit details about the lost or found item including location and description.</p>
</div>
<!-- Step 2 -->
<div class="step-card">
<div class="icon">
<i class="fas fa-search"></i>
</div>
<div class="step-number">2</div>
<h3>Search Matches</h3>
<p>Our system scans listings to find possible matches for your lost item.</p>
</div>
<!-- Step 3 -->
<div class="step-card">
<div class="icon">
<i class="fas fa-comments"></i>
</div>
<div class="step-number">3</div>
<h3>Connect with Finder</h3>
<p>Chat securely with the person who found the item to verify ownership.</p>
</div>
<!-- Step 4 -->
<div class="step-card">
<div class="icon">
<i class="fas fa-box-open"></i>
</div>
<div class="step-number">4</div>
<h3>Recover Your Item</h3>
<p>Arrange a safe meeting point to retrieve your item successfully.</p>
</div>
</div>
</section>

<!-- REPORT -->
<section id="report">
<h2>Report an Item</h2>
<?php
// Test if uploads directory is writable
$upload_dir = 'uploads/';
if (file_exists($upload_dir)) {
    echo '<p style="color:green;">✓ Uploads directory exists</p>';
    if (is_writable($upload_dir)) {
        echo '<p style="color:green;">✓ Uploads directory is writable</p>';
    } else {
        echo '<p style="color:red;">✗ Uploads directory is NOT writable</p>';
    }
} else {
    echo '<p style="color:red;">✗ Uploads directory does NOT exist. Creating now...</p>';
    mkdir($upload_dir, 0777, true);
}
?>
<form action="submit_report.php" method="POST" enctype="multipart/form-data">
    <input name="item_name" placeholder="Item Name" required>
    
    <select name="category" required>
        <option value="">Category</option>
        <option value="phone">Phones</option>
        <option value="wallet">Wallets</option>
        <option value="keys">Keys</option>
    </select>
    
    <input name="location" placeholder="Location" required>
    <input name="date_lost" type="date">
    <textarea name="description" placeholder="Description"></textarea>
    
    <!-- IMPORTANT: Make sure the name attribute is "image" -->
    <input type="file" name="image" accept="image/*" required>
      
    <button type="submit">Submit Report</button>
</form>
</section>

<!-- ITEMS -->
<section id="items" class="fade-in">
<h2>Lost & Found Items</h2>
<div class="filters">
<button onclick="filterItems('all')">All</button>
<button onclick="filterItems('phone')">Phones</button>
<button onclick="filterItems('wallet')">Wallets</button>
<button onclick="filterItems('keys')">Keys</button>
</div>

<div class="items">

<?php
include "db.php";

// Check if connection exists
if (!isset($conn) || $conn->connect_error) {
    echo "<p style='text-align:center; padding:20px; color:red;'>Database connection failed: " . ($conn->connect_error ?? "Connection not established") . "</p>";
} else {
    $sql = "SELECT * FROM reports ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    // Check if query failed
    if ($result === false) {
        echo "<p style='text-align:center; padding:20px; color:red;'>Query failed: " . $conn->error . "</p>";
    } elseif($result->num_rows > 0) {
        // Start the while loop HERE
        while($row = $result->fetch_assoc()) {
?>
            <!-- ALL card HTML MUST be INSIDE the while loop -->
            <div class="card">
                <img src="uploads/<?php echo htmlspecialchars($row['image'] ?? ''); ?>" alt="Item Image">
                <div class="card-body">
                    <h3><?php echo htmlspecialchars($row['item_name'] ?? 'No name'); ?></h3>
                    <p class="location"><?php echo htmlspecialchars($row['location'] ?? 'No location'); ?></p>
                    <p class="date"><?php echo htmlspecialchars($row['date_lost'] ?? 'No date'); ?></p>
                    <button class="details-btn">View Details</button><a href="claim-item.php?id=<?php echo $row['id']; ?>">
<button>Claim Item</button>
</a>
                </div>
            </div>
    
<?php
        } // End of while loop - THIS is where the loop ends
    } else {
        echo "<p style='text-align:center; padding:20px;'>No items found yet. Be the first to report!</p>";
    }
}
?><?php
// Add this temporarily to your items section to debug
$check_sql = "SELECT image FROM reports";
$check_result = $conn->query($check_sql);
if ($check_result) {
    while($check_row = $check_result->fetch_assoc()) {
        echo "<!-- Stored image: " . $check_row['image'] . " -->";
    }
}
?>

</div>
</section>

<!-- MAP -->
<section id="map-section" class="fade-in">
<h2>Lost & Found Map</h2>
<p>See items on the map. Click to get directions or report location.</p>
<div id="map"></div>
</section>

<!--SUCCESS STORY-->
<section class="testimonials">
<div class="testimonial-card">
    <img src="https://i.pravatar.cc/60?img=12" alt="">
    <div class="testimonial-text">
        <p>"Someone returned my wallet the same day!"</p>
        <span>- Daniel</span>
    </div>
</div>

<div class="testimonial-card">
    <img src="https://i.pravatar.cc/60?img=5" alt="">
    <div class="testimonial-text">
        <p>I recovered my phone thanks to this platform!</p>
        <span>- Ama</span>
    </div>
</div>
</section>

<!--FAQ-->
<section class="faq">
<h2>Frequently Asked Questions</h2>
<details class="faq-item">
<summary>Is reporting free?</summary>
<p>Yes, it's completely free.</p>
</details>
<details class="faq-item">
<summary>How do I claim an item?</summary>
<p>You can claim an item by contacting the finder and verifying ownnership.</p>
</details>
</section>

<!-- CONTACT -->
<section id="contact" class="fade-in">
<h2>Contact Us</h2>
<form>
<input type="text" placeholder="Name">
<input type="email" placeholder="Email">
<textarea placeholder="Message"></textarea>
<button>Send Message</button>
</form>
</section>

<footer>
<p>© 2026 Lost & Found Platform</p>
</footer>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
<!-- Main JS -->

<script src="js/script.js"></script>
</body>
</html>