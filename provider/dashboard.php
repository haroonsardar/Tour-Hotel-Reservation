<?php
include '../includes/db.php';

// Check role authorization
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header("Location: ../login.php");
    exit();
}

$provider_id = $_SESSION['user_id'];
$listings_count = $conn->query("SELECT COUNT(*) as count FROM listings WHERE provider_id='$provider_id'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Provider Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h2>Provider Panel</h2>
        </div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="my_listings.php">My Listings</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    <div class="container">
        <div class="card">
            <h2>Welcome Provider, <?php echo $_SESSION['name']; ?>.</h2>
            <p>You can manage your hotel and tour listings here.</p>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h3>Your Portfolio</h3>
            <p style="margin: 10px 0;">Total Active Listings: <strong><?php echo $listings_count; ?></strong></p>
            <a href="my_listings.php" class="btn" style="text-decoration: none;">Manage Listings</a>
        </div>
    </div>
</body>
</html>